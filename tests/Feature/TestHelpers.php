<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\SchoolPackage;
use App\Models\Ticket;
use App\Models\User;

/** Fungsi bantu untuk membuat data uji. */
trait TestHelpers
{
    protected function admin(): User
    {
        return User::factory()->create(['role' => 'admin']);
    }

    protected function customer(): User
    {
        return User::factory()->create(['role' => 'customer']);
    }

    protected function ticket(int $price = 50000, ?int $quota = null, bool $active = true): Ticket
    {
        return Ticket::create([
            'name' => 'Tiket '.uniqid(), 'price' => $price, 'daily_quota' => $quota, 'is_active' => $active,
        ]);
    }

    protected function package(int $price = 45000, int $min = 20): SchoolPackage
    {
        return SchoolPackage::create([
            'name' => 'Paket '.uniqid(), 'price_per_person' => $price, 'min_participants' => $min, 'is_active' => true,
        ]);
    }

    protected function orderFor(User $user, int $total = 50000, string $status = 'pending'): Order
    {
        $ticket = $this->ticket($total);

        $order = Order::create([
            'user_id' => $user->id, 'order_code' => 'TNP-'.strtoupper(uniqid()), 'type' => 'ticket',
            'visit_date' => now()->addDays(3)->toDateString(), 'total_amount' => $total, 'status' => $status,
        ]);
        $order->items()->create(['ticket_id' => $ticket->id, 'quantity' => 1, 'unit_price' => $total, 'subtotal' => $total]);

        return $order;
    }

    protected function visitDate(int $days = 3): string
    {
        return now()->addDays($days)->toDateString();
    }
}
