# Dokumen Pra-Produksi: Ticketing The Nice Park Rumpin

## 1. Backlog kebutuhan (dari brief client)

| ID | Sebagai | Saya ingin | Agar | Prioritas | Status |
|---|---|---|---|---|---|
| B1 | Pengunjung | melihat tiket, paket, harga, dan ketentuan dengan jelas | tidak perlu menghubungi petugas | Tinggi | Selesai |
| B2 | Pelanggan | mendaftar dan masuk | pesanan tersimpan atas nama saya | Tinggi | Selesai |
| B3 | Pelanggan | memilih tanggal dan jumlah tiket lalu memesan | pesanan tercatat otomatis | Tinggi | Selesai |
| B4 | Pelanggan | membayar online | tidak perlu transfer manual | Tinggi | Selesai (Midtrans Sandbox) |
| B5 | Pelanggan sekolah | mengajukan paket kunjungan | rombongan tercatat rapi | Tinggi | Selesai |
| B6 | Pelanggan sekolah | membayar setelah pengajuan disetujui | tidak membayar pengajuan yang ditolak | Tinggi | Selesai |
| B7 | Pelanggan | mendapat e-ticket setelah pembayaran terverifikasi | bisa masuk taman | Tinggi | Selesai |
| B8 | Pelanggan | melihat riwayat dan status pesanan | tidak perlu menanyakan ke petugas | Sedang | Selesai |
| B9 | Admin | mengelola tiket dan paket (tambah, ubah, hapus) | informasi selalu terbaru | Tinggi | Selesai |
| B10 | Admin | menyetujui atau menolak pengajuan sekolah | mengendalikan jadwal kunjungan | Tinggi | Selesai |
| B11 | Admin | memantau pesanan dan status pembayaran | tidak ada pesanan terlewat | Tinggi | Selesai |
| B12 | Admin | melihat ringkasan yang perlu ditindaklanjuti | bekerja lebih cepat saat ramai | Sedang | Selesai |
| B13 | Pemilik | pesanan dan pembayaran terpusat | mengurangi kesalahan pencatatan | Tinggi | Selesai |

## 2. Fitur dan hak akses

| Fitur | Tamu | Pelanggan | Admin |
|---|:-:|:-:|:-:|
| Daftar dan masuk | ✔ | | |
| Katalog tiket dan paket | | ✔ | |
| Pesan tiket umum | | ✔ | |
| Ajukan paket sekolah | | ✔ | |
| Bayar pesanan sendiri | | ✔ | |
| Lihat pesanan, pengajuan, e-ticket **milik sendiri** | | ✔ | |
| Dashboard admin | | | ✔ |
| CRUD tiket dan paket wisata | | | ✔ |
| Setujui atau tolak pengajuan sekolah | | | ✔ |
| Lihat semua pesanan dan pembayaran | | | ✔ |

Penegakan: middleware `role:admin` / `role:customer` pada grup route, ditambah pemeriksaan kepemilikan data di controller (403 jika bukan pemilik).

## 3. User flow

### 3.1 Pemesanan tiket umum
```mermaid
flowchart TD
    A[Pelanggan masuk] --> B[Buka katalog]
    B --> C[Pilih tanggal dan jumlah tiket]
    C --> D{Validasi server<br/>tanggal, kuota, tiket aktif}
    D -- gagal --> C
    D -- lolos --> E[Server hitung total<br/>pesanan status pending]
    E --> F[Klik Bayar sekarang]
    F --> G[Server minta Snap token ke Midtrans]
    G --> H[Pelanggan bayar di popup Snap]
    H --> I[Server tanya status ke Midtrans<br/>lewat notifikasi atau tombol periksa]
    I --> J{Lunas dan nominal cocok?}
    J -- belum --> F
    J -- ya --> K[Pesanan paid, e-ticket terbit]
    K --> L[Pelanggan buka dan cetak e-ticket]
```

### 3.2 Paket kunjungan sekolah
```mermaid
flowchart TD
    A[Pelanggan isi pengajuan<br/>sekolah, PJ, tanggal, peserta] --> B{Validasi<br/>minimal peserta, nomor HP}
    B -- gagal --> A
    B -- lolos --> C[Pengajuan status pending]
    C --> D[Admin meninjau]
    D -- tolak + alasan --> E[Status rejected<br/>pelanggan melihat alasan]
    D -- setujui --> F[Status approved<br/>pesanan dibuat otomatis<br/>total = peserta x harga paket]
    F --> G[Pelanggan bayar via Midtrans]
    G --> H[Verifikasi server]
    H --> I[E-ticket terbit]
```

## 4. ERD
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
        string status "pending | approved | rejected"
        text admin_note
        bigint reviewed_by FK
        timestamp reviewed_at
    }
    ORDERS {
        bigint id PK
        bigint user_id FK
        bigint school_application_id FK "unik, boleh null"
        string order_code UK
        string type "ticket | school"
        date visit_date
        ubigint total_amount
        string status "pending | paid | cancelled | expired"
    }
    ORDER_ITEMS {
        bigint id PK
        bigint order_id FK
        bigint ticket_id FK
        bigint school_package_id FK
        uint quantity
        uint unit_price "harga disalin saat pesan"
        ubigint subtotal
    }
    PAYMENTS {
        bigint id PK
        bigint order_id FK
        string midtrans_order_id UK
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
        string ticket_code UK
        timestamp issued_at
    }
```

## 5. Keputusan desain penting
- **Harga disalin ke `order_items`** (`unit_price`): riwayat tidak berubah saat harga tiket diubah.
- **Tiket/paket yang pernah dipesan tidak dihapus**, hanya dinonaktifkan, agar riwayat tetap utuh.
- **Total dihitung server** dari database; input harga dari browser tidak pernah dipakai.
- **E-ticket idempotent**: satu pesanan paling banyak satu e-ticket (`order_id` unik), terbit hanya jika status lunas dan nominal pembayaran sama dengan total pesanan.
- **Kuota harian** dihitung dari pesanan `pending` + `paid` pada tanggal kunjungan. Pesanan belum dibayar > 24 jam dilepas (`orders:expire-pending`).
- **Setiap percobaan bayar** memakai ID Midtrans unik (`<kode pesanan>-<urutan>`), sehingga pembayaran kedaluwarsa bisa diulang.

## 6. Daftar periksa sebelum produksi
- [ ] Ganti `APP_ENV=production`, `APP_DEBUG=false`, set `APP_URL` yang benar
- [ ] Ganti kunci Midtrans ke Production dan `MIDTRANS_IS_PRODUCTION=true`
- [ ] Daftarkan Notification URL `https://domain-anda/midtrans/notification` di dashboard Midtrans
- [ ] Ganti kata sandi akun seeder (admin dan pelanggan uji) atau hapus akun uji
- [ ] Build aset dengan Vite (hapus Tailwind CDN) dan `php artisan optimize`
- [ ] Aktifkan HTTPS, jadwalkan `php artisan schedule:run` tiap menit (cron)
- [ ] Atur backup database dan rotasi log
