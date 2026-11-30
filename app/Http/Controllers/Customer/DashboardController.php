<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\ETicket;
use App\Models\Order;
use App\Models\SchoolApplication;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = auth()->id();

        // E-ticket yang masih berlaku (tanggal kunjungan hari ini atau nanti)
        $etickets = ETicket::with('order.items.ticket', 'order.items.schoolPackage')
            ->whereHas('order', fn ($q) => $q->where('user_id', $userId)->whereDate('visit_date', '>=', today()))
            ->latest('issued_at')
            ->take(4)
            ->get();

        $orders = Order::with('items')
            ->where('user_id', $userId)
            ->latest()
            ->take(5)
            ->get();

        $applications = SchoolApplication::with(['schoolPackage', 'order'])
            ->where('user_id', $userId)
            ->latest()
            ->take(3)
            ->get();

        return view('customer.dashboard', compact('etickets', 'orders', 'applications'));
    }
}
