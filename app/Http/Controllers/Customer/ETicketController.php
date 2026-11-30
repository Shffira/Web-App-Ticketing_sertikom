<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\ETicket;

class ETicketController extends Controller
{
    public function index()
    {
        $etickets = ETicket::with(['order.items.ticket', 'order.items.schoolPackage'])
            ->whereHas('order', fn ($q) => $q->where('user_id', auth()->id()))
            ->latest('issued_at')
            ->paginate(10);

        return view('customer.etickets.index', compact('etickets'));
    }

    public function show(ETicket $eticket)
    {
        $eticket->load(['order.items.ticket', 'order.items.schoolPackage', 'order.user']);

        abort_unless($eticket->order->user_id === auth()->id(), 403, 'E-ticket ini bukan milik Anda.');

        return view('customer.etickets.show', ['eticket' => $eticket]);
    }
}
