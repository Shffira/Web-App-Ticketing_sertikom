<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\SchoolApplication;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class OrderService
{
    /**
     * Membuat pesanan tiket umum. Semua harga dan total dihitung di sini (server),
     * input harga dari browser tidak pernah dipakai.
     *
     * @param  array<int|string,int|string>  $quantities  [ticket_id => jumlah]
     */
    public function createTicketOrder(User $user, string $visitDate, array $quantities): Order
    {
        $quantities = array_filter(
            array_map('intval', $quantities),
            fn (int $qty) => $qty > 0
        );

        if ($quantities === []) {
            throw ValidationException::withMessages(['quantities' => 'Pilih minimal satu tiket dengan jumlah lebih dari 0.']);
        }

        return DB::transaction(function () use ($user, $visitDate, $quantities) {
            $tickets = Ticket::whereIn('id', array_keys($quantities))
                ->where('is_active', true)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            if ($tickets->count() !== count($quantities)) {
                throw ValidationException::withMessages(['quantities' => 'Ada tiket yang sudah tidak tersedia. Muat ulang halaman lalu pilih lagi.']);
            }

            $total = 0;
            $rows = [];

            foreach ($quantities as $ticketId => $qty) {
                $ticket = $tickets[$ticketId];

                if ($ticket->daily_quota !== null) {
                    $sold = (int) OrderItem::where('ticket_id', $ticketId)
                        ->whereHas('order', fn ($q) => $q
                            ->whereDate('visit_date', $visitDate)
                            ->whereIn('status', ['pending', 'paid']))
                        ->sum('quantity');

                    if ($sold + $qty > $ticket->daily_quota) {
                        $left = max(0, $ticket->daily_quota - $sold);
                        throw ValidationException::withMessages([
                            'quantities' => "Kuota {$ticket->name} pada tanggal tersebut tersisa {$left} tiket.",
                        ]);
                    }
                }

                $subtotal = $ticket->price * $qty;
                $total += $subtotal;

                $rows[] = [
                    'ticket_id' => $ticket->id,
                    'quantity' => $qty,
                    'unit_price' => $ticket->price,
                    'subtotal' => $subtotal,
                ];
            }

            $order = Order::create([
                'user_id' => $user->id,
                'order_code' => $this->makeCode('TNP'),
                'type' => 'ticket',
                'visit_date' => $visitDate,
                'total_amount' => $total,
                'status' => 'pending',
            ]);

            $order->items()->createMany($rows);

            return $order;
        });
    }

    /** Membuat pesanan dari pengajuan sekolah yang disetujui admin. */
    public function createFromApplication(SchoolApplication $application): Order
    {
        $package = $application->schoolPackage;
        $total = $package->price_per_person * $application->participant_count;

        return DB::transaction(function () use ($application, $package, $total) {
            $order = Order::create([
                'user_id' => $application->user_id,
                'school_application_id' => $application->id,
                'order_code' => $this->makeCode('SKL'),
                'type' => 'school',
                'visit_date' => $application->visit_date,
                'total_amount' => $total,
                'status' => 'pending',
            ]);

            $order->items()->create([
                'school_package_id' => $package->id,
                'quantity' => $application->participant_count,
                'unit_price' => $package->price_per_person,
                'subtotal' => $total,
            ]);

            return $order;
        });
    }

    private function makeCode(string $prefix): string
    {
        do {
            $code = $prefix.'-'.now()->format('ymd').'-'.strtoupper(Str::random(5));
        } while (Order::where('order_code', $code)->exists());

        return $code;
    }
}
