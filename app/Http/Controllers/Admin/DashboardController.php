<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\SchoolApplication;
use App\Models\User;
use App\Services\DashboardStats;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request, DashboardStats $dashboardStats)
    {
        // ---- Data lama (tetap dipakai blok "Perlu ditindaklanjuti" dan lainnya) ----
        $stats = [
            'applications_pending' => SchoolApplication::where('status', 'pending')->count(),
            'orders_pending' => Order::where('status', 'pending')->count(),
            'tickets_today' => (int) OrderItem::whereNotNull('ticket_id')
                ->whereHas('order', fn ($q) => $q->where('status', 'paid')->whereDate('created_at', today()))
                ->sum('quantity'),
            'orders_month' => Order::whereYear('created_at', now()->year)
                ->whereMonth('created_at', now()->month)->count(),
            'revenue_month' => (int) Payment::whereNotNull('paid_at')
                ->whereYear('paid_at', now()->year)
                ->whereMonth('paid_at', now()->month)->sum('gross_amount'),
            'customers' => User::where('role', 'customer')->count(),
        ];

        $applications = SchoolApplication::with('schoolPackage')
            ->where('status', 'pending')->oldest()->take(5)->get();

        $orders = Order::with('user')->latest()->take(5)->get();

        $insights = $dashboardStats->insights();

        // ---- Statistik baru (filter periode) ----
        $periode = in_array($request->query('periode'), ['hari', 'minggu', 'bulan', 'tahun'], true)
            ? $request->query('periode')
            : 'bulan';

        $now = now();

        [$mulai, $akhir, $mulaiLalu, $akhirLalu] = match ($periode) {
            'hari' => [
                $now->copy()->startOfDay(), $now->copy()->endOfDay(),
                $now->copy()->subDay()->startOfDay(), $now->copy()->subDay()->endOfDay(),
            ],
            'minggu' => [
                $now->copy()->startOfWeek(), $now->copy()->endOfWeek(),
                $now->copy()->subWeek()->startOfWeek(), $now->copy()->subWeek()->endOfWeek(),
            ],
            'tahun' => [
                $now->copy()->startOfYear(), $now->copy()->endOfYear(),
                $now->copy()->subYear()->startOfYear(), $now->copy()->subYear()->endOfYear(),
            ],
            default => [
                $now->copy()->startOfMonth(), $now->copy()->endOfMonth(),
                $now->copy()->subMonth()->startOfMonth(), $now->copy()->subMonth()->endOfMonth(),
            ],
        };

        $pendapatan = fn (Carbon $a, Carbon $b) => (int) Payment::whereNotNull('paid_at')
            ->whereBetween('paid_at', [$a, $b])->sum('gross_amount');

        $tiket = fn (Carbon $a, Carbon $b) => (int) OrderItem::whereNotNull('ticket_id')
            ->whereHas('order', fn ($q) => $q->where('status', 'paid')->whereBetween('created_at', [$a, $b]))
            ->sum('quantity');

        $pesanan = fn (Carbon $a, Carbon $b) => Order::whereBetween('created_at', [$a, $b])->count();

        $pelanggan = fn (Carbon $a, Carbon $b) => User::where('role', 'customer')
            ->whereBetween('created_at', [$a, $b])->count();

        // Persentase naik/turun; null jika periode lalu = 0 (belum ada pembanding)
        $tren = fn ($sekarang, $lalu) => $lalu > 0 ? (($sekarang - $lalu) / $lalu) * 100 : null;

        $kartuData = [
            ['Total pendapatan', 'rupiah', $pendapatan, true],
            ['Tiket terjual', 'angka', $tiket, false],
            ['Pesanan', 'angka', $pesanan, false],
            ['Pelanggan baru', 'angka', $pelanggan, false],
        ];

        $kartu = array_map(function ($k) use ($mulai, $akhir, $mulaiLalu, $akhirLalu, $tren) {
            [$label, $format, $hitung, $gelap] = $k;
            $sekarang = $hitung($mulai, $akhir);
            $lalu = $hitung($mulaiLalu, $akhirLalu);

            return [
                'label' => $label,
                'nilai' => $sekarang,
                'tren' => $tren($sekarang, $lalu),
                'format' => $format,
                'gelap' => $gelap,
            ];
        }, $kartuData);

        // ---- Grafik pendapatan (dikelompokkan di PHP agar aman di MySQL/SQLite/PostgreSQL) ----
        [$grafikLabel, $kunci, $grafikAktif] = match ($periode) {
            'hari' => [
                array_map(fn ($h) => str_pad($h, 2, '0', STR_PAD_LEFT), range(0, 23)),
                fn (Carbon $t) => $t->hour,
                $now->hour,
            ],
            'minggu' => [
                ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'],
                fn (Carbon $t) => $t->dayOfWeekIso - 1,
                $now->dayOfWeekIso - 1,
            ],
            'tahun' => [
                ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
                fn (Carbon $t) => $t->month - 1,
                $now->month - 1,
            ],
            default => [
                range(1, $now->daysInMonth),
                fn (Carbon $t) => $t->day - 1,
                $now->day - 1,
            ],
        };

        $grafikNilai = array_fill(0, count($grafikLabel), 0);

        Payment::whereNotNull('paid_at')
            ->whereBetween('paid_at', [$mulai, $akhir])
            ->get(['paid_at', 'gross_amount'])
            ->each(function ($p) use (&$grafikNilai, $kunci) {
                $i = $kunci(Carbon::parse($p->paid_at));
                $grafikNilai[$i] = ($grafikNilai[$i] ?? 0) + (int) $p->gross_amount;
            });

        // ---- Donat: persentase pesanan lunas pada periode ----
        $totalPesanan = $pesanan($mulai, $akhir);
        $pesananLunas = Order::where('status', 'paid')->whereBetween('created_at', [$mulai, $akhir])->count();
        $pesananLunasPersen = $totalPesanan ? ($pesananLunas / $totalPesanan) * 100 : 0;

        $rentangLabel = $mulai->copy()->locale('id')->translatedFormat('j M Y')
            . ' - ' . $akhir->copy()->locale('id')->translatedFormat('j M Y');

        return view('admin.dashboard', compact(
            'stats', 'applications', 'orders', 'insights',
            'periode', 'rentangLabel', 'kartu',
            'grafikLabel', 'grafikNilai', 'grafikAktif', 'pesananLunasPersen'
        ));
    }
}