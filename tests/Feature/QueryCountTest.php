<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/** Bukti eager loading: jumlah kueri tidak bertambah seiring banyaknya pesanan. */
class QueryCountTest extends TestCase
{
    use RefreshDatabase, TestHelpers;

    private function countQueriesFor(string $url, int $orders): int
    {
        $admin = $this->admin();
        $customer = $this->customer();
        for ($i = 0; $i < $orders; $i++) {
            $this->orderFor($customer);
        }

        DB::flushQueryLog();
        DB::enableQueryLog();
        $this->actingAs($admin)->get($url)->assertOk();
        $count = count(DB::getQueryLog());
        DB::disableQueryLog();

        return $count;
    }

    public function test_daftar_pesanan_admin_tidak_n_plus_satu(): void
    {
        $small = $this->countQueriesFor('/admin/pesanan', 3);

        // Tambah 10 pesanan lagi: jumlah kueri halaman harus tetap sama.
        $customer = $this->customer();
        for ($i = 0; $i < 10; $i++) {
            $this->orderFor($customer);
        }

        DB::flushQueryLog();
        DB::enableQueryLog();
        $this->actingAs($this->admin())->get('/admin/pesanan')->assertOk();
        $large = count(DB::getQueryLog());
        DB::disableQueryLog();

        // Selisih kecil dari pembuatan user admin baru di tes ini bisa terjadi, tapi bukan per baris.
        $this->assertLessThanOrEqual($small + 2, $large, "Kueri naik dari {$small} menjadi {$large}: kemungkinan N+1.");
    }
}
