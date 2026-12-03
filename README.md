# TicketTheNiceParkRumpin

Web app ticketing **The Nice Park Rumpin** (Laravel): pembelian tiket umum, pengajuan paket kunjungan sekolah dengan persetujuan admin, pembayaran Midtrans Sandbox, dan e-ticket.

## Daftar isi
- [Fitur](#fitur)
- [Teknologi](#teknologi)
- [Kebutuhan](#kebutuhan)
- [Instalasi](#instalasi)
- [Konfigurasi Midtrans Sandbox](#konfigurasi-midtrans-sandbox)
- [Akun uji](#akun-uji)
- [Alur singkat](#alur-singkat)
- [ERD (Entity Relationship Diagram)](#erd-entity-relationship-diagram)
- [Perintah berguna](#perintah-berguna)
- [Struktur penting](#struktur-penting)
- [Keamanan (ringkas)](#keamanan-ringkas)
- [Dokumentasi tambahan](#dokumentasi-tambahan)
- [Catatan dan batasan](#catatan-dan-batasan)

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
- Dashboard ringkasan (yang perlu ditindaklanjuti, statistik pendapatan, tiket dan paket terlaris)
- CRUD tiket umum dan paket wisata
- Tinjau pengajuan sekolah: setujui (pesanan otomatis dibuat) atau tolak (alasan wajib)
- Daftar dan detail pesanan, daftar pembayaran

## Teknologi
| Bagian | Yang dipakai |
|---|---|
| Backend | PHP 8.3+, Laravel 13 |
| Database | MySQL (tes otomatis memakai SQLite memori) |
| Pembayaran | Midtrans Snap (`midtrans/midtrans-php`), mode Sandbox |
| Tampilan | Blade, Tailwind CSS via CDN |
| Pengujian | PHPUnit 12 |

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

Isi halaman depan (nama taman, jam buka, kontak, peta, pengumuman) bisa diubah lewat variabel `PARK_*` di `.env`, lihat `config/park.php`. Bagian yang dikosongkan tidak ditampilkan.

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

Pelanggan baru bisa mendaftar di `/daftar`. Akun admin hanya dibuat lewat seeder. Ganti kata sandi akun uji sebelum produksi.

## Alur singkat
1. **Tiket umum:** Katalog, isi tanggal dan jumlah, *Pesan tiket*, *Bayar sekarang*, e-ticket terbit.
2. **Paket sekolah:** Pelanggan *Ajukan*, admin *Setujui* (atau *Tolak* dengan alasan), pelanggan *Bayar sekarang*, e-ticket terbit.

## ERD (Entity Relationship Diagram)

![ERD TicketTheNiceParkRumpin](docs/erd.png)

Berkas gambar: [`docs/erd.png`](docs/erd.png) dan [`docs/erd.svg`](docs/erd.svg). Kolom `created_at` dan `updated_at` ada di semua tabel tetapi tidak digambar agar diagram mudah dibaca.

<details>
<summary>Versi Mermaid (dirender otomatis oleh GitHub/GitLab)</summary>

```mermaid
erDiagram
    USERS ||--o{ ORDERS : "membuat"
    USERS ||--o{ SCHOOL_APPLICATIONS : "mengajukan"
    USERS ||--o{ SCHOOL_APPLICATIONS : "meninjau (reviewed_by)"
    SCHOOL_PACKAGES ||--o{ SCHOOL_APPLICATIONS : "dipilih"
    SCHOOL_APPLICATIONS ||--o| ORDERS : "menghasilkan"
    ORDERS ||--|{ ORDER_ITEMS : "berisi"
    TICKETS ||--o{ ORDER_ITEMS : "dipesan"
    SCHOOL_PACKAGES ||--o{ ORDER_ITEMS : "dipesan"
    ORDERS ||--o{ PAYMENTS : "dibayar lewat"
    ORDERS ||--o| E_TICKETS : "menerbitkan"

    USERS {
        bigint id PK
        string name
        string email UK
        string password
        string role "admin | customer"
    }
    TICKETS {
        bigint id PK
        string name UK
        text description
        uint price
        uint daily_quota "null = tanpa batas"
        bool is_active
    }
    SCHOOL_PACKAGES {
        bigint id PK
        string name UK
        text description
        uint price_per_person
        uint min_participants
        text facilities
        bool is_active
    }
    SCHOOL_APPLICATIONS {
        bigint id PK
        bigint user_id FK
        bigint school_package_id FK
        string school_name
        string pic_name
        string phone
        date visit_date
        uint participant_count
        text notes
        string status "pending | approved | rejected"
        text admin_note
        bigint reviewed_by FK "null sebelum ditinjau"
        timestamp reviewed_at
    }
    ORDERS {
        bigint id PK
        bigint user_id FK
        bigint school_application_id FK "unik, boleh null"
        string order_code UK "TNP-... atau SKL-..."
        string type "ticket | school"
        date visit_date
        ubigint total_amount
        string status "pending | paid | cancelled | expired"
    }
    ORDER_ITEMS {
        bigint id PK
        bigint order_id FK
        bigint ticket_id FK "null untuk paket sekolah"
        bigint school_package_id FK "null untuk tiket umum"
        uint quantity
        uint unit_price "harga disalin saat pesan"
        ubigint subtotal
    }
    PAYMENTS {
        bigint id PK
        bigint order_id FK
        string midtrans_order_id UK "kode pesanan-urutan"
        text snap_token
        string transaction_id
        string payment_type
        ubigint gross_amount
        string transaction_status
        string fraud_status
        timestamp paid_at
    }
    E_TICKETS {
        bigint id PK
        bigint order_id FK "unik"
        string ticket_code UK "ET-XXXXXXXXXX"
        string qr_code_path "opsional"
        timestamp issued_at
    }
```

</details>

### Ringkasan tabel
| Tabel | Fungsi |
|---|---|
| `users` | Akun pengguna. `role` bernilai `admin` atau `customer`. |
| `tickets` | Tiket umum. `daily_quota` kosong berarti tanpa batas harian. |
| `school_packages` | Paket kunjungan sekolah dengan harga per orang dan minimal peserta. |
| `school_applications` | Pengajuan paket sekolah oleh pelanggan. Status `pending`, `approved`, atau `rejected`. `reviewed_by` menunjuk admin peninjau. |
| `orders` | Pesanan. `type` bernilai `ticket` atau `school`. Status `pending`, `paid`, `cancelled`, atau `expired`. |
| `order_items` | Rincian pesanan. Berisi `ticket_id` (tiket umum) **atau** `school_package_id` (paket sekolah). `unit_price` disalin saat pesan. |
| `payments` | Setiap percobaan bayar ke Midtrans. Satu pesanan bisa punya beberapa percobaan. |
| `e_tickets` | E-ticket hasil pembayaran lunas. Satu pesanan paling banyak satu e-ticket. |

### Relasi
| Relasi | Kardinalitas | Keterangan |
|---|---|---|
| `users` - `orders` | 1 : N | Pelanggan punya banyak pesanan. |
| `users` - `school_applications` | 1 : N | Pelanggan mengajukan banyak pengajuan (`user_id`). |
| `users` - `school_applications` | 1 : N | Admin meninjau banyak pengajuan (`reviewed_by`). |
| `school_packages` - `school_applications` | 1 : N | Satu paket bisa dipilih banyak pengajuan. |
| `school_applications` - `orders` | 1 : 0..1 | Pengajuan yang disetujui menghasilkan satu pesanan. |
| `orders` - `order_items` | 1 : N (minimal 1) | Pesanan berisi satu atau lebih item. |
| `tickets` - `order_items` | 1 : N | Tiket umum dipesan lewat item pesanan. |
| `school_packages` - `order_items` | 1 : N | Paket sekolah dipesan lewat item pesanan. |
| `orders` - `payments` | 1 : N | Setiap percobaan bayar memakai `midtrans_order_id` unik (`<kode pesanan>-<urutan>`). |
| `orders` - `e_tickets` | 1 : 0..1 | E-ticket terbit sekali, hanya jika lunas dan nominal cocok. |

### Keputusan desain
- **Harga disalin ke `order_items.unit_price`**, sehingga riwayat tidak berubah saat harga tiket diubah.
- **Tiket atau paket yang pernah dipesan tidak dihapus**, hanya dinonaktifkan (`is_active`), agar riwayat tetap utuh.
- **Kuota harian** dihitung dari pesanan `pending` dan `paid` pada tanggal kunjungan. Pesanan belum dibayar lebih dari 24 jam dilepas lewat `orders:expire-pending`.
- **E-ticket idempotent:** `e_tickets.order_id` unik, jadi notifikasi ganda dari Midtrans tidak menerbitkan e-ticket kedua.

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
app/Http/Controllers/Admin      CRUD tiket, paket, tinjau pengajuan, pesanan, pembayaran, dashboard
app/Http/Controllers/Customer   katalog, pesanan, pengajuan, e-ticket
app/Http/Controllers/MidtransController.php   notifikasi Midtrans
app/Http/Middleware/RoleMiddleware.php        pembatasan peran
app/Models/                     User, Ticket, SchoolPackage, SchoolApplication, Order, OrderItem, Payment, ETicket
app/Services/OrderService.php   hitung total di server, kuota, pesanan dari pengajuan
app/Services/PaymentService.php Snap token, signature, verifikasi status, terbit e-ticket
app/Services/TicketAvailability.php  sisa kuota harian
app/Services/DashboardStats.php      statistik dashboard admin
app/Console/Commands/           orders:expire-pending, app:benchmark-queries
config/park.php                 isi halaman depan (nama, kontak, FAQ, metode bayar)
lang/id/validation.php          pesan validasi Indonesia
resources/views/                admin, customer, auth, layouts, home
routes/web.php                  semua route (tamu, admin, pelanggan, notifikasi Midtrans)
tests/Feature/                  tes otomatis (auth, pesanan, pembayaran, pengajuan, CRUD, dashboard)
docs/                           ERD, dokumen pra-produksi, dan laporan pengujian
```

## Keamanan (ringkas)
- Peran `customer` dipaksa di server saat daftar; `role` dari input diabaikan.
- Halaman admin dan pelanggan dibatasi middleware `role`; pesanan, pengajuan, dan e-ticket hanya bisa dibuka pemiliknya (403 jika bukan).
- Harga dan total tidak pernah diambil dari browser; dihitung dari database.
- Notifikasi Midtrans: signature diperiksa, lalu status dikonfirmasi langsung ke server Midtrans. E-ticket hanya terbit jika status lunas **dan** nominal cocok, dan hanya satu kali per pesanan.
- Kunci Midtrans hanya di `.env` (tidak ada di repository).

## Dokumentasi tambahan
- [`docs/PRA-PRODUKSI.md`](docs/PRA-PRODUKSI.md): backlog kebutuhan, hak akses, user flow, ERD, daftar periksa sebelum produksi.
- [`docs/LAPORAN-PENGUJIAN.md`](docs/LAPORAN-PENGUJIAN.md): hasil tes otomatis, skenario uji manual Midtrans, perbandingan jumlah kueri (N+1).

## Catatan dan batasan
- Gambar tiket/paket belum ada (kolom gambar tidak dipakai).
- QR e-ticket digambar di browser memakai pustaka dari cdnjs, jadi perlu internet saat membuka e-ticket.
- Tailwind lewat CDN cocok untuk pengembangan; untuk produksi pindahkan ke build Vite.