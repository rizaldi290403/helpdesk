# IT Helpdesk

Sistem Informasi IT Helpdesk untuk membantu perusahaan mengelola pelaporan kendala IT, pemeriksaan perangkat komputer, inventaris aset, serta pemeliharaan perangkat secara terstruktur.

## 1. Tentang Aplikasi

IT Helpdesk merupakan aplikasi berbasis web yang digunakan untuk mendukung operasional tim IT dalam menerima laporan kendala, melakukan pemeriksaan rutin perangkat kerja, mengelola aset IT, dan mencatat aktivitas pemeliharaan perangkat.

Aplikasi ini menyediakan akses pelaporan kendala tanpa login serta dashboard internal berdasarkan hak akses pengguna.

## 2. Teknologi yang Digunakan

| Teknologi | Keterangan |
|---|---|
| Laravel 13 | Backend framework |
| PHP 8.2+ | Bahasa pemrograman |
| MySQL | Database |
| Tailwind CSS | Styling antarmuka |
| JavaScript | Interaksi frontend |
| Laravel Reverb | Realtime notification |
| Laravel Echo | Realtime event listener |
| Vite | Asset bundler |

## 3. Hak Akses Pengguna

Aplikasi memiliki beberapa jenis role:

| Role | Hak Akses |
|---|---|
| Admin | Mengelola user, agen, aset, dan jadwal preventive maintenance |
| IT | Mengelola tiket, Daily Check, dan aktivitas pemeriksaan IT |
| Supervisor | Melihat dashboard dan laporan Daily Check |
| User | Mengakses dashboard dan melihat tiket miliknya |

Hak akses diterapkan menggunakan Laravel Authentication dan Authorization (Gates).

## 4. Fitur Utama

### 4.1. Pelaporan Tiket IT

Fitur untuk mencatat kendala perangkat maupun layanan IT.

Fitur:
- Pelaporan kendala tanpa login melalui halaman Lapor IT.
- Input nama pelapor dan keterangan kendala.
- Nomor tiket otomatis.
- Kategori dan prioritas tiket.
- Status tiket: Open, In Progress, Resolved.
- Pengambilan tiket oleh tim IT.
- Pencatatan solusi atau tindakan penyelesaian.
- Riwayat penanganan tiket.
- Export laporan tiket ke Excel.
- Notifikasi realtime untuk tim IT.

Halaman publik:

`/lapor-it`

Halaman utama aplikasi:

`/`

### 4.2. Dashboard

Dashboard menampilkan informasi operasional sesuai role pengguna.

Informasi yang tersedia meliputi:
- Statistik tiket.
- Jumlah tiket terbuka.
- Jumlah tiket sedang diproses.
- Jumlah tiket selesai.
- Monitoring pemeriksaan perangkat agen.
- Informasi perangkat yang bermasalah.
- Ringkasan aktivitas IT.

### 4.3. Daily Check IT

Fitur pemeriksaan kondisi komputer agen yang dilakukan oleh tim IT setiap pagi.

Ketentuan pemeriksaan:
- Terdapat 15 agen telemarketing.
- Pemeriksaan dilakukan maksimal terhadap 5 agen setiap hari.
- IT memilih agen yang diperiksa.
- Status pemeriksaan berupa OK atau Bermasalah.
- Jika bermasalah, IT dapat menambahkan catatan kerusakan.
- Jika jumlah agen yang diperiksa kurang dari 5, IT wajib memberikan keterangan atau alasan.

Informasi yang ditampilkan:
- Nama agen.
- Extension.
- Kubikal.
- Kondisi perangkat.
- Catatan kerusakan.
- Pemeriksa.

Fitur tambahan:
- Kalender pemeriksaan bulanan.
- Penanda tanggal berdasarkan kelengkapan pemeriksaan.
- Riwayat pemeriksaan berdasarkan tanggal.
- Laporan yang dapat dilihat Admin, Supervisor, dan IT.

### 4.4. Manajemen Agen

Fitur untuk mengelola data agen telemarketing.

Informasi agen:
- Nama agen.
- Extension.
- Kubikal.
- Status aktif atau tidak aktif.

Data agen digunakan dalam proses Daily Check dan pengelolaan aset.

### 4.5. Manajemen Aset IT

Fitur untuk mengelola inventaris perangkat IT perusahaan.

Informasi aset:
- Kode aset.
- Nama aset.
- Kategori.
- Merek.
- Model.
- Nomor seri.
- Tanggal pembelian.
- Lokasi.
- Agen pengguna.
- Status aset.
- Catatan tambahan.

Kategori aset meliputi PC, Laptop, Printer, Monitor, Headset, Keyboard, Mouse, Network, dan Lainnya.

Status aset:
- Active.
- Maintenance.
- Damaged.
- Retired.

### 4.6. Riwayat Maintenance

Fitur pencatatan perbaikan perangkat ketika terjadi kerusakan.

Informasi yang dicatat:
- Tanggal laporan.
- Nama pekerjaan.
- Deskripsi masalah.
- Tindakan perbaikan.
- Teknisi yang menangani.
- Biaya perbaikan.
- Status pengerjaan.
- Tanggal penyelesaian.
- Catatan tambahan.

