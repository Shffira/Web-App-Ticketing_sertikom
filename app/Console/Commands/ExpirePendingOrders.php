<?php

namespace App\Console\Commands;

use App\Models\Order;
use Illuminate\Console\Command;

class ExpirePendingOrders extends Command
{
    protected $signature = 'orders:expire-pending {--hours=24 : Batas umur pesanan belum dibayar}';

    protected $description = 'Menandai pesanan yang belum dibayar melewati batas waktu sebagai kedaluwarsa';

    public function handle(): int
    {
        $count = Order::where('status', 'pending')
            ->where('created_at', '<', now()->subHours((int) $this->option('hours')))
            ->update(['status' => 'expired']);

        $this->info("{$count} pesanan ditandai kedaluwarsa.");

        return self::SUCCESS;
    }
}
