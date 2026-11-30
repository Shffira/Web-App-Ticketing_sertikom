<?php

namespace Database\Seeders;

use App\Models\SchoolPackage;
use App\Models\Ticket;
use Illuminate\Database\Seeder;

class TicketSeeder extends Seeder
{
    /** Data contoh. Sesuaikan nama dan harga dengan data klien. */
    public function run(): void
    {
        $tickets = [
            ['name' => 'Tiket Reguler', 'description' => 'Masuk area taman, playground, dan mini zoo untuk 1 orang.', 'price' => 50000, 'daily_quota' => 500],
            ['name' => 'Tiket Anak', 'description' => 'Untuk anak usia 3 sampai 12 tahun. Termasuk akses playground dan mini zoo.', 'price' => 35000, 'daily_quota' => 300],
            ['name' => 'Tiket Weekend Family', 'description' => 'Paket keluarga akhir pekan, berlaku untuk 1 orang dewasa.', 'price' => 65000, 'daily_quota' => null],
        ];

        foreach ($tickets as $data) {
            Ticket::updateOrCreate(['name' => $data['name']], $data + ['is_active' => true]);
        }

        $packages = [
            [
                'name' => 'Paket Edukasi Mini Zoo',
                'description' => 'Kunjungan edukatif untuk rombongan sekolah: mengenal satwa, pemandu, dan sesi tanya jawab.',
                'price_per_person' => 45000,
                'min_participants' => 20,
                'facilities' => "Tiket masuk\nPemandu edukasi\nPemberian pakan satwa\nAir mineral",
            ],
            [
                'name' => 'Paket Outbound dan Playground',
                'description' => 'Permainan outbound dan playground dengan pendamping untuk siswa.',
                'price_per_person' => 60000,
                'min_participants' => 30,
                'facilities' => "Tiket masuk\nInstruktur outbound\nMakan siang\nAir mineral",
            ],
        ];

        foreach ($packages as $data) {
            SchoolPackage::updateOrCreate(['name' => $data['name']], $data + ['is_active' => true]);
        }
    }
}
