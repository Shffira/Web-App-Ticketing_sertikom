<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\SchoolApplication;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SchoolApplicationTest extends TestCase
{
    use RefreshDatabase, TestHelpers;

    private function payload(int $packageId, array $override = []): array
    {
        return array_merge([
            'school_package_id' => $packageId, 'school_name' => 'SDN Rumpin 02', 'pic_name' => 'Bu Rina',
            'phone' => '081234567890', 'visit_date' => $this->visitDate(10), 'participant_count' => 30,
        ], $override);
    }

    private function application(int $count = 30): SchoolApplication
    {
        $package = $this->package(45000, 20);

        return SchoolApplication::create([
            'user_id' => $this->customer()->id, 'school_package_id' => $package->id, 'school_name' => 'SDN Rumpin 02',
            'pic_name' => 'Bu Rina', 'phone' => '081234567890', 'visit_date' => $this->visitDate(10),
            'participant_count' => $count, 'status' => 'pending',
        ]);
    }

    public function test_pelanggan_bisa_mengajukan_paket(): void
    {
        $user = $this->customer();
        $package = $this->package();

        $this->actingAs($user)->post('/pelanggan/pengajuan', $this->payload($package->id))->assertRedirect();

        $this->assertDatabaseHas('school_applications', ['user_id' => $user->id, 'status' => 'pending', 'participant_count' => 30]);
    }

    public function test_peserta_kurang_dari_minimal_ditolak(): void
    {
        $package = $this->package(45000, 20);

        $this->actingAs($this->customer())->post('/pelanggan/pengajuan', $this->payload($package->id, ['participant_count' => 10]))
            ->assertSessionHasErrors('participant_count');
    }

    public function test_nomor_telepon_dan_tanggal_divalidasi(): void
    {
        $package = $this->package();

        $this->actingAs($this->customer())->post('/pelanggan/pengajuan', $this->payload($package->id, ['phone' => '12345']))
            ->assertSessionHasErrors('phone');
        $this->actingAs($this->customer())->post('/pelanggan/pengajuan', $this->payload($package->id, ['visit_date' => now()->toDateString()]))
            ->assertSessionHasErrors('visit_date');
    }

    public function test_admin_menyetujui_dan_pesanan_dibuat_dengan_total_benar(): void
    {
        $app = $this->application(30);

        $this->actingAs($this->admin())->post("/admin/pengajuan/{$app->id}/setujui")->assertRedirect();

        $app->refresh();
        $this->assertSame('approved', $app->status);
        $this->assertNotNull($app->reviewed_at);

        $order = Order::where('school_application_id', $app->id)->firstOrFail();
        $this->assertSame(30 * 45000, $order->total_amount);
        $this->assertSame('pending', $order->status);
        $this->assertSame('school', $order->type);
        $this->assertSame($app->user_id, $order->user_id);
    }

    public function test_pengajuan_tidak_bisa_diproses_dua_kali(): void
    {
        $app = $this->application();
        $admin = $this->admin();

        $this->actingAs($admin)->post("/admin/pengajuan/{$app->id}/setujui");
        $this->actingAs($admin)->post("/admin/pengajuan/{$app->id}/setujui")->assertSessionHasErrors('general');

        $this->assertSame(1, Order::count());
    }

    public function test_penolakan_wajib_disertai_alasan(): void
    {
        $app = $this->application();
        $admin = $this->admin();

        $this->actingAs($admin)->post("/admin/pengajuan/{$app->id}/tolak", ['admin_note' => ''])
            ->assertSessionHasErrors('admin_note');
        $this->assertSame('pending', $app->fresh()->status);

        $this->actingAs($admin)->post("/admin/pengajuan/{$app->id}/tolak", ['admin_note' => 'Tanggal penuh.']);
        $this->assertSame('rejected', $app->fresh()->status);
        $this->assertSame(0, Order::count());
    }

    public function test_pelanggan_tidak_bisa_memproses_atau_melihat_pengajuan_orang_lain(): void
    {
        $app = $this->application();
        $other = $this->customer();

        $this->actingAs($other)->post("/admin/pengajuan/{$app->id}/setujui")->assertForbidden();
        $this->actingAs($other)->get("/pelanggan/pengajuan/{$app->id}")->assertForbidden();
        $this->actingAs($app->user)->get("/pelanggan/pengajuan/{$app->id}")->assertOk();
    }
}
