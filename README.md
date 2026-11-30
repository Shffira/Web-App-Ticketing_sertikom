# TicketTheNiceParkRumpin

Web app ticketing **The Nice Park Rumpin** (Laravel): pembelian tiket umum, pengajuan paket kunjungan sekolah dengan persetujuan admin, pembayaran Midtrans Sandbox, dan e-ticket.

## Fitur

**Pelanggan**
- Daftar, masuk, keluar
- Katalog dan detail tiket serta paket wisata
- Pesan tiket umum (total dihitung server, kuota harian dijaga)
- Ajukan paket sekolah, lalu bayar setelah disetujui admin
- Bayar lewat Midtrans Snap (Sandbox)
- E-ticket (QR, bisa dicetak) setelah pembayaran terverifikasi
- Riwayat pesanan, pengajuan, dan e-ticket

**Admin**
- Dashboard ringkasan (yang perlu ditindaklanjuti, statistik)
- CRUD tiket umum dan paket wisata
- Tinjau pengajuan sekolah: setujui (pesanan otomatis dibuat) atau tolak (alasan wajib)
- Daftar dan detail pesanan, daftar pembayaran

## Kebutuhan
PHP 8.3+, Composer, MySQL (Laragon cocok). Node.js tidak diperlukan (Tailwind dimuat lewat CDN).

## Instalasi
```bash
composer install
copy .env.example .env        # Windows (Linux/Mac: cp .env.example .env)
php artisan key:generate
```
Buat database kosong bernama `TicketTheNiceParkRumpin` di MySQL, cek `DB_*` di `.env`, lalu:
```bash
php artisan migrate:fresh --seed
php artisan serve
```
Buka http://127.0.0.1:8000.

## Konfigurasi Midtrans Sandbox
1. Daftar di https://dashboard.sandbox.midtrans.com, pilih mode **Sandbox**.
2. Menu *Settings > Access Keys*, salin **Server Key** dan **Client Key**.
3. Isi di `.env` (jangan pernah commit file `.env`):
   ```
   MIDTRANS_SERVER_KEY=SB-Mid-server-xxxx
   MIDTRANS_CLIENT_KEY=SB-Mid-client-xxxx
   MIDTRANS_IS_PRODUCTION=false
   ```
4. `php artisan config:clear`

**Menguji pembayaran:** buat pesanan, klik *Bayar sekarang*, pilih metode, lalu selesaikan dengan simulator: https://simulator.sandbox.midtrans.com . Setelah itu klik *Periksa status pembayaran* (atau tutup popup, status diperiksa otomatis). Server menanyakan status ke Midtrans, lalu e-ticket terbit bila lunas.

**Notifikasi otomatis (opsional):** Midtrans tidak bisa menjangkau `localhost`. Gunakan tunnel (mis. ngrok), lalu isi *Settings > Payment > Notification URL* dengan `https://<alamat-tunnel>/midtrans/notification`. Tanpa ini, tombol *Periksa status pembayaran* tetap berfungsi.

## Akun uji
| Peran | Email | Kata sandi |
|---|---|---|
| Admin | admin@thenicepark.com | Admin12345 |
| Pelanggan | pelanggan@nicepark.test | password |

Pelanggan baru bisa mendaftar di `/daftar`. Akun admin hanya dibuat lewat seeder.

## Alur singkat
1. **Tiket umum:** Katalog, isi tanggal dan jumlah, *Pesan tiket*, *Bayar sekarang*, e-ticket terbit.
2. **Paket sekolah:** Pelanggan *Ajukan*, admin *Setujui* (atau *Tolak* dengan alasan), pelanggan *Bayar sekarang*, e-ticket terbit.

## Perintah berguna
```bash
php artisan test                         # seluruh tes otomatis
php artisan db:seed --class=DemoSeeder   # 40 pesanan demo untuk uji performa
php artisan app:benchmark-queries        # jumlah kueri sebelum vs sesudah eager loading
php artisan orders:expire-pending        # tandai pesanan belum dibayar > 24 jam sebagai kedaluwarsa
```
Untuk menjalankan penjadwal pesanan kedaluwarsa otomatis: `php artisan schedule:work`.

## Struktur penting
```
app/Http/Controllers/Admin      CRUD tiket, paket, tinjau pengajuan, pesanan, pembayaran
app/Http/Controllers/Customer   katalog, pesanan, pengajuan, e-ticket
app/Http/Controllers/MidtransController.php   notifikasi Midtrans
app/Services/OrderService.php   hitung total di server, kuota, pesanan dari pengajuan
app/Services/PaymentService.php Snap token, signature, verifikasi status, terbit e-ticket
app/Http/Middleware/RoleMiddleware.php        pembatasan peran
lang/id/validation.php          pesan validasi Indonesia
docs/                           dokumen pra-produksi dan laporan pengujian
```

## Keamanan (ringkas)
- Peran `customer` dipaksa di server saat daftar; `role` dari input diabaikan.
- Halaman admin dan pelanggan dibatasi middleware `role`; pesanan, pengajuan, dan e-ticket hanya bisa dibuka pemiliknya (403 jika bukan).
- Harga dan total tidak pernah diambil dari browser; dihitung dari database.
- Notifikasi Midtrans: signature diperiksa, lalu status dikonfirmasi langsung ke server Midtrans. E-ticket hanya terbit jika status lunas **dan** nominal cocok, dan hanya satu kali per pesanan.
- Kunci Midtrans hanya di `.env` (tidak ada di repository).

## Catatan dan batasan
- Gambar tiket/paket belum ada (kolom gambar tidak dipakai).
- QR e-ticket digambar di browser memakai pustaka dari cdnjs, jadi perlu internet saat membuka e-ticket.
- Tailwind lewat CDN cocok untuk pengembangan; untuk produksi pindahkan ke build Vite.
