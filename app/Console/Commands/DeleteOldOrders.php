<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Order;

class DeleteOldOrders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */

    protected $signature = 'orders:delete-old';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Supprimer les anciennes commandes annulées';
    /**
     * Execute the console command.
     */
    public function handle()
    {
        Order::where('status', 'cancelled')
            ->where('created_at', '<', now()->subMonth())
            ->delete();

        $this->info('Anciennes commandes supprimées');
    }

}