Status maintenance:
- Pending.
- In Progress.
- Completed.

Status aset disesuaikan dengan kondisi maintenance:
- Maintenance sedang dikerjakan → aset berstatus Maintenance.
- Maintenance menunggu penanganan → aset berstatus Damaged.
- Maintenance selesai → aset kembali Active.
- Aset Retired tidak diubah otomatis oleh proses sinkronisasi maintenance.

### 4.7. Preventive Maintenance

Fitur untuk menjadwalkan pemeliharaan perangkat secara berkala sebelum terjadi kerusakan.

Fitur:
- Memilih aset yang akan diperiksa.
- Menentukan tanggal jadwal.
- Menentukan frekuensi pemeliharaan.
- Menentukan teknisi.
- Mengisi deskripsi pemeriksaan.
- Mencatat hasil pemeriksaan.
- Memperbarui status jadwal.

Pilihan frekuensi:
- Monthly.
- Quarterly.
- Semi Annual.
- Annual.

Status jadwal:
- Scheduled.
- In Progress.
- Completed.
- Postponed.

## 5. Struktur Database

Tabel utama yang digunakan dalam aplikasi:

| Tabel | Fungsi |
|---|---|
| users | Data pengguna dan role |
| tickets | Data laporan kendala IT |
| agents | Data agen telemarketing |
| daily_checks | Data pemeriksaan harian agen |
| daily_check_reports | Ringkasan laporan Daily Check |
| assets | Data inventaris aset IT |
| asset_maintenances | Riwayat perbaikan aset |
| preventive_maintenances | Jadwal pemeliharaan preventif |

Relasi utama:
- User dapat memiliki tiket yang dilaporkan.
- User dapat menangani tiket.
- Agent memiliki data Daily Check.
- Agent dapat memiliki aset.
- Asset memiliki riwayat maintenance.
- Asset memiliki jadwal preventive maintenance.
- User dapat ditugaskan sebagai teknisi maintenance.

## 6. Instalasi Aplikasi

### Persyaratan

Pastikan perangkat sudah memiliki:
- PHP 8.2 atau lebih baru.
- Composer.
- Node.js dan NPM.
- MySQL.
- Git.

### Langkah Instalasi

Clone repository:

```bash
git clone <URL-REPOSITORY>
cd ticketing
```

Install dependency PHP:

```bash
composer install
```

Install dependency frontend:

```bash
npm install
```

Salin konfigurasi environment:

```bash
cp .env.example .env
```

Generate application key:

```bash
php artisan key:generate
```

### Konfigurasi Database

Sesuaikan konfigurasi `.env`:

```env
APP_NAME="IT Helpdesk"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ticketing
DB_USERNAME=root
DB_PASSWORD=
```

Buat database MySQL bernama `ticketing`, lalu jalankan:

```bash
php artisan migrate
```

### Build Frontend

```bash
npm run build
```

### Menjalankan Aplikasi

```bash
php artisan serve
```

Akses aplikasi melalui:

`http://localhost:8000`

Untuk pengembangan frontend:

```bash
npm run dev
```

## 7. Menjalankan Realtime Notification

Aplikasi menggunakan Laravel Reverb dan Laravel Echo untuk notifikasi realtime.

Pastikan konfigurasi Reverb pada `.env` dan `config/broadcasting.php` sudah sesuai.

Jalankan server Reverb:

```bash
php artisan reverb:start
```

Jika menggunakan database queue, jalankan worker:

```bash
php artisan queue:work
```

## 8. Perintah Pengembangan

Membersihkan cache aplikasi:

```bash
php artisan optimize:clear
```

Membersihkan cache route:

```bash
php artisan route:clear
```

Membersihkan cache view:

```bash
php artisan view:clear
```

Menyimpan cache view:

```bash
php artisan view:cache
```

Melihat daftar route:

```bash
php artisan route:list
```

Memeriksa syntax PHP:

```bash
php -l nama_file.php
```

## 9. Struktur Direktori Penting

```text
ticketing/
├── app/
│   ├── Events/
│   ├── Http/
│   │   └── Controllers/
│   └── Models/
├── database/
│   └── migrations/
├── resources/
│   ├── css/
│   ├── js/
│   └── views/
├── routes/
│   └── web.php
├── public/
├── config/
└── README.md
```

## 10. Catatan Pengembangan

Beberapa hal yang perlu diperhatikan:
- Jangan menyimpan file `.env` ke repository publik.
- Gunakan akun dan password database sesuai lingkungan deployment.
- Pastikan konfigurasi timezone menggunakan `Asia/Jakarta`.
- Pastikan role pengguna sudah sesuai dengan hak akses.
- Lakukan backup database secara berkala.
- Untuk deployment production, gunakan `APP_DEBUG=false`.
- Pastikan layanan Reverb dan queue worker berjalan jika notifikasi realtime digunakan.

---

**IT Helpdesk**  
Sistem Informasi Pengelolaan Layanan dan Infrastruktur IT.

Dikembangkan untuk mendukung operasional Tim IT dalam pengelolaan tiket, pemeriksaan perangkat, inventaris aset, dan pemeliharaan infrastruktur IT.
