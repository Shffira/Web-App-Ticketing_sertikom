<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');
        $search = trim((string) $request->query('q'));

        $orders = Order::with(['user', 'items.ticket', 'items.schoolPackage', 'eTicket'])
            ->when(in_array($status, array_keys(Order::LABELS), true), fn ($q) => $q->where('status', $status))
            ->when($search !== '', fn ($q) => $q->where('order_code', 'like', "%{$search}%"))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.orders.index', compact('orders', 'status', 'search'));
    }

    public function show(Order $order)
    {
        $order->load(['user', 'items.ticket', 'items.schoolPackage', 'payments', 'eTicket', 'schoolApplication']);

        return view('admin.orders.show', compact('order'));
    }
}
