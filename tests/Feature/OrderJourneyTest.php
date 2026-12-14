<?php

namespace Tests\Feature;

use App\Mail\ContactFormSubmitted;
use App\Mail\NewOrderNotification;
use App\Models\CartItem;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

/**
 * Parcours de commande : invité, client inscrit, administrateur.
 */
class OrderJourneyTest extends TestCase
{
    use RefreshDatabase;

    private const CHECKOUT = [
        'customer_name' => 'Awa Koné',
        'customer_phone' => '07 08 09 10 11',
        'customer_email' => 'awa@example.com',
        'delivery_city' => 'Abidjan - Cocody',
        'delivery_address' => 'Riviera Palmeraie, villa 12',
        'notes' => 'Appeler avant',
    ];

    protected function setUp(): void
    {
        parent::setUp();

        // Admin propriétaire de la boutique (reçoit les notifications)
        $this->admin = User::create(['name' => 'Admin', 'email' => 'admin@sodafill.test', 'password' => Hash::make('secret')]);
    }

    private function product(array $overrides = []): Product
    {
        static $n = 0;
        $n++;

        return Product::create($overrides + [
            'name' => "Produit {$n}",
            'slug' => "produit-{$n}",
            'description' => 'Description',
            'price' => 1000,
            'quantity' => 10,
            'is_active' => true,
        ]);
    }

    private function customer(array $overrides = []): Customer
    {
        return Customer::create($overrides + [
            'name' => 'Kader Sadikou',
            'email' => 'kader@example.com',
            'password' => Hash::make('password123'),
            'phone' => '0102030405',
            'address' => 'Marcory zone 4',
            'city' => 'Abidjan',
        ]);
    }

    /* ------------------------------------------------------------------ */
    /* 1. Commande sans compte                                            */
    /* ------------------------------------------------------------------ */

    public function test_guest_can_add_to_cart_without_account(): void
    {
        $product = $this->product();

        $this->post(route('cart.add', $product), ['quantity' => 2])->assertRedirect();

        $this->assertDatabaseHas('cart_items', [
            'product_id' => $product->id,
            'quantity' => 2,
            'customer_id' => null,
        ]);
        $this->get(route('cart.index'))->assertOk()->assertSee($product->name);
    }

    public function test_guest_can_place_an_order_and_shop_receives_it(): void
    {
        Mail::fake();
        $product = $this->product(['price' => 2500, 'quantity' => 5]);

        $this->post(route('cart.add', $product), ['quantity' => 2]);
        $this->get(route('checkout.index'))->assertOk()->assertSee('sans créer de compte');

        $response = $this->post(route('checkout.process'), self::CHECKOUT);

        $order = Order::firstOrFail();
        $response->assertRedirect(route('checkout.success', $order));

        // Coordonnées du client enregistrées sur la commande
        $this->assertNull($order->customer_id);
        $this->assertTrue($order->is_guest);
        $this->assertSame('Awa Koné', $order->customer_name);
        $this->assertSame('07 08 09 10 11', $order->customer_phone);
        $this->assertSame('Abidjan - Cocody', $order->delivery_city);
        $this->assertSame('Riviera Palmeraie, villa 12', $order->delivery_address);
        $this->assertSame('cod', $order->payment_method);
        $this->assertEquals(5000, $order->total_amount);

        // Lignes, stock, panier
        $this->assertDatabaseHas('order_items', ['order_id' => $order->id, 'product_id' => $product->id, 'quantity' => 2, 'total' => 5000]);
        $this->assertSame(3, $product->fresh()->quantity);
        $this->assertDatabaseCount('cart_items', 0);

        // La boutique est prévenue par email
        Mail::assertSent(NewOrderNotification::class, fn ($mail) => $mail->hasTo('admin@sodafill.test') && $mail->order->is($order));

        // Le visiteur voit sa confirmation
        $this->get(route('checkout.success', $order))->assertOk()
            ->assertSee($order->order_number)->assertSee('Awa Koné');
    }

