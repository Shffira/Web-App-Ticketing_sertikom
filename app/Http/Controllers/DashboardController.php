<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\SchoolApplication;
use App\Models\User;

class DashboardController extends Controller
{
    public function admin()
    {
        $stats = [
            'proposals_pending' => SchoolApplication::where('status', 'pending')->count(),
            // Pesanan yang belum dibayar
            'payments_pending'  => Order::where('status', 'pending')->count(),
            'tickets_today'     => (int) OrderItem::whereHas('order', fn ($q) =>
                                        $q->where('status', 'paid')->whereDate('created_at', today())
                                    )->sum('quantity'),
            'orders_month'      => Order::whereYear('created_at', now()->year)
                                        ->whereMonth('created_at', now()->month)
                                        ->count(),
            'revenue_month'     => (int) Order::where('status', 'paid')
                                        ->whereYear('created_at', now()->year)
                                        ->whereMonth('created_at', now()->month)
                                        ->sum('total_amount'),
            'customers'         => User::where('role', 'customer')->count(),
        ];

        $proposals = SchoolApplication::where('status', 'pending')
            ->latest()->take(5)->get()
            ->map(fn ($a) => [
                'school'       => $a->school_name,
                'pic'          => $a->pic_name,
                'date'         => $a->visit_date->translatedFormat('j M Y'),
                'participants' => $a->participant_count,
            ]);

        $statusLabel = [
            'pending'   => 'Menunggu',
            'paid'      => 'Lunas',
            'cancelled' => 'Ditolak',
            'expired'   => 'Ditolak',
        ];

        $orders = Order::with('user')->latest()->take(5)->get()
            ->map(fn ($o) => [
                'code'     => $o->code,
                'customer' => $o->user->name,
                'total'    => $o->total_amount,
                'status'   => $statusLabel[$o->status] ?? 'Menunggu',
            ]);

        return view('admin.dashboard', compact('stats', 'proposals', 'orders'));
    }

    public function customer()
    {
        $userId = auth()->id();

        // E-ticket aktif: pesanan lunas dengan tanggal kunjungan hari ini atau nanti
        $etickets = Order::with('items')
            ->where('user_id', $userId)
            ->where('status', 'paid')
            ->whereDate('visit_date', '>=', today())
            ->get()
            ->map(fn ($o) => [
                'code' => $o->code,
                'name' => 'Tiket umum',
                'date' => $o->visit_date->translatedFormat('j M Y'),
                'qty'  => $o->items->sum('quantity'),
            ]);

        $orderLabel = [
            'pending'   => 'Menunggu pembayaran',
            'paid'      => 'Lunas',
            'cancelled' => 'Ditolak',
            'expired'   => 'Ditolak',
        ];

        $applicationLabel = [
            'pending'  => 'Menunggu persetujuan',
            'approved' => 'Menunggu pembayaran',
            'paid'     => 'Lunas',
            'rejected' => 'Ditolak',
        ];

        $ticketOrders = Order::where('user_id', $userId)
            ->whereNull('school_application_id')
            ->latest()->take(5)->get()
            ->map(fn ($o) => [
                'code'   => $o->code,
                'type'   => 'Tiket umum',
                'at'     => $o->created_at,
                'date'   => $o->visit_date->translatedFormat('j M Y'),
                'total'  => $o->total_amount,
                'status' => $orderLabel[$o->status] ?? 'Menunggu pembayaran',
            ]);

        $applications = SchoolApplication::with('order')
            ->where('user_id', $userId)
            ->latest()->take(5)->get()
            ->map(fn ($a) => [
                'code'   => 'SK-' . str_pad($a->id, 4, '0', STR_PAD_LEFT),
                'type'   => 'Paket sekolah',
                'at'     => $a->created_at,
                'date'   => $a->visit_date->translatedFormat('j M Y'),
                'total'  => $a->order?->total_amount ?? 0,
                'status' => $applicationLabel[$a->status] ?? 'Menunggu persetujuan',
            ]);

        $orders = $ticketOrders->concat($applications)
            ->sortByDesc('at')->take(5)->values();

        return view('customer.dashboard', compact('etickets', 'orders'));
    }
}