<?php

namespace Database\Seeders;

use App\Models\ETicket;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Data demo untuk uji performa (N+1). Jalankan manual:
 *   php artisan db:seed --class=DemoSeeder
 */
class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(TicketSeeder::class);

        $user = User::where('email', 'pelanggan@nicepark.test')->first()
            ?? User::factory()->create(['email' => 'pelanggan@nicepark.test', 'role' => 'customer']);

        $tickets = Ticket::all();

        for ($i = 1; $i <= 40; $i++) {
            $status = ['pending', 'paid', 'paid', 'expired'][$i % 4];
            $ticket = $tickets->random();
            $qty = random_int(1, 5);

            $order = Order::create([
                'user_id' => $user->id,
                'order_code' => 'DEMO-'.str_pad((string) $i, 4, '0', STR_PAD_LEFT).'-'.strtoupper(Str::random(3)),
                'type' => 'ticket',
                'visit_date' => now()->addDays(random_int(1, 30)),
                'total_amount' => $ticket->price * $qty,
                'status' => $status,
            ]);

            $order->items()->create([
                'ticket_id' => $ticket->id,
                'quantity' => $qty,
                'unit_price' => $ticket->price,
                'subtotal' => $ticket->price * $qty,
            ]);

            if ($status === 'paid') {
                Payment::create([
                    'order_id' => $order->id,
                    'midtrans_order_id' => 'DEMO-PAY-'.str_pad((string) $i, 4, '0', STR_PAD_LEFT),
                    'gross_amount' => $order->total_amount,
                    'transaction_status' => 'settlement',
                    'payment_type' => 'bank_transfer',
                    'paid_at' => now()->subDays(random_int(0, 75)),
                ]);

                ETicket::create([
                    'order_id' => $order->id,
                    'ticket_code' => 'ET-DEMO'.str_pad((string) $i, 4, '0', STR_PAD_LEFT),
                    'issued_at' => now(),
                ]);
            }
        }
    }
}
