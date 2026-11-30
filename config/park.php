<?php

/*
| Isi halaman depan yang bisa Anda ubah tanpa menyentuh kode.
| Nilai diambil dari .env (PARK_*). Yang dikosongkan otomatis tidak ditampilkan.
| Gunakan tanda kutip di .env jika nilainya mengandung spasi.
*/

return [
    'name' => 'The Nice Park Rumpin',

    'description' => env('PARK_DESCRIPTION', 'Tiket resmi taman bermain dan mini zoo di Rumpin, Kabupaten Bogor.'),
    'address' => env('PARK_ADDRESS', 'Kampung Cisiriung, Desa Rabak, Kecamatan Rumpin, Kabupaten Bogor, Jawa Barat'),

    // Bar pengumuman di paling atas (jam buka hari ini, promo, dan lain-lain)
    'announcement' => env('PARK_ANNOUNCEMENT'),

    // Info kunjungan: isi dengan data resmi dari pengelola
    'opening_hours' => env('PARK_OPENING_HOURS'),
    'age_rules' => env('PARK_AGE_RULES'),
    'cancellation' => env('PARK_CANCELLATION'),
    'facilities' => env('PARK_FACILITIES'),

    // Kontak
    'whatsapp' => env('PARK_WHATSAPP'),   // format 628123456789
    'email' => env('PARK_EMAIL'),
    'instagram' => env('PARK_INSTAGRAM'), // tanpa @

    // Peta: di Google Maps pilih Bagikan > Sematkan peta, salin isi src="..." saja
    'maps_embed' => env('PARK_MAPS_EMBED'),
    'maps_url' => env('PARK_MAPS_URL'),   // tautan petunjuk arah
    'travel_info' => env('PARK_TRAVEL_INFO'),

    // Daftar "Yang seru". Tambahkan wahana lain hanya setelah dikonfirmasi pengelola.
    // Foto (opsional): simpan di public/images/ lalu isi 'photo' => 'images/nama-file.jpg'.
    // Tanpa foto, kartu menampilkan ikon.
    'attractions' => [
    ['title' => 'Playground luas', 'text' => 'Area bermain ramah anak untuk berlari, memanjat, dan bermain bersama.', 'icon' => 'playground', 'tone' => 'gold', 'photo' => 'images/playground.jpg'],
    ['title' => 'Mini zoo', 'text' => 'Bertemu satwa yang lucu dan mengenal mereka dari dekat.', 'icon' => 'zoo', 'tone' => 'green', 'photo' => 'images/mini-zoo.jpg'],
    ], 

    // Metode pembayaran yang ditampilkan. Sesuaikan dengan yang AKTIF di akun Midtrans.
    'payment_methods' => [
        'Transfer virtual account' => ['BCA', 'BNI', 'BRI', 'Mandiri', 'Permata', 'CIMB Niaga'],
        'QRIS dan dompet digital' => ['QRIS', 'GoPay', 'ShopeePay'],
        'Kartu kredit dan debit' => ['Visa', 'Mastercard', 'JCB'],
        'Gerai dan bayar nanti' => ['Indomaret', 'Alfamart', 'Akulaku', 'Kredivo'],
    ],

    'faqs' => [
        ['Apakah e-ticket bisa dicetak?', 'Bisa. Anda juga cukup menunjukkan QR dari ponsel di gerbang.'],
        ['Kapan e-ticket saya terbit?', 'Setelah pembayaran diverifikasi oleh sistem. Jika belum terbit, klik Periksa status pembayaran di halaman pesanan.'],
        ['Bagaimana cara mengajukan kunjungan sekolah?', 'Masuk ke akun, pilih paket, lalu isi data rombongan. Setelah disetujui admin, Anda bisa membayar.'],
        ['Metode pembayaran apa saja yang tersedia?', 'Metode yang tampil di halaman pembayaran mengikuti yang diaktifkan pada akun Midtrans taman.'],
    ],
];
