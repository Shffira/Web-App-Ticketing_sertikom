<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\SchoolPackage;
use App\Models\Ticket;
use App\Models\User;
use App\Services\TicketAvailability;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomeTest extends TestCase
{
    use RefreshDatabase, TestHelpers;

    /** Membuat pesanan pada tanggal tertentu yang memakai kuota tiket. */
    private function bookedOrder(User $user, Ticket $ticket, string $date, int $qty, string $status = 'pending'): Order
    {
        $order = Order::create([
            'user_id' => $user->id, 'order_code' => 'TNP-'.strtoupper(uniqid()), 'type' => 'ticket',
            'visit_date' => $date, 'total_amount' => $ticket->price * $qty, 'status' => $status,
        ]);
        $order->items()->create([
            'ticket_id' => $ticket->id, 'quantity' => $qty, 'unit_price' => $ticket->price, 'subtotal' => $ticket->price * $qty,
        ]);

        return $order;
    }

    public function test_beranda_terbuka_untuk_tamu_dan_menampilkan_tiket(): void
    {
        $ticket = $this->ticket(50000);

        $this->get('/')->assertOk()
            ->assertSee($ticket->name)
            ->assertSee('Masuk untuk memesan')
            ->assertSee('Metode pembayaran');
    }

    public function test_tiket_nonaktif_tidak_tampil(): void
    {
        $hidden = $this->ticket(10000, null, false);

        $this->get('/')->assertOk()->assertDontSee($hidden->name);
    }

    public function test_pencarian_tanggal_menampilkan_sisa_kuota(): void
    {
        $ticket = $this->ticket(50000, 10);
        $date = $this->visitDate(5);
        $this->bookedOrder($this->customer(), $ticket, $date, 4);

        $this->get('/?tanggal='.$date)->assertOk()->assertSee('Sisa 6 tiket');
    }

    public function test_kuota_habis_dan_tidak_cukup(): void
    {
        $ticket = $this->ticket(50000, 5);
        $date = $this->visitDate(5);
        $this->bookedOrder($this->customer(), $ticket, $date, 5);

        $this->get('/?tanggal='.$date)->assertSee('Kuota habis');

        $other = $this->ticket(30000, 6);
        $this->bookedOrder($this->customer(), $other, $date, 4);
        $this->get("/?tanggal={$date}&jumlah=5&jenis={$other->id}")->assertSee('tidak cukup');
    }

    public function test_pesanan_kedaluwarsa_atau_dibatalkan_tidak_memakai_kuota(): void
    {
        $ticket = $this->ticket(50000, 10);
        $date = $this->visitDate(5);
        $customer = $this->customer();
        $this->bookedOrder($customer, $ticket, $date, 3, 'expired');
        $this->bookedOrder($customer, $ticket, $date, 3, 'cancelled');

        $left = app(TicketAvailability::class)->forDate(collect([$ticket]), $date);

        $this->assertSame(10, $left[$ticket->id]);
    }

    public function test_tiket_tanpa_batas_kuota_tersedia(): void
    {
        $ticket = $this->ticket(50000, null);

        $left = app(TicketAvailability::class)->forDate(collect([$ticket]), $this->visitDate());

        $this->assertNull($left[$ticket->id]);
        $this->get('/')->assertSee('Tersedia');
    }

    public function test_filter_jenis_hanya_menampilkan_tiket_dipilih(): void
    {
        $a = $this->ticket(50000);
        $b = $this->ticket(35000);

        // Nama tiket lain tetap ada di dropdown "Jenis tiket", jadi yang diperiksa adalah harga di hasil.
        $this->get('/?jenis='.$a->id)->assertOk()
            ->assertSee('Rp 50.000')
            ->assertDontSee('Rp 35.000');
    }

    public function test_tanggal_tidak_valid_tidak_membuat_halaman_error(): void
    {
        $this->ticket();

        $this->get('/?tanggal='.now()->subDays(3)->toDateString())->assertOk()
            ->assertSee('tidak boleh sebelum hari ini');
        $this->get('/?tanggal=bukan-tanggal&jumlah=999')->assertOk();
    }

    public function test_tombol_pesan_sesuai_peran(): void
    {
        $this->ticket(50000);

        $this->actingAs($this->customer())->get('/')
            ->assertSee(route('customer.orders.store'), false)
            ->assertDontSee('Masuk untuk memesan');

        $this->actingAs($this->admin())->get('/')
            ->assertSee('Akun admin tidak memesan')
            ->assertSee('Buka dashboard');
    }

    public function test_pesan_dari_beranda_membuat_pesanan(): void
    {
        $user = $this->customer();
        $ticket = $this->ticket(50000, 10);
        $date = $this->visitDate(4);

        $this->actingAs($user)->post(route('customer.orders.store'), [
            'visit_date' => $date, 'quantities' => [$ticket->id => 2],
        ])->assertRedirect();

        $this->assertSame(100000, Order::firstOrFail()->total_amount);
    }

    public function test_konfigurasi_kosong_menyembunyikan_bagian_opsional(): void
    {
        config(['park.announcement' => null, 'park.opening_hours' => null, 'park.age_rules' => null,
            'park.cancellation' => null, 'park.facilities' => null, 'park.whatsapp' => null, 'park.email' => null]);

        $this->get('/')->assertOk()
            ->assertDontSee('Jam operasional')
            ->assertDontSee('Chat WhatsApp');
    }

    public function test_konfigurasi_terisi_ditampilkan(): void
    {
        config(['park.announcement' => 'Buka setiap hari', 'park.opening_hours' => '09.00 sampai 17.00', 'park.whatsapp' => '6281234567890']);

        $this->get('/')->assertOk()
            ->assertSee('Buka setiap hari')
            ->assertSee('09.00 sampai 17.00')
            ->assertSee('https://wa.me/6281234567890', false);
    }

    public function test_embed_peta_hanya_dari_google_maps(): void
    {
        config(['park.maps_embed' => 'https://evil.example/maps']);
        $this->get('/')->assertDontSee('evil.example', false);

        config(['park.maps_embed' => 'https://www.google.com/maps/embed?pb=abc']);
        $this->get('/')->assertSee('https://www.google.com/maps/embed?pb=abc', false);
    }

    public function test_ketentuan_kunjungan_selalu_tampil(): void
    {
        config(['park.opening_hours' => null, 'park.age_rules' => null, 'park.cancellation' => null, 'park.facilities' => null]);

        $this->get('/')->assertOk()
            ->assertSee('Ketentuan kunjungan')
            ->assertSee('E-ticket terbit setelah pembayaran terverifikasi');
    }

    public function test_ketentuan_dari_konfigurasi_ditampilkan(): void
    {
        config(['park.age_rules' => 'Anak di bawah 3 tahun gratis', 'park.cancellation' => 'Tiket tidak dapat dikembalikan']);

        $this->get('/')->assertSee('Ketentuan usia')->assertSee('Anak di bawah 3 tahun gratis')
            ->assertSee('Tiket tidak dapat dikembalikan');
    }

    public function test_paket_sekolah_tampil_dengan_harga_dan_minimal_peserta(): void
    {
        $package = $this->package(45000, 20);
        SchoolPackage::create(['name' => 'Paket Rahasia', 'price_per_person' => 1000, 'min_participants' => 5, 'is_active' => false]);

        $this->get('/')->assertOk()
            ->assertSee($package->name)
            ->assertSee('Rp 45.000')
            ->assertSee('Minimal 20 peserta')
            ->assertSee('Masuk untuk mengajukan')
            ->assertDontSee('Paket Rahasia');
    }

    public function test_tombol_ajukan_paket_mengarah_ke_form_pengajuan_untuk_pelanggan(): void
    {
        $package = $this->package();

        $this->actingAs($this->customer())->get('/')
            ->assertSee('Ajukan paket ini')
            ->assertSee('paket='.$package->id, false);
    }

    public function test_foto_wahana_dari_konfigurasi_dipakai(): void
    {
        config(['park.attractions' => [['title' => 'Wahana Uji', 'text' => 'Teks', 'icon' => 'zoo', 'tone' => 'green', 'photo' => 'images/uji.jpg']]]);

        $this->get('/')->assertSee('Wahana Uji')->assertSee('images/uji.jpg', false);
    }

    public function test_struktur_responsif_tersedia(): void
    {
        $this->get('/')->assertOk()
            ->assertSee('name="viewport"', false)
            ->assertSee('class="nav-m"', false)
            ->assertSee('cta-bar', false);
    }

    public function test_pita_atas_memakai_pengumuman_atau_teks_bawaan(): void
    {
        config(['park.announcement' => null]);
        $this->get('/')->assertSee('E-TICKET QR');

        config(['park.announcement' => 'Tutup sementara hari Senin']);
        $this->get('/')->assertSee('Tutup sementara hari Senin');
    }
}
