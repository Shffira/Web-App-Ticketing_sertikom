<?php

namespace App\Http\Controllers;

use App\Models\SchoolPackage;
use App\Models\Ticket;
use App\Services\TicketAvailability;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class HomeController extends Controller
{
    public function index(Request $request, TicketAvailability $availability)
    {
        $validator = Validator::make($request->query(), [
            'tanggal' => ['nullable', 'date', 'after_or_equal:today', 'before_or_equal:'.now()->addYear()->toDateString()],
            'jumlah' => ['nullable', 'integer', 'min:1', 'max:50'],
            'jenis' => ['nullable', 'integer'],
        ], [
            'tanggal.after_or_equal' => 'Tanggal kunjungan tidak boleh sebelum hari ini.',
            'tanggal.before_or_equal' => 'Tanggal kunjungan maksimal satu tahun ke depan.',
            'tanggal.date' => 'Tanggal kunjungan tidak valid.',
            'jumlah.integer' => 'Jumlah tiket harus berupa angka.',
            'jumlah.min' => 'Jumlah tiket minimal 1.',
            'jumlah.max' => 'Jumlah tiket maksimal 50.',
        ]);

        $searchErrors = $validator->errors();
        $valid = $validator->valid(); // hanya kolom yang lolos validasi

        $date = isset($valid['tanggal']) ? Carbon::parse($valid['tanggal'])->toDateString() : now()->addDay()->toDateString();
        $quantity = (int) ($valid['jumlah'] ?? 1);
        $typeId = isset($valid['jenis']) ? (int) $valid['jenis'] : null;

        $tickets = Ticket::where('is_active', true)->orderBy('price')->get();
        $remaining = $availability->forDate($tickets, $date);

        $rows = $tickets
            ->when($typeId, fn ($c) => $c->where('id', $typeId))
            ->map(function (Ticket $ticket) use ($remaining, $quantity) {
                $left = $remaining[$ticket->id];
                $state = $left === null ? 'ok' : ($left === 0 ? 'full' : ($left < $quantity ? 'short' : 'ok'));

                return ['ticket' => $ticket, 'left' => $left, 'state' => $state];
            })
            ->values();

        $weekend = now()->isWeekend() ? now() : now()->next(Carbon::SATURDAY);

        return view('home', [
            'date' => $date,
            'dateLabel' => Carbon::parse($date)->translatedFormat('l, j F Y'),
            'quantity' => $quantity,
            'typeId' => $typeId,
            'tickets' => $tickets,
            'rows' => $rows,
            'searchErrors' => $searchErrors,
            'sample' => $tickets->first(),
            'packages' => SchoolPackage::where('is_active', true)->orderBy('price_per_person')->take(6)->get(),
            'quick' => [
                'Hari ini' => now()->toDateString(),
                'Besok' => now()->addDay()->toDateString(),
                'Akhir pekan ini' => $weekend->toDateString(),
            ],
        ]);
    }
}
