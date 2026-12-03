<?php

namespace Tests\Feature;

use App\Models\ETicket;
use App\Models\Order;
use App\Models\SchoolApplication;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Bukti N+1: semua halaman utama dibuka dengan banyak data, dan setiap lazy loading
 * dianggap kesalahan. Jika ada halaman yang memicu kueri tambahan per baris, tes ini gagal
 * dan menyebut model serta relasinya.
 */
class NoLazyLoadingTest extends TestCase
{
    use RefreshDatabase, TestHelpers;

    protected function setUp(): void
    {
        parent::setUp();

        Model::preventLazyLoading(true);
        Model::handleLazyLoadingViolationUsing(function (Model $model, string $relation): void {
            throw new \RuntimeException('Lazy loading terdeteksi: '.get_class($model).'::'.$relation);
        });
    }

    protected function tearDown(): void
    {
        Model::preventLazyLoading(false);
        parent::tearDown();
    }

    private function seedData(): array
    {
        $customer = $this->customer();
        $orders = [];

        for ($i = 1; $i <= 4; $i++) {
            $order = $this->orderFor($customer, 50000 * $i, $i % 2 ? 'paid' : 'pending');
            $order->payments()->create([
                'midtrans_order_id' => $order->order_code.'-1', 'gross_amount' => $order->total_amount,
                'transaction_status' => $i % 2 ? 'settlement' : 'pending', 'paid_at' => $i % 2 ? now() : null,
            ]);
            if ($i % 2) {
                ETicket::create(['order_id' => $order->id, 'ticket_code' => 'ET-NP'.$i, 'issued_at' => now()]);
            }
            $orders[] = $order;
        }

        $applications = [];
        for ($i = 1; $i <= 3; $i++) {
            $applications[] = SchoolApplication::create([
                'user_id' => $customer->id, 'school_package_id' => $this->package()->id, 'school_name' => 'SDN Uji '.$i,
                'pic_name' => 'Bu Guru', 'phone' => '081234567890', 'visit_date' => $this->visitDate(10),
                'participant_count' => 30, 'status' => 'pending',
            ]);
        }

        return [$customer, $orders, $applications];
    }

    public function test_halaman_admin_tidak_memicu_lazy_loading(): void
    {
        [, $orders, $applications] = $this->seedData();
        $admin = $this->admin();
        $paid = Order::where('status', 'paid')->first();

        foreach ([
            '/admin/dashboard', '/admin/tiket', '/admin/paket',
            '/admin/pengajuan', "/admin/pengajuan/{$applications[0]->id}",
            '/admin/pesanan', "/admin/pesanan/{$paid->id}", '/admin/pembayaran',
        ] as $url) {
            $this->actingAs($admin)->get($url)->assertOk();
        }
    }

    public function test_halaman_pelanggan_tidak_memicu_lazy_loading(): void
    {
        [$customer, $orders, $applications] = $this->seedData();
        $paid = Order::where('status', 'paid')->first();
        $eticket = ETicket::first();

        foreach ([
            '/pelanggan/dashboard', '/pelanggan/katalog', '/pelanggan/pesanan', "/pelanggan/pesanan/{$paid->id}",
            '/pelanggan/etiket', "/pelanggan/etiket/{$eticket->id}",
            '/pelanggan/pengajuan', "/pelanggan/pengajuan/{$applications[0]->id}",
        ] as $url) {
            $this->actingAs($customer)->get($url)->assertOk();
        }
    }

    public function test_beranda_publik_tidak_memicu_lazy_loading(): void
    {
        $this->seedData();

        $this->get('/')->assertOk();
        $this->get('/?tanggal='.$this->visitDate(5).'&jumlah=2')->assertOk();
    }
}
