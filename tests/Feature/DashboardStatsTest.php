<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\SchoolPackage;
use App\Models\Ticket;
use App\Services\DashboardStats;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardStatsTest extends TestCase
{
    use RefreshDatabase, TestHelpers;

    private function paid(string $paidAt, int $amount, ?Ticket $ticket = null, ?SchoolPackage $package = null, int $qty = 1, string $status = 'paid'): Order
    {
        $order = Order::create([
            'user_id' => $this->customer()->id, 'order_code' => 'TNP-'.strtoupper(uniqid()), 'type' => $package ? 'school' : 'ticket',
            'visit_date' => '2026-12-20', 'total_amount' => $amount, 'status' => $status,
        ]);
        $order->items()->create([
            'ticket_id' => $ticket?->id, 'school_package_id' => $package?->id,
            'quantity' => $qty, 'unit_price' => intdiv($amount, $qty), 'subtotal' => $amount,
        ]);
        $order->payments()->create([
            'midtrans_order_id' => 'T-'.uniqid(), 'gross_amount' => $amount,
            'transaction_status' => 'settlement', 'paid_at' => $paidAt,
        ]);

        return $order;
    }

    public function test_pendapatan_bulan_ini_bulan_lalu_dan_tahun_ini(): void
    {
        $this->travelTo(Carbon::parse('2026-12-15 10:00:00'));

        $this->paid('2026-12-10 09:00:00', 100000);   // bulan ini
        $this->paid('2026-11-05 09:00:00', 200000);   // bulan lalu, termasuk periode yang sama (1-15)
        $this->paid('2026-11-20 09:00:00', 50000);    // bulan lalu, di luar periode yang sama
        $this->paid('2026-10-03 09:00:00', 30000);    // tahun ini saja
        $this->paid('2025-12-30 09:00:00', 99999);    // tahun lalu, tidak dihitung

        $r = app(DashboardStats::class)->insights()['revenue'];

        $this->assertSame(100000, $r['this_month']);
        $this->assertSame(250000, $r['last_month']);
        $this->assertSame(200000, $r['last_same_period']);
        $this->assertSame(380000, $r['year']);
        $this->assertSame(-50, $r['change_percent']);
    }

    public function test_tanpa_pembanding_persentase_kosong(): void
    {
        $this->travelTo(Carbon::parse('2026-12-01 08:00:00'));
        $this->paid('2026-12-01 07:00:00', 70000);

        $r = app(DashboardStats::class)->insights()['revenue'];

        $this->assertSame(70000, $r['this_month']);
        $this->assertNull($r['change_percent']);
    }

    public function test_pembayaran_belum_lunas_tidak_dihitung(): void
    {
        $this->travelTo(Carbon::parse('2026-12-15 10:00:00'));
        $order = $this->orderFor($this->customer(), 80000, 'pending');
        $order->payments()->create(['midtrans_order_id' => 'T-PENDING', 'gross_amount' => 80000, 'transaction_status' => 'pending']);

        $this->assertSame(0, app(DashboardStats::class)->insights()['revenue']['this_month']);
    }

    public function test_tiket_dan_paket_terlaris_bulan_ini(): void
    {
        $this->travelTo(Carbon::parse('2026-12-15 10:00:00'));
        $a = Ticket::create(['name' => 'Tiket Reguler', 'price' => 50000, 'is_active' => true]);
        $b = Ticket::create(['name' => 'Tiket Anak', 'price' => 35000, 'is_active' => true]);
        $package = SchoolPackage::create(['name' => 'Paket Edukasi', 'price_per_person' => 45000, 'min_participants' => 20, 'is_active' => true]);

        $this->paid('2026-12-02 09:00:00', 250000, $a, null, 5);
        $this->paid('2026-12-03 09:00:00', 70000, $b, null, 2);
        $this->paid('2026-12-04 09:00:00', 1350000, null, $package, 30);
        $this->paid('2026-12-05 09:00:00', 500000, $a, null, 10, 'pending');   // belum lunas
        $this->paid('2026-11-20 09:00:00', 900000, $b, null, 20);              // bulan lalu

        $top = app(DashboardStats::class)->insights()['top'];

        $this->assertSame(['Paket Edukasi', 'Tiket Reguler', 'Tiket Anak'], $top->pluck('name')->all());
        $this->assertSame([30, 5, 2], $top->pluck('qty')->map(fn ($q) => (int) $q)->all());
        $this->assertSame('Paket sekolah', $top->first()->kind);
        $this->assertSame('Tiket', $top->get(1)->kind);
    }

    public function test_dashboard_admin_menampilkan_statistik(): void
    {
        $this->travelTo(Carbon::parse('2026-12-15 10:00:00'));
        $ticket = Ticket::create(['name' => 'Tiket Uji', 'price' => 50000, 'is_active' => true]);
        $this->paid('2026-12-02 09:00:00', 150000, $ticket, null, 3);

        $this->actingAs($this->admin())->get('/admin/dashboard')->assertOk()
            ->assertSee('Statistik pendapatan')
            ->assertSee('Terlaris bulan ini')
            ->assertSee('Tiket Uji')
            ->assertSee('Rp 150.000');
    }

    public function test_dashboard_admin_tanpa_penjualan_menampilkan_pesan_kosong(): void
    {
        $this->actingAs($this->admin())->get('/admin/dashboard')->assertOk()
            ->assertSee('Belum ada penjualan lunas bulan ini');
    }
}
