<?php

namespace App\Services;

use App\Models\OrderItem;
use App\Models\Payment;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class DashboardStats
{
    /**
     * Statistik untuk dashboard admin. Semua angka dihitung dari pembayaran yang sudah lunas
     * (payments.paid_at terisi), hanya lewat kueri SUM/COUNT dengan GROUP BY.
     *
     * @return array{labels: array<string,string>, revenue: array<string,int|null>, top: Collection}
     */
    public function insights(?Carbon $now = null): array
    {
        $now = ($now ?? now())->copy();

        $monthStart = $now->copy()->startOfMonth();
        $monthEnd = $now->copy()->endOfMonth();
        $lastStart = $now->copy()->subMonthNoOverflow()->startOfMonth();
        $lastEnd = $lastStart->copy()->endOfMonth();

        // Pembanding yang adil: bulan lalu sampai tanggal yang sama (bukan satu bulan penuh).
        $lastSameEnd = $lastStart->copy()->addDays($now->day - 1)->endOfDay();
        if ($lastSameEnd->gt($lastEnd)) {
            $lastSameEnd = $lastEnd->copy();
        }

        $thisMonth = $this->revenue($monthStart, $monthEnd);
        $lastSame = $this->revenue($lastStart, $lastSameEnd);

        return [
            'labels' => [
                'this_month' => $now->translatedFormat('F Y'),
                'last_month' => $lastStart->translatedFormat('F Y'),
                'year' => 'Tahun '.$now->year,
                'same_period' => '1 sampai '.$lastSameEnd->translatedFormat('j F'),
            ],
            'revenue' => [
                'this_month' => $thisMonth,
                'last_month' => $this->revenue($lastStart, $lastEnd),
                'last_same_period' => $lastSame,
                'year' => $this->revenue($now->copy()->startOfYear(), $now->copy()->endOfYear()),
                // null = belum ada pembanding (bulan lalu periode sama bernilai 0)
                'change_percent' => $lastSame > 0 ? (int) round((($thisMonth - $lastSame) / $lastSame) * 100) : null,
            ],
            'top' => $this->topProducts($monthStart, $monthEnd),
        ];
    }

    public function revenue(Carbon $from, Carbon $to): int
    {
        return (int) Payment::whereNotNull('paid_at')
            ->whereBetween('paid_at', [$from, $to])
            ->sum('gross_amount');
    }

    /** Tiket dan paket terlaris pada rentang tanggal pembayaran. */
    public function topProducts(Carbon $from, Carbon $to, int $limit = 5): Collection
    {
        return OrderItem::query()
            ->selectRaw("COALESCE(tickets.name, school_packages.name) as name")
            ->selectRaw("CASE WHEN order_items.ticket_id IS NOT NULL THEN 'Tiket' ELSE 'Paket sekolah' END as kind")
            ->selectRaw('SUM(order_items.quantity) as qty')
            ->selectRaw('SUM(order_items.subtotal) as revenue')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->leftJoin('tickets', 'tickets.id', '=', 'order_items.ticket_id')
            ->leftJoin('school_packages', 'school_packages.id', '=', 'order_items.school_package_id')
            ->where('orders.status', 'paid')
            ->whereExists(fn ($q) => $q->selectRaw('1')
                ->from('payments')
                ->whereColumn('payments.order_id', 'orders.id')
                ->whereNotNull('payments.paid_at')
                ->whereBetween('payments.paid_at', [$from, $to]))
            ->groupBy('order_items.ticket_id', 'order_items.school_package_id', 'tickets.name', 'school_packages.name')
            ->orderByDesc('qty')
            ->limit($limit)
            ->get();
    }
}
