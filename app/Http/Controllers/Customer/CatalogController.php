<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\SchoolPackage;
use App\Models\Ticket;

class CatalogController extends Controller
{
    public function index()
    {
        return view('customer.catalog.index', [
            'tickets' => Ticket::where('is_active', true)->orderBy('price')->get(),
            'packages' => SchoolPackage::where('is_active', true)->orderBy('price_per_person')->get(),
        ]);
    }

    public function ticket(Ticket $ticket)
    {
        abort_unless($ticket->is_active, 404);

        return view('customer.catalog.ticket', compact('ticket'));
    }

    public function package(SchoolPackage $package)
    {
        abort_unless($package->is_active, 404);

        return view('customer.catalog.package', compact('package'));
    }
}
