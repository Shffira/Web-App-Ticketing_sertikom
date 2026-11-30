<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TicketController extends Controller
{
    public function index()
    {
        return view('admin.tickets.index', ['tickets' => Ticket::latest()->paginate(10)]);
    }

    public function create()
    {
        return view('admin.tickets.form', ['ticket' => new Ticket(['is_active' => true])]);
    }

    public function store(Request $request)
    {
        Ticket::create($this->validated($request));

        return redirect()->route('admin.tickets.index')->with('success', 'Tiket berhasil ditambahkan.');
    }

    public function edit(Ticket $ticket)
    {
        return view('admin.tickets.form', compact('ticket'));
    }

    public function update(Request $request, Ticket $ticket)
    {
        $ticket->update($this->validated($request, $ticket));

        return redirect()->route('admin.tickets.index')->with('success', 'Tiket berhasil diperbarui.');
    }

    public function destroy(Ticket $ticket)
    {
        // Tiket yang sudah pernah dipesan tidak dihapus agar riwayat pesanan tetap utuh.
        if ($ticket->orderItems()->exists()) {
            $ticket->update(['is_active' => false]);

            return back()->with('success', 'Tiket sudah pernah dipesan, jadi dinonaktifkan dan tidak dihapus.');
        }

        $ticket->delete();

        return back()->with('success', 'Tiket berhasil dihapus.');
    }

    private function validated(Request $request, ?Ticket $ticket = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('tickets', 'name')->ignore($ticket?->id)],
            'description' => ['nullable', 'string', 'max:1000'],
            'price' => ['required', 'integer', 'min:0', 'max:100000000'],
            'daily_quota' => ['nullable', 'integer', 'min:1', 'max:100000'],
        ]);

        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
