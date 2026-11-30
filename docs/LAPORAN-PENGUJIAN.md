# Laporan Pengujian

> Bagian bertanda **[ISI]** harus diisi setelah Anda menjalankan pengujian di komputer sendiri
> (bukti transaksi Sandbox dan angka kueri tidak bisa dibuat otomatis oleh dokumen ini).

## 1. Pengujian otomatis
Jalankan: `php artisan test` (database SQLite memori, tidak menyentuh database MySQL Anda).

Hasil: **[ISI]** jumlah tes lulus / total, tanggal, tangkapan layar terminal.

| Area | Berkas tes | Yang diuji |
|---|---|---|
| Autentikasi dan peran | `AuthTest` | login per peran, login gagal, middleware peran (403), daftar, `role` palsu diabaikan, validasi daftar |
| Pemesanan dan biaya | `OrderFlowTest` | total dihitung server (harga palsu diabaikan), pesanan kosong, tanggal lampau, tiket nonaktif, kuota harian, kepemilikan pesanan, pesanan lunas tak bisa dibayar, kedaluwarsa |
| Pengajuan sekolah | `SchoolApplicationTest` | ajukan, minimal peserta, nomor telepon dan tanggal, setujui membuat pesanan dengan total benar, tidak bisa diproses dua kali, tolak wajib alasan, hak akses |
| Pembayaran | `PaymentTest` | settlement menerbitkan satu e-ticket (notifikasi ganda aman), pending/gagal tidak, nominal tak cocok, fraud challenge, signature, notifikasi memverifikasi ke server (dengan tiruan), e-ticket hanya milik pemilik |
| CRUD admin | `AdminCrudTest` | tiket dan paket: tambah, ubah, hapus, validasi, nonaktifkan bila sudah dipesan, pelanggan dilarang |
| Seluruh halaman | `PagesRenderTest` | semua halaman admin dan pelanggan terbuka tanpa error |
| Optimasi kueri | `QueryCountTest` | jumlah kueri daftar pesanan tidak naik per baris |

## 2. Pengujian manual alur pembayaran (Midtrans Sandbox)
Siapkan kunci Sandbox (lihat README). Untuk tiap skenario, lampirkan tangkapan layar halaman Midtrans/simulator dan halaman pesanan.

| No | Skenario | Langkah | Hasil diharapkan | Hasil 
**[ Tests:    63 passed (220 assertions)
  Duration: 6.85s, dijalankan 30 November 2026.]** | Bukti **[![alt text](image.png) ![alt text](image-1.png)]** |
|---|---|---|---|---|---|
| M1 | Tiket umum, bayar sukses | Pesan, bayar (mis. BCA VA), selesaikan di simulator, klik *Periksa status* | Status Lunas, e-ticket terbit | | |
| M2 | Tutup popup tanpa bayar | Klik bayar, tutup popup | Pesanan tetap Menunggu pembayaran, tidak ada e-ticket | | |
| M3 | Bayar ulang | Setelah M2, klik bayar lagi | Popup sama terbuka (token dipakai ulang) | | |
| M4 | Pembayaran kedaluwarsa | Biarkan VA kedaluwarsa, periksa status, bayar lagi | Percobaan baru dengan ID Midtrans baru | | |
| M5 | Paket sekolah | Ajukan, admin setujui, bayar | Total = peserta x harga paket, e-ticket terbit | | |
| M6 | Pengajuan ditolak | Admin tolak dengan alasan | Pelanggan melihat alasan, tidak ada tombol bayar | | |
| M7 | Hak akses | Login pelanggan B, buka URL pesanan pelanggan A | Halaman 403 | | |
| M8 | Notifikasi otomatis (opsional) | Pakai tunnel + Notification URL | Status berubah tanpa klik periksa | | |

## 3. Perbandingan jumlah kueri (N+1)
1. `php artisan migrate:fresh --seed` lalu `php artisan db:seed --class=DemoSeeder` (40 pesanan demo).
2. Jalankan `php artisan app:benchmark-queries --limit=40`.
3. Salin tabel keluarannya:

| Skenario | Jumlah kueri |
|---|---|
| Sebelum optimasi (lazy loading) | **[161]** |
| Sesudah optimasi (eager loading) | **[5]** |
![alt text](image-2.png)
Penjelasan: tanpa `with()`, setiap baris pesanan memicu kueri tambahan untuk pelanggan, item, nama tiket/paket, dan e-ticket (pola N+1). Dengan `with(['user', 'items.ticket', 'items.schoolPackage', 'eTicket'])` jumlah kueri tetap (sekitar 5) berapa pun jumlah pesanan.

Lokasi eager loading di kode: `Admin\OrderController@index/show`, `Admin\DashboardController`, `Customer\OrderController@index/show`, `Customer\ETicketController`, `Customer\DashboardController`, `Customer\SchoolApplicationController@index`. Di luar produksi, lazy loading yang masih tersisa dicatat ke `storage/logs/laravel.log` ("Lazy loading terdeteksi").

