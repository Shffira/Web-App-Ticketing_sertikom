<?php

namespace Tests\Feature;

use App\Models\ETicket;
use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ViewSwitcherTest extends TestCase
{
    use RefreshDatabase, TestHelpers;

    private function paidOrderWithETicket(User $user, string $code): Order
    {
        $order = $this->orderFor($user, 50000, 'paid');
        ETicket::create(['order_id' => $order->id, 'ticket_code' => $code, 'issued_at' => now()]);

        return $order;
    }

    public function test_halaman_eticket_punya_empat_mode_tampilan_dan_tabel(): void
    {
        $user = $this->customer();
        $this->paidOrderWithETicket($user, 'ET-UJI0001');

        $this->actingAs($user)->get('/pelanggan/etiket')->assertOk()
            ->assertSee('data-vs-switch="etickets"', false)
            ->assertSee('data-view="large"', false)
            ->assertSee('Kartu besar')
            ->assertSee('Kartu kecil')
            ->assertSee('Rincian')
            ->assertSee('ET-UJI0001')
            ->assertSee('<table', false);
    }

    public function test_riwayat_pesanan_membuka_dalam_mode_tabel_dan_bisa_diganti(): void
    {
        $user = $this->customer();
        $order = $this->orderFor($user);

        $this->actingAs($user)->get('/pelanggan/pesanan')->assertOk()
            ->assertSee('data-vs-switch="orders"', false)
            ->assertSee('data-view="table"', false)
            ->assertSee($order->order_code)
            ->assertSee('Kartu besar');
    }

    public function test_tanpa_data_tidak_ada_tombol_tampilan(): void
    {
        $this->actingAs($this->customer())->get('/pelanggan/etiket')->assertOk()
            ->assertSee('Belum ada e-ticket')
            ->assertDontSee('data-vs-switch', false);
    }

    public function test_pagination_berbahasa_indonesia(): void
    {
        $user = $this->customer();
        for ($i = 1; $i <= 12; $i++) {
            $this->paidOrderWithETicket($user, 'ET-PG'.str_pad((string) $i, 4, '0', STR_PAD_LEFT));
        }

        $this->app->setLocale('id');

        $this->actingAs($user)->get('/pelanggan/etiket')->assertOk()
            ->assertSee('Menampilkan')
            ->assertDontSee('Showing');
    }
}
