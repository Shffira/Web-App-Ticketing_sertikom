<?php

namespace App\Console\Commands;

use App\Models\Order;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class BenchmarkQueries extends Command
{
    protected $signature = 'app:benchmark-queries {--limit=50 : Jumlah pesanan yang dimuat}';

    protected $description = 'Membandingkan jumlah kueri daftar pesanan: tanpa dan dengan eager loading (N+1)';

    public function handle(): int
    {
        $limit = (int) $this->option('limit');
        Model::preventLazyLoading(false);

        $render = function ($orders): void {
            foreach ($orders as $order) {
                $order->user->name;
                foreach ($order->items as $item) {
                    $item->itemName();
                }
                $order->eTicket;
            }
        };

        $before = $this->countQueries(function () use ($limit, $render) {
            $render(Order::latest()->limit($limit)->get());
        });

        $after = $this->countQueries(function () use ($limit, $render) {
            $render(Order::with(['user', 'items.ticket', 'items.schoolPackage', 'eTicket'])
                ->latest()->limit($limit)->get());
        });

        $this->table(['Skenario', 'Jumlah kueri'], [
            ['Sebelum optimasi (lazy loading)', $before],
            ['Sesudah optimasi (eager loading)', $after],
        ]);

        $this->info('Dihitung dari '.Order::count().' pesanan di database (maksimal '.$limit.' dimuat).');

        return self::SUCCESS;
    }

    private function countQueries(callable $callback): int
    {
        DB::flushQueryLog();
        DB::enableQueryLog();
        $callback();
        $count = count(DB::getQueryLog());
        DB::disableQueryLog();

        return $count;
    }
}
