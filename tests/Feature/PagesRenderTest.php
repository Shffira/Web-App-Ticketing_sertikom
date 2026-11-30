<?php

namespace Tests\Feature;

use App\Models\ETicket;
use App\Models\SchoolApplication;
use Database\Seeders\TicketSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Memastikan semua halaman utama bisa dirender tanpa error (view, route, relasi). */
class PagesRenderTest extends TestCase
{
    use RefreshDatabase, TestHelpers;

    public function test_semua_halaman_admin_terbuka(): void
    {
        $this->seed(TicketSeeder::class);
        $customer = $this->customer();
        $order = $this->orderFor($customer, 50000, 'paid');
        $order->payments()->create(['midtrans_order_id' => $order->order_code.'-1', 'gross_amount' => 50000, 'transaction_status' => 'settlement', 'paid_at' => now()]);
        ETicket::create(['order_id' => $order->id, 'ticket_code' => 'ET-TEST', 'issued_at' => now()]);
        $app = $this->makeApplication($customer);

        $admin = $this->admin();
        $ticket = $order->items()->first()->ticket;
        $package = $app->schoolPackage;

        foreach ([
            '/admin/dashboard', '/admin/tiket', '/admin/tiket/create', "/admin/tiket/{$ticket->id}/edit",
            '/admin/paket', '/admin/paket/create', "/admin/paket/{$package->id}/edit",
            '/admin/pengajuan', '/admin/pengajuan?status=pending', "/admin/pengajuan/{$app->id}",
            '/admin/pesanan', '/admin/pesanan?status=paid&q=TNP', "/admin/pesanan/{$order->id}",
            '/admin/pembayaran',
        ] as $url) {
            $this->actingAs($admin)->get($url)->assertOk();
        }
    }

    public function test_semua_halaman_pelanggan_terbuka(): void
    {
        $this->seed(TicketSeeder::class);
        $customer = $this->customer();
        $paid = $this->orderFor($customer, 50000, 'paid');
        $eticket = ETicket::create(['order_id' => $paid->id, 'ticket_code' => 'ET-TEST', 'issued_at' => now()]);
        $pending = $this->orderFor($customer, 70000, 'pending');
        $app = $this->makeApplication($customer);
        $ticket = $paid->items()->first()->ticket;

        foreach ([
            '/pelanggan/dashboard', '/pelanggan/katalog', "/pelanggan/tiket/{$ticket->id}",
            "/pelanggan/paket/{$app->school_package_id}", '/pelanggan/pesanan', "/pelanggan/pesanan/{$paid->id}",
            "/pelanggan/pesanan/{$pending->id}", '/pelanggan/etiket', "/pelanggan/etiket/{$eticket->id}",
            '/pelanggan/pengajuan', '/pelanggan/pengajuan/buat', "/pelanggan/pengajuan/buat?paket={$app->school_package_id}",
            "/pelanggan/pengajuan/{$app->id}",
        ] as $url) {
            $this->actingAs($customer)->get($url)->assertOk();
        }
    }

    private function makeApplication($customer): SchoolApplication
    {
        return SchoolApplication::create([
            'user_id' => $customer->id, 'school_package_id' => $this->package()->id, 'school_name' => 'SDN Contoh',
            'pic_name' => 'Bu Guru', 'phone' => '081234567890', 'visit_date' => $this->visitDate(10),
            'participant_count' => 30, 'status' => 'pending',
        ]);
    }
}
