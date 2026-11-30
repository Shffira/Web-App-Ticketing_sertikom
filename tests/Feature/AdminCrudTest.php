<?php

namespace Tests\Feature;

use App\Models\SchoolPackage;
use App\Models\Ticket;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminCrudTest extends TestCase
{
    use RefreshDatabase, TestHelpers;

    public function test_admin_membuat_mengubah_dan_menghapus_tiket(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post('/admin/tiket', ['name' => 'Tiket VIP', 'price' => 100000, 'daily_quota' => 50, 'is_active' => 1])
            ->assertRedirect(route('admin.tickets.index'));
        $ticket = Ticket::where('name', 'Tiket VIP')->firstOrFail();
        $this->assertTrue($ticket->is_active);

        $this->actingAs($admin)->put("/admin/tiket/{$ticket->id}", ['name' => 'Tiket VIP', 'price' => 120000]);
        $this->assertSame(120000, $ticket->fresh()->price);
        $this->assertFalse($ticket->fresh()->is_active); // checkbox tidak dikirim = nonaktif

        $this->actingAs($admin)->delete("/admin/tiket/{$ticket->id}");
        $this->assertDatabaseMissing('tickets', ['id' => $ticket->id]);
    }

    public function test_validasi_tiket(): void
    {
        $admin = $this->admin();
        $this->ticket();

        $this->actingAs($admin)->post('/admin/tiket', ['name' => '', 'price' => -5])
            ->assertSessionHasErrors(['name', 'price']);

        Ticket::create(['name' => 'Kembar', 'price' => 1000]);
        $this->actingAs($admin)->post('/admin/tiket', ['name' => 'Kembar', 'price' => 1000])
            ->assertSessionHasErrors('name');
    }

    public function test_tiket_yang_sudah_dipesan_dinonaktifkan_bukan_dihapus(): void
    {
        $order = $this->orderFor($this->customer());
        $ticket = $order->items()->first()->ticket;

        $this->actingAs($this->admin())->delete("/admin/tiket/{$ticket->id}");

        $this->assertDatabaseHas('tickets', ['id' => $ticket->id, 'is_active' => false]);
    }

    public function test_admin_mengelola_paket_wisata(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post('/admin/paket', [
            'name' => 'Paket Baru', 'price_per_person' => 40000, 'min_participants' => 25, 'is_active' => 1,
        ])->assertRedirect(route('admin.packages.index'));

        $this->assertDatabaseHas('school_packages', ['name' => 'Paket Baru', 'min_participants' => 25]);

        $this->actingAs($admin)->post('/admin/paket', ['name' => '', 'price_per_person' => 'abc', 'min_participants' => 0])
            ->assertSessionHasErrors(['name', 'price_per_person', 'min_participants']);
    }

    public function test_pelanggan_tidak_bisa_mengakses_crud_admin(): void
    {
        $customer = $this->customer();
        $ticket = $this->ticket();

        $this->actingAs($customer)->post('/admin/tiket', ['name' => 'X', 'price' => 1])->assertForbidden();
        $this->actingAs($customer)->delete("/admin/tiket/{$ticket->id}")->assertForbidden();
        $this->actingAs($customer)->post('/admin/paket', ['name' => 'X'])->assertForbidden();
        $this->assertSame(0, SchoolPackage::count());
    }
}
