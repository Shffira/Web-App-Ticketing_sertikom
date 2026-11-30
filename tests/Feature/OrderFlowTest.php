<?php

namespace Tests\Feature;

use App\Models\Order;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderFlowTest extends TestCase
{
    use RefreshDatabase, TestHelpers;

    public function test_total_dihitung_di_server_dan_harga_palsu_diabaikan(): void
    {
        $user = $this->customer();
        $a = $this->ticket(50000);
        $b = $this->ticket(35000);

        $this->actingAs($user)->post('/pelanggan/pesanan', [
            'visit_date' => $this->visitDate(),
            'quantities' => [$a->id => 3, $b->id => 2],
            'total_amount' => 1,   // dipalsukan
            'price' => 1,          // dipalsukan
        ])->assertRedirect();

        $order = Order::with('items')->firstOrFail();
        $this->assertSame(3 * 50000 + 2 * 35000, $order->total_amount);
        $this->assertSame('pending', $order->status);
        $this->assertSame($user->id, $order->user_id);
        $this->assertCount(2, $order->items);
        $this->assertSame(50000, $order->items->firstWhere('ticket_id', $a->id)->unit_price);
    }

    public function test_pesanan_kosong_ditolak(): void
    {
        $t = $this->ticket();

        $this->actingAs($this->customer())->post('/pelanggan/pesanan', [
            'visit_date' => $this->visitDate(), 'quantities' => [$t->id => 0],
        ])->assertSessionHasErrors('quantities');

        $this->assertSame(0, Order::count());
    }

    public function test_tanggal_lampau_ditolak(): void
    {
        $t = $this->ticket();

        $this->actingAs($this->customer())->post('/pelanggan/pesanan', [
            'visit_date' => now()->subDay()->toDateString(), 'quantities' => [$t->id => 1],
        ])->assertSessionHasErrors('visit_date');
    }

    public function test_tiket_nonaktif_tidak_bisa_dipesan(): void
    {
        $t = $this->ticket(50000, null, false);

        $this->actingAs($this->customer())->post('/pelanggan/pesanan', [
            'visit_date' => $this->visitDate(), 'quantities' => [$t->id => 1],
        ])->assertSessionHasErrors('quantities');

        $this->assertSame(0, Order::count());
    }

    public function test_kuota_harian_dijaga(): void
    {
        $t = $this->ticket(50000, 5);
        $date = $this->visitDate();

        $this->actingAs($this->customer())->post('/pelanggan/pesanan', ['visit_date' => $date, 'quantities' => [$t->id => 4]])
            ->assertSessionHasNoErrors();

        $this->actingAs($this->customer())->post('/pelanggan/pesanan', ['visit_date' => $date, 'quantities' => [$t->id => 2]])
            ->assertSessionHasErrors('quantities');

        $this->assertSame(1, Order::count());
    }

    public function test_pelanggan_tidak_bisa_melihat_atau_membayar_pesanan_orang_lain(): void
    {
        $owner = $this->customer();
        $order = $this->orderFor($owner);

        $this->actingAs($this->customer())->get("/pelanggan/pesanan/{$order->id}")->assertForbidden();
        $this->actingAs($this->customer())->post("/pelanggan/pesanan/{$order->id}/bayar")->assertForbidden();
        $this->actingAs($owner)->get("/pelanggan/pesanan/{$order->id}")->assertOk();
    }

    public function test_pesanan_lunas_tidak_bisa_dibayar_lagi(): void
    {
        $user = $this->customer();
        $order = $this->orderFor($user, 50000, 'paid');

        $this->actingAs($user)->postJson("/pelanggan/pesanan/{$order->id}/bayar")->assertStatus(422);
    }

    public function test_perintah_kedaluwarsa_hanya_menyentuh_pesanan_lama(): void
    {
        $user = $this->customer();
        $old = $this->orderFor($user);
        $old->forceFill(['created_at' => now()->subHours(30)])->save();
        $fresh = $this->orderFor($user);

        $this->artisan('orders:expire-pending')->assertSuccessful();

        $this->assertSame('expired', $old->fresh()->status);
        $this->assertSame('pending', $fresh->fresh()->status);
    }
}
