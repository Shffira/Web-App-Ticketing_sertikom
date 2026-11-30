# Catatan Pembaruan (dari versi lama ke versi ini)

Zip ini berisi proyek lengkap. Jika Anda mengekstraknya **menimpa** folder lama, file lama yang sudah tidak dipakai tidak otomatis terhapus. **Hapus manual** file berikut:

- `database/migrations/2026_11_23_073829_change_role_column_in_users_table.php`
- `database/migrations/2026_11_23_074140_update_role_enum_in_users_table.php`
- `app/Http/Controllers/DashboardController.php` (diganti `Admin/` dan `Customer/DashboardController.php`)
- `resources/views/pelanggan/` (folder kosong)
- `resources/views/welcome.blade.php`
- `tests/Feature/ExampleTest.php` dan `tests/Unit/ExampleTest.php` (menunggu halaman `/` berstatus 200, padahal `/` mengarah ke login)
- `bootstrap/cache/packages.php` dan `bootstrap/cache/services.php` (dibuat ulang oleh Composer)

Lalu:
```bash
composer install
php artisan config:clear
php artisan route:clear
php artisan migrate:fresh --seed   # skema diperbarui, data lama dihapus
```
Tambahkan `MIDTRANS_SERVER_KEY`, `MIDTRANS_CLIENT_KEY`, `MIDTRANS_IS_PRODUCTION=false` ke `.env` Anda (contoh ada di `.env.example`), dan set `APP_LOCALE=id`, `APP_TIMEZONE=Asia/Jakarta`.

## Yang diperbaiki
- Migration disamakan dengan model: `orders.order_code/type/school_application_id`, `school_packages.price_per_person`, `payments.transaction_status/...`, `tickets.daily_quota`. Dua migration role khusus MySQL diganti satu migration yang portabel.
- Bug dashboard (`$o->code`, `sum('quantity')`, kolom yang tidak ada).
- `MidtransController` lama memakai kolom yang tidak ada dan tidak terhubung ke pesanan; diganti alur pembayaran lengkap.
- Zona waktu `UTC` diganti `Asia/Jakarta`.

## Yang ditambahkan
CRUD tiket dan paket, katalog dan detail, pemesanan tiket (total server, kuota), pengajuan sekolah (setujui/tolak), pembayaran Midtrans Snap + verifikasi server + notifikasi, e-ticket (QR, cetak), riwayat, kepemilikan data, validasi berbahasa Indonesia, eager loading, tes otomatis, perintah benchmark kueri, README, dan dokumen pra-produksi/pengujian di `docs/`.