    public function test_confirmation_page_is_private_to_the_session_that_ordered(): void
    {
        $order = Order::create([
            'customer_name' => 'Autre', 'customer_phone' => '0700000000', 'delivery_address' => 'x', 'delivery_city' => 'y',
            'total_amount' => 10, 'payment_method' => 'cod', 'status' => 'pending',
        ]);

        $this->get(route('checkout.success', $order))->assertRedirect(route('home'));
    }

    public function test_checkout_requires_name_phone_and_address(): void
    {
        $product = $this->product();
        $this->post(route('cart.add', $product), ['quantity' => 1]);

        $this->post(route('checkout.process'), ['customer_name' => ''])
            ->assertSessionHasErrors(['customer_name', 'customer_phone', 'delivery_city', 'delivery_address']);

        $this->assertDatabaseCount('orders', 0);
        $this->assertSame(10, $product->fresh()->quantity);
    }

    public function test_bots_filling_the_honeypot_are_rejected(): void
    {
        $product = $this->product();
        $this->post(route('cart.add', $product), ['quantity' => 1]);

        $this->post(route('checkout.process'), self::CHECKOUT + ['website' => 'http://spam.example'])
            ->assertSessionHasErrors('website');

        $this->assertDatabaseCount('orders', 0);
    }

    public function test_order_is_refused_when_stock_is_insufficient(): void
    {
        $product = $this->product(['quantity' => 3]);
        $this->post(route('cart.add', $product), ['quantity' => 3]);
        $product->update(['quantity' => 1]); // quelqu'un d'autre a acheté entre-temps

        $this->post(route('checkout.process'), self::CHECKOUT)
            ->assertRedirect(route('cart.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseCount('orders', 0);
        $this->assertSame(1, $product->fresh()->quantity);
    }

    public function test_cart_quantity_never_exceeds_stock(): void
    {
        $product = $this->product(['quantity' => 2]);

        $this->post(route('cart.add', $product), ['quantity' => 5]);

        $this->assertSame(2, (int) CartItem::first()->quantity);
    }

    public function test_out_of_stock_product_cannot_be_added(): void
    {
        $product = $this->product(['quantity' => 0]);

        $this->post(route('cart.add', $product), ['quantity' => 1])->assertSessionHas('error');
        $this->assertDatabaseCount('cart_items', 0);
    }

    public function test_empty_cart_redirects_from_checkout(): void
    {
        $this->get(route('checkout.index'))->assertRedirect(route('cart.index'));
    }

    public function test_cart_can_be_updated_and_cleared_by_a_guest(): void
    {
        $product = $this->product(['price' => 1000]);
        $this->post(route('cart.add', $product), ['quantity' => 1]);
        $item = CartItem::first();

        $this->putJson(route('cart.update', $item), ['quantity' => 4])
            ->assertOk()->assertJson(['success' => true, 'quantity' => 4]);
        $this->assertSame(4, (int) $item->fresh()->quantity);

        $this->delete(route('cart.clear'))->assertRedirect(route('cart.index'));
        $this->assertDatabaseCount('cart_items', 0);
    }

    public function test_a_visitor_cannot_touch_someone_elses_cart(): void
    {
        $product = $this->product();
        $foreign = CartItem::create(['session_id' => 'other-session', 'product_id' => $product->id, 'quantity' => 1, 'price' => 1000]);

        $this->putJson(route('cart.update', $foreign), ['quantity' => 3])->assertNotFound();
        $this->delete(route('cart.destroy', $foreign))->assertRedirect(route('cart.index'));

        $this->assertDatabaseHas('cart_items', ['id' => $foreign->id, 'quantity' => 1]);
    }

    /* ------------------------------------------------------------------ */
    /* 3. Comptes clients : base de données + indication "connecté"       */
    /* ------------------------------------------------------------------ */

    public function test_registration_stores_customer_in_database_and_shows_name_in_header(): void
    {
        $this->withSession(['register_captcha_answer' => 7, 'register_captcha_generated_at' => now()])
            ->post(route('customer.register'), [
                'name' => 'Kader Sadikou', 'email' => 'kader@example.com',
                'password' => 'password123', 'password_confirmation' => 'password123',
                'phone' => '0102030405', 'address' => 'Marcory', 'city' => 'Abidjan',
                'captcha_answer' => 7, 'terms' => 'on',
            ])->assertRedirect(route('home'));

        $this->assertDatabaseHas('customers', ['email' => 'kader@example.com', 'name' => 'Kader Sadikou', 'phone' => '0102030405']);
        $this->assertNotSame('password123', Customer::first()->password); // mot de passe haché
        $this->assertAuthenticated('customer');

        $this->get(route('home'))->assertOk()
            ->assertSee('Connecté')
            ->assertSee('Kader')
            ->assertSee('Kader Sadikou')
            ->assertSee('kader@example.com')
            ->assertDontSee('S&#039;inscrire', false);
    }

    public function test_guest_header_shows_login_not_a_name(): void
    {
        $this->get(route('home'))->assertOk()->assertSee('Connexion')->assertDontSee('Connecté en tant que');
    }

    public function test_login_shows_the_name_and_merges_the_guest_cart(): void
    {
        $customer = $this->customer();
        $product = $this->product();

        $this->post(route('cart.add', $product), ['quantity' => 2]);
        $this->assertDatabaseHas('cart_items', ['customer_id' => null, 'quantity' => 2]);

        $this->withSession(['captcha_answer' => 5, 'captcha_generated_at' => now()])
            ->post(route('customer.login'), ['email' => 'kader@example.com', 'password' => 'password123', 'captcha_answer' => 5])
            ->assertRedirect();

        $this->assertAuthenticatedAs($customer, 'customer');
        $this->assertDatabaseHas('cart_items', ['customer_id' => $customer->id, 'product_id' => $product->id, 'quantity' => 2, 'session_id' => null]);

        $this->get(route('home'))->assertSee('Connecté')->assertSee('Kader Sadikou');
    }

    public function test_wrong_password_does_not_log_in(): void
    {
        $this->customer();

        $this->withSession(['captcha_answer' => 5, 'captcha_generated_at' => now()])
            ->post(route('customer.login'), ['email' => 'kader@example.com', 'password' => 'bad-password', 'captcha_answer' => 5])
            ->assertSessionHasErrors('email');

        $this->assertGuest('customer');
    }

    public function test_logout_uses_post_and_logs_out(): void
    {
        $customer = $this->customer();

        $this->actingAs($customer, 'customer')->get(route('home'))
            ->assertSee('action="' . route('customer.logout') . '"', false);

        $this->actingAs($customer, 'customer')->post(route('customer.logout'))->assertRedirect('/');
        $this->assertGuest('customer');
    }

    public function test_logged_in_customer_checkout_is_prefilled_and_linked_to_the_account(): void
    {
        Mail::fake();
        $customer = $this->customer();
        $product = $this->product();

        $this->actingAs($customer, 'customer')->post(route('cart.add', $product), ['quantity' => 1]);

        $this->get(route('checkout.index'))->assertOk()
            ->assertSee('Kader Sadikou')->assertSee('0102030405')->assertSee('Marcory zone 4');

        $this->post(route('checkout.process'), array_merge(self::CHECKOUT, ['customer_name' => 'Kader Sadikou']))->assertRedirect();

        $order = Order::firstOrFail();
        $this->assertSame($customer->id, $order->customer_id);
        $this->assertFalse($order->is_guest);
        $this->assertCount(1, $customer->orders);

        $this->get(route('profile.index'))->assertOk()->assertSee($order->formatted_total, false);
        $this->get(route('profile.order.show', $order))->assertOk()->assertSee('Riviera Palmeraie, villa 12');
    }

    public function test_customer_cannot_open_another_customers_order(): void
    {
        $mine = $this->customer();
        $other = $this->customer(['email' => 'other@example.com']);
        $order = Order::create(['customer_id' => $other->id, 'customer_name' => 'Other', 'total_amount' => 1, 'payment_method' => 'cod', 'status' => 'pending']);

        $this->actingAs($mine, 'customer')->get(route('profile.order.show', $order))->assertForbidden();
        $this->actingAs($mine, 'customer')->get(route('checkout.success', $order))->assertRedirect(route('home'));
    }

    public function test_customer_cancelling_an_order_restores_stock_once(): void
    {
        Mail::fake();
        $customer = $this->customer();
        $product = $this->product(['quantity' => 5]);

        $this->actingAs($customer, 'customer')->post(route('cart.add', $product), ['quantity' => 2]);
        $this->post(route('checkout.process'), self::CHECKOUT);
        $order = Order::firstOrFail();
        $this->assertSame(3, $product->fresh()->quantity);

        $this->post(route('profile.order.cancel', $order))->assertSessionHas('success');
        $this->assertSame('cancelled', $order->fresh()->status);
        $this->assertSame(5, $product->fresh()->quantity);

        $this->post(route('profile.order.cancel', $order)); // 2e tentative : sans effet
        $this->assertSame(5, $product->fresh()->quantity);
    }

    public function test_reorder_puts_available_products_back_in_the_cart(): void
    {
        Mail::fake();
        $customer = $this->customer();
        $product = $this->product(['quantity' => 5]);
        $this->actingAs($customer, 'customer')->post(route('cart.add', $product), ['quantity' => 2]);
        $this->post(route('checkout.process'), self::CHECKOUT);
        $order = Order::firstOrFail();

        $this->post(route('profile.order.reorder', $order))->assertRedirect(route('cart.index'));

        $this->assertDatabaseHas('cart_items', ['customer_id' => $customer->id, 'product_id' => $product->id, 'quantity' => 2]);
    }

    /* ------------------------------------------------------------------ */
    /* Redirections d'authentification                                    */
    /* ------------------------------------------------------------------ */

    public function test_visitors_are_sent_to_the_right_login_page(): void
    {
        $this->get(route('profile.index'))->assertRedirect(route('customer.login'));
        $this->get('/dashboard')->assertRedirect(route('login'));
        $this->get('/admin/orders')->assertRedirect(route('login'));
    }

    public function test_logged_in_customer_visiting_login_goes_home_not_to_admin(): void
    {
        $this->actingAs($this->customer(), 'customer')->get(route('customer.login'))->assertRedirect(route('home'));
    }

    public function test_public_admin_registration_is_closed(): void
    {
        $this->get('/register')->assertNotFound();
    }

    /* ------------------------------------------------------------------ */
    /* Administrateur : réception et gestion des commandes                */
    /* ------------------------------------------------------------------ */

    private function asAdmin(): static
    {
        Role::findOrCreate('admin', 'web');
        $this->admin->assignRole('admin');

        return $this->actingAs($this->admin, 'web');
    }

    private function guestOrder(): Order
    {
        Mail::fake();
        $product = $this->product(['quantity' => 5]);
        $this->post(route('cart.add', $product), ['quantity' => 2]);
        $this->post(route('checkout.process'), self::CHECKOUT);

        return Order::firstOrFail();
    }

    public function test_admin_sees_guest_order_with_all_contact_details(): void
    {
        $order = $this->guestOrder();

        $this->asAdmin()->get(route('admin.orders.index'))->assertOk()
            ->assertSee('Awa Koné')->assertSee('07 08 09 10 11')->assertSee('Sans compte')->assertSee($order->order_number);

        $this->get(route('admin.orders.show', $order))->assertOk()
            ->assertSee('Awa Koné')->assertSee('07 08 09 10 11')->assertSee('awa@example.com')
            ->assertSee('Riviera Palmeraie, villa 12')->assertSee('Appeler avant')->assertSee('Commande sans compte');

        $this->get(route('admin.orders.edit', $order))->assertOk();
        $this->get(route('admin.orders.index', ['q' => '07 08 09']))->assertSee($order->order_number);
        $this->get(route('admin.orders.index', ['type' => 'guest']))->assertSee($order->order_number);
    }

    public function test_admin_cancelling_restores_stock_and_cannot_reopen(): void
    {
        $order = $this->guestOrder();
        $product = Product::first();
        $this->assertSame(3, $product->quantity);

        $this->asAdmin()->post(route('admin.orders.update-status', $order), ['status' => 'cancelled']);
        $this->assertSame(5, $product->fresh()->quantity);

        $this->post(route('admin.orders.update-status', $order), ['status' => 'pending'])->assertSessionHas('error');
        $this->assertSame('cancelled', $order->fresh()->status);
    }

    public function test_admin_can_process_and_mark_paid(): void
    {
        $order = $this->guestOrder();

        $this->asAdmin()->put(route('admin.orders.update', $order), ['status' => 'completed', 'payment_status' => 'paid'])
            ->assertRedirect(route('admin.orders.show', $order));

        $this->assertSame('completed', $order->fresh()->status);
        $this->assertSame('paid', $order->fresh()->payment_status);
    }

    public function test_admin_deleting_an_active_order_restores_stock(): void
    {
        $order = $this->guestOrder();
        $product = Product::first();

        $this->asAdmin()->delete(route('admin.orders.destroy', $order));

        $this->assertDatabaseCount('orders', 0);
        $this->assertSame(5, $product->fresh()->quantity);
    }


    public function test_admin_can_log_in_and_open_dashboard_and_every_admin_page(): void
    {
        $order = $this->guestOrder();
        $this->admin->update(['password' => Hash::make('secret123')]);
        Role::findOrCreate('admin', 'web');
        $this->admin->assignRole('admin');

        $this->post('/login', ['email' => 'admin@sodafill.test', 'password' => 'secret123'])->assertRedirect();
        $this->assertAuthenticatedAs($this->admin, 'web');

        foreach (['/dashboard', '/admin/orders', "/admin/orders/{$order->id}", '/admin/products', '/admin/articles', '/admin/users', '/admin/shops', '/admin/legal-pages'] as $url) {
            $this->get($url)->assertStatus(200, "GET {$url}");
        }
    }

    public function test_a_customer_cannot_reach_the_admin_area(): void
    {
        $this->actingAs($this->customer(), 'customer')->get('/admin/orders')->assertRedirect(route('login'));
    }

    /* ------------------------------------------------------------------ */
    /* Images, contact                                                    */
    /* ------------------------------------------------------------------ */

    public function test_product_image_url_handles_every_stored_format(): void
    {
        $this->assertStringEndsWith('images/default-product.svg', Product::resolveImageUrl(null));
        $this->assertStringEndsWith('images/default-product.svg', Product::resolveImageUrl('images/products/n-existe-pas.png'));
        // formats réellement présents dans public/
        $this->assertStringEndsWith('products/2.jpeg', Product::resolveImageUrl('products/2.jpeg'));
        $this->assertStringEndsWith('products/1.jpeg', Product::resolveImageUrl('http://localhost/products/1.jpeg'));
        $this->assertSame('https://cdn.exemple.com/a.png', Product::resolveImageUrl('https://cdn.exemple.com/a.png'));
    }

    public function test_contact_form_reaches_the_shop(): void
    {
        Mail::fake();

        $this->post(route('contact.submit'), [
            'name' => 'Visiteur', 'email' => 'visiteur@example.com', 'subject' => 'Question',
            'message' => 'Bonjour, quel est le prix de la recharge ?', 'newsletter' => 'on',
        ])->assertRedirect(route('contact'))->assertSessionHas('success');

        Mail::assertSent(ContactFormSubmitted::class, fn ($m) => $m->hasTo('admin@sodafill.test') && ! $m->isCustomerCopy);
        Mail::assertSent(ContactFormSubmitted::class, fn ($m) => $m->hasTo('visiteur@example.com') && $m->isCustomerCopy);
    }

    public function test_public_pages_render(): void
    {
        $product = $this->product();

        foreach (['/', '/boutiques', '/about', '/contact', '/faq', '/blogs/article', '/shop/produit', '/search?q=a',
                  "/products/{$product->slug}", '/customer/login', '/customer/register', '/cart'] as $url) {
            $this->get($url)->assertStatus(200, "GET {$url}");
        }
    }
}
