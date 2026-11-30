<?php

namespace App\Services;

use App\Models\OrderItem;
use Illuminate\Support\Collection;

class TicketAvailability
{
    /**
     * Sisa kuota tiap tiket pada satu tanggal kunjungan, dihitung dengan satu kueri.
     * Pesanan pending dan paid dihitung; null berarti tanpa batas kuota.
     *
     * @return array<int, int|null> [ticket_id => sisa]
     */
    public function forDate(Collection $tickets, string $date): array
    {
        $limited = $tickets->whereNotNull('daily_quota');

        $sold = $limited->isEmpty()
            ? collect()
            : OrderItem::query()
                ->selectRaw('ticket_id, SUM(quantity) as sold')
                ->whereIn('ticket_id', $limited->pluck('id'))
                ->whereHas('order', fn ($q) => $q
                    ->whereDate('visit_date', $date)
                    ->whereIn('status', ['pending', 'paid']))
                ->groupBy('ticket_id')
                ->pluck('sold', 'ticket_id');

        return $tickets->mapWithKeys(fn ($ticket) => [
            $ticket->id => $ticket->daily_quota === null
                ? null
                : max(0, $ticket->daily_quota - (int) ($sold[$ticket->id] ?? 0)),
        ])->all();
    }
}
