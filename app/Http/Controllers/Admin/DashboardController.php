<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\SchoolApplication;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'applications_pending' => SchoolApplication::where('status', 'pending')->count(),

            'orders_pending' => Order::where('status', 'pending')->count(),

            'tickets_today' => (int) OrderItem::whereNotNull('ticket_id')
                ->whereHas('order', fn ($q) => $q->where('status', 'paid')->whereDate('created_at', today()))
                ->sum('quantity'),

            'orders_month' => Order::whereYear('created_at', now()->year)
                ->whereMonth('created_at', now()->month)
                ->count(),

            // Pendapatan bulan ini berdasarkan pesanan yang sudah lunas
            'revenue_month' => (int) Order::where('status', 'paid')
                ->whereYear('created_at', now()->year)
                ->whereMonth('created_at', now()->month)
                ->sum('total_amount'),

            'customers' => User::where('role', 'customer')->count(),
        ];

        $applications = SchoolApplication::with('schoolPackage')
            ->where('status', 'pending')
            ->oldest()
            ->take(5)
            ->get();

        $orders = Order::with('user')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'applications', 'orders'));
    }
}
