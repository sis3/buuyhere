<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

/**
 * Création / modification des commandes par l'admin et statistiques des ventes.
 */
class AdminOrderManagementTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create(['name' => 'Admin', 'email' => 'admin@sodafill.test', 'password' => Hash::make('secret')]);
        Role::findOrCreate('admin', 'web');
        $this->admin->assignRole('admin');
        $this->actingAs($this->admin, 'web');
    }

    private function product(array $overrides = []): Product
    {
        static $n = 0;
        $n++;

        return Product::create($overrides + [
            'name' => "Produit {$n}",
            'slug' => "produit-admin-{$n}",
            'description' => 'Description',
            'price' => 1000,
            'quantity' => 10,
            'is_active' => true,
        ]);
    }

    private function orderPayload(array $items, array $overrides = []): array
    {
        return $overrides + [
            'customer_name' => 'Awa Koné',
            'customer_phone' => '07 08 09 10 11',
            'delivery_city' => 'Cocody',
            'delivery_address' => 'Riviera 3',
            'status' => 'pending',
            'payment_status' => 'pending',
            'payment_method' => 'cod',
            'shipping_cost' => 1500,
            'discount_amount' => 500,
            'items' => $items,
        ];
    }

    public function test_create_form_renders(): void
    {
        $this->product(['name' => 'Soda Mangue']);

        $this->get(route('admin.orders.create'))->assertOk()->assertSee('Soda Mangue')->assertSee('Créer la commande');
        $this->get(route('admin.orders.index'))->assertOk()->assertSee('Nouvelle commande');
    }

    public function test_admin_creates_order_and_stock_is_reserved(): void
    {
        $a = $this->product(['price' => 2000, 'quantity' => 10]);
        $b = $this->product(['price' => 500, 'quantity' => 5]);

        $response = $this->post(route('admin.orders.store'), $this->orderPayload([
            ['product_id' => $a->id, 'quantity' => 3],
            ['product_id' => $b->id, 'quantity' => 2, 'price' => 400], // prix modifié
            ['product_id' => $a->id, 'quantity' => 1],                 // doublon fusionné
        ]));

        $order = Order::latest('id')->first();
        $response->assertRedirect(route('admin.orders.show', $order));

        $this->assertCount(2, $order->items);
        $this->assertSame(4, $order->items->firstWhere('product_id', $a->id)->quantity);
        $this->assertEquals(400, $order->items->firstWhere('product_id', $b->id)->price);
        $this->assertEquals(8000 + 800, $order->subtotal);
        $this->assertEquals(8800 + 1500 - 500, $order->total_amount);
        $this->assertSame(6, $a->fresh()->quantity);
        $this->assertSame(3, $b->fresh()->quantity);
    }

    public function test_create_can_be_linked_to_a_customer_account(): void
    {
        $customer = Customer::create(['name' => 'Kader', 'email' => 'kader@example.com', 'password' => Hash::make('x'), 'phone' => '0102030405']);
        $p = $this->product();

        $this->post(route('admin.orders.store'), $this->orderPayload([['product_id' => $p->id, 'quantity' => 1]], ['customer_id' => $customer->id]));

        $this->assertSame($customer->id, Order::latest('id')->first()->customer_id);
    }

    public function test_create_is_refused_when_stock_is_insufficient(): void
    {
        $p = $this->product(['quantity' => 2]);

        $this->post(route('admin.orders.store'), $this->orderPayload([['product_id' => $p->id, 'quantity' => 3]]))
            ->assertSessionHas('error');

        $this->assertSame(0, Order::count());
        $this->assertSame(2, $p->fresh()->quantity);
    }

    public function test_create_requires_items_and_contact(): void
    {
        $this->post(route('admin.orders.store'), ['status' => 'pending'])
            ->assertSessionHasErrors(['customer_name', 'customer_phone', 'items']);
    }

    private function existingOrder(Product $a, int $qty = 3): Order
    {
        $this->post(route('admin.orders.store'), $this->orderPayload([['product_id' => $a->id, 'quantity' => $qty]], ['shipping_cost' => 0, 'discount_amount' => 0]));

        return Order::latest('id')->first();
    }

    public function test_edit_items_adjusts_stock_both_ways(): void
    {
        $a = $this->product(['quantity' => 10, 'price' => 1000]);
        $b = $this->product(['quantity' => 10, 'price' => 300]);
        $order = $this->existingOrder($a, 3); // a: 7

        $this->get(route('admin.orders.edit', $order))->assertOk()->assertSee('Ajouter un produit');

        // a : 3 → 1 (rend 2), b ajouté × 4
        $this->put(route('admin.orders.update', $order), $this->orderPayload([
            ['product_id' => $a->id, 'quantity' => 1],
            ['product_id' => $b->id, 'quantity' => 4],
        ], ['shipping_cost' => 0, 'discount_amount' => 0]))->assertRedirect(route('admin.orders.show', $order));

        $this->assertSame(9, $a->fresh()->quantity);
        $this->assertSame(6, $b->fresh()->quantity);
        $this->assertEquals(1000 + 1200, $order->fresh()->total_amount);

        // b retiré complètement → stock rendu
        $this->put(route('admin.orders.update', $order), $this->orderPayload([
            ['product_id' => $a->id, 'quantity' => 1],
        ]));
        $this->assertSame(10, $b->fresh()->quantity);
        $this->assertCount(1, $order->fresh()->items);
        $this->assertEquals(1000 + 1500 - 500, $order->fresh()->total_amount);
    }

    public function test_edit_cannot_exceed_stock(): void
    {
        $a = $this->product(['quantity' => 5]);
        $order = $this->existingOrder($a, 3); // stock 2, max 5 pour cette commande

        $this->put(route('admin.orders.update', $order), $this->orderPayload([['product_id' => $a->id, 'quantity' => 6]]))
            ->assertSessionHas('error');
        $this->assertSame(2, $a->fresh()->quantity);
        $this->assertSame(3, $order->fresh()->items->first()->quantity);

        $this->put(route('admin.orders.update', $order), $this->orderPayload([['product_id' => $a->id, 'quantity' => 5]]));
        $this->assertSame(0, $a->fresh()->quantity);
    }

    public function test_cancelling_from_edit_restores_stock_and_ignores_item_changes(): void
    {
        $a = $this->product(['quantity' => 10]);
        $order = $this->existingOrder($a, 3);

        $this->put(route('admin.orders.update', $order), $this->orderPayload([['product_id' => $a->id, 'quantity' => 8]], ['status' => 'cancelled']));

        $this->assertSame('cancelled', $order->fresh()->status);
        $this->assertSame(10, $a->fresh()->quantity);

        // Annulée : articles figés, pas de réouverture
        $this->put(route('admin.orders.update', $order), $this->orderPayload([['product_id' => $a->id, 'quantity' => 1]], ['status' => 'pending']))
            ->assertSessionHas('error');
        $this->assertSame(10, $a->fresh()->quantity);
    }

    public function test_status_only_update_keeps_existing_totals(): void
    {
        $a = $this->product();
        $order = $this->existingOrder($a, 2);
        $order->forceFill(['total_amount' => 12345])->save(); // total historique

        $this->put(route('admin.orders.update', $order), ['status' => 'completed', 'payment_status' => 'paid']);

        $this->assertEquals(12345, $order->fresh()->total_amount);
        $this->assertSame('completed', $order->fresh()->status);
    }

    public function test_sales_report_and_pdf(): void
    {
        $a = $this->product(['name' => 'Soda Mangue', 'price' => 1000, 'quantity' => 100]);
        $b = $this->product(['name' => 'Soda Bissap', 'price' => 500, 'quantity' => 100]);

        $this->post(route('admin.orders.store'), $this->orderPayload([['product_id' => $a->id, 'quantity' => 3], ['product_id' => $b->id, 'quantity' => 2]], ['shipping_cost' => 0, 'discount_amount' => 0, 'payment_status' => 'paid']));
        $this->post(route('admin.orders.store'), $this->orderPayload([['product_id' => $b->id, 'quantity' => 4]], ['shipping_cost' => 0, 'discount_amount' => 0, 'customer_phone' => '0505050505', 'delivery_city' => 'Yopougon']));
        $cancelled = Order::latest('id')->first();
        $this->post(route('admin.orders.store'), $this->orderPayload([['product_id' => $a->id, 'quantity' => 10]], ['shipping_cost' => 0, 'discount_amount' => 0]));
        Order::latest('id')->first()->cancel();

        $report = \App\Services\SalesReport::fromRequest([])->build();
        $this->assertEquals(4000 + 2000, $report['kpis']['revenue']);
        $this->assertSame(2, $report['kpis']['orders']);
        $this->assertSame(9, $report['kpis']['units']);
        $this->assertSame(1, $report['kpis']['cancelled_count']);
        $this->assertEquals(4000, $report['kpis']['paid_revenue']);

        $mangue = $report['by_product']->firstWhere('name', 'Soda Mangue');
        $bissap = $report['by_product']->firstWhere('name', 'Soda Bissap');
        $this->assertSame(3, $mangue['quantity']);
        $this->assertSame(6, $bissap['quantity']);
        $this->assertSame(2, $bissap['orders']);
        $this->assertEquals(50, round($mangue['share']));

        $this->get(route('admin.reports.sales'))->assertOk()->assertSee('Soda Mangue')->assertSee('Ventes par produit');
        $this->get(route('admin.reports.sales', ['from' => '2020-01-01', 'to' => '2020-01-31']))->assertOk()->assertSee('Aucune vente');

        $pdf = $this->get(route('admin.reports.sales.pdf'));
        $pdf->assertOk();
        $this->assertSame('application/pdf', $pdf->headers->get('content-type'));
        $this->assertStringStartsWith('%PDF', $pdf->getContent());
        $this->assertStringContainsString('attachment', $pdf->headers->get('content-disposition'));
    }

    public function test_reports_are_admin_only(): void
    {
        auth('web')->logout();
        $this->get(route('admin.reports.sales'))->assertRedirect(route('login'));
        $this->get(route('admin.reports.sales.pdf'))->assertRedirect(route('login'));
    }
}
