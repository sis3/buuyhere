<?php

namespace App\Console\Commands;

use App\Models\Order;
use App\Support\DiscordNotifier;
use Illuminate\Console\Command;

class DiscordTest extends Command
{
    protected $signature = 'discord:test {--order : Envoie la dernière commande au lieu d\'un simple message}';

    protected $description = 'Teste l\'envoi des notifications de commande sur Discord';

    public function handle(): int
    {
        $url = DiscordNotifier::webhookUrl();
        $this->line('Webhook : ' . ($url ? substr($url, 0, 50) . '…' : '(vide)'));

        if ($this->option('order')) {
            $order = Order::latest()->first();

            if (! $order) {
                $this->error('Aucune commande en base.');

                return self::FAILURE;
            }

            // Même message que celui envoyé au checkout
            $controller = app(\App\Http\Controllers\CheckoutController::class);
            (new \ReflectionMethod($controller, 'notifyDiscord'))->invoke($controller, $order);

            $this->info("Commande {$order->order_number} envoyée (en cas d'échec, voir storage/logs/laravel.log).");

            return self::SUCCESS;
        } else {
            $result = DiscordNotifier::send([
                'username' => DiscordNotifier::siteName() . ' Commandes',
                'content' => '✅ Test : les notifications de commande ' . DiscordNotifier::siteName() . ' arrivent bien sur ce salon.',
            ]);
        }

        $result['ok'] ? $this->info($result['message']) : $this->error($result['message']);

        return $result['ok'] ? self::SUCCESS : self::FAILURE;
    }
}
