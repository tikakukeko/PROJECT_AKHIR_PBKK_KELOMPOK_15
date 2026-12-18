# Helpdesk Tiket Layanan

## Deskripsi

**Helpdesk Tiket Layanan** merupakan aplikasi berbasis web yang dikembangkan untuk mempermudah proses pelaporan dan penanganan pengaduan layanan secara digital. Aplikasi ini memungkinkan pengguna membuat tiket laporan, petugas menangani laporan, serta koordinator memantau proses penyelesaian berdasarkan tingkat prioritas dan *Service Level Agreement* (SLA).

Proyek ini dikembangkan sebagai **Project Akhir** mata kuliah **Pemrograman Berbasis Kerangka Kerja (PBKK)**, Program Studi Informatika, Fakultas Teknik, Universitas Bengkulu oleh **Kelompok 15**.

## Tujuan

- Mendigitalisasi proses pelaporan dan pengaduan layanan agar terdokumentasi dengan rapi dan mudah dilacak.
- Mempermudah pengelolaan, triase, dan pemantauan status tiket.
- Membantu menentukan prioritas penanganan berdasarkan matriks **Dampak × Urgensi**.
- Memantau batas waktu penyelesaian melalui SLA dan mendeteksi keterlambatan.
- Menjaga riwayat penanganan tiket hingga tahap penguncian sebagai arsip.

## Fitur Utama

- **Autentikasi dan Otorisasi:** Registrasi, login, logout, serta pembatasan akses berdasarkan peran pengguna (*Role-Based Access Control*).
- **Pengajuan dan Pengelolaan Tiket:** Pelapor dapat membuat, mengubah, menghapus, mencari, dan memantau tiket sesuai ketentuan status.
- **Pengelolaan Kategori Layanan:** Koordinator dapat menambah, mengubah, dan menghapus kategori layanan.
- **Perhitungan Prioritas Otomatis:** Menentukan tingkat prioritas berdasarkan nilai Dampak × Urgensi.
- **Pemantauan SLA:** Menghitung batas waktu penyelesaian tiket berdasarkan tingkat prioritas.
- **Eskalasi SLA:** Menandai tiket aktif yang telah melewati batas waktu SLA dan mencatat aktivitas eskalasi.
- **Tanggapan dan Catatan Internal:** Memfasilitasi komunikasi antara pelapor dan petugas, termasuk catatan internal yang hanya dapat dilihat oleh tim terkait.
- **Riwayat Aktivitas:** Mencatat perubahan dan aktivitas penanganan tiket.
- **Dashboard:** Menampilkan ringkasan status tiket, antrean prioritas, dan informasi tiket yang melewati batas SLA.

## Jenis Pengguna dan Hak Akses

| Peran | Hak Akses dan Tanggung Jawab |
|---|---|
| **Pelapor** | Membuat tiket, mengubah atau menghapus tiket selama masih berstatus `Lapor`, memantau perkembangan tiket milik sendiri, serta mengirim tanggapan selama tiket belum terkunci. |
| **Petugas** | Melihat tiket yang ditugaskan dan antrean yang belum ditugaskan, menangani tiket, mengirim tanggapan atau catatan internal, serta menyelesaikan tiket dengan ringkasan solusi. |
| **Koordinator** | Mengelola kategori layanan, melakukan triase prioritas, menugaskan petugas, memantau seluruh tiket, memeriksa eskalasi SLA, dan mengunci tiket yang telah selesai. |

## Alur Sistem (State Machine)

Alur penanganan tiket dalam aplikasi:

`Lapor → Triase Prioritas → Ditanggapi → Selesai → Terkunci`

Penjelasan setiap tahapan:

1. **Lapor (`open`)**  
   Pelapor mengajukan tiket. Sistem menghitung skor prioritas dan batas waktu SLA berdasarkan dampak serta urgensi.

2. **Triase Prioritas (`triaged`)**  
   Koordinator memverifikasi informasi tiket, menentukan prioritas, dan menugaskan petugas.

3. **Ditanggapi (`in_progress`)**  
   Petugas mulai menangani laporan dan dapat berkomunikasi dengan pelapor melalui tanggapan tiket.

4. **Selesai (`resolved`)**  
   Petugas menyelesaikan laporan dengan mengisi ringkasan solusi. Perhitungan keterlambatan SLA untuk tiket tersebut berhenti.

5. **Terkunci (`locked`)**  
   Koordinator mengunci tiket sebagai arsip akhir. Perubahan maupun tanggapan pada tiket yang telah terkunci ditolak oleh sistem.

## Kontribusi dan Inovasi

### 1. Perhitungan Skor Prioritas Otomatis

Sistem menggunakan `PriorityCalculatorService` untuk menghitung skor berdasarkan perkalian nilai Dampak (1–3) dan Urgensi (1–3).

| Skor | Tingkat Prioritas | Batas Waktu SLA |
|---|---|---|
| 1–2 | Low (Rendah) | 72 jam |
| 3–4 | Medium (Sedang) | 24 jam |
| 6 | High (Tinggi) | 8 jam |
| 9 | Critical (Kritis) | 2 jam |

Perhitungan ini membantu proses penentuan prioritas agar lebih terstruktur dan konsisten.

### 2. Eskalasi Otomatis SLA

Sistem menggunakan `SlaEscalationService` untuk memeriksa tiket aktif yang telah melewati batas waktu SLA.

Mekanisme eskalasi meliputi:

- Memeriksa tiket dengan status `open`, `triaged`, dan `in_progress`.
- Menandai tiket yang melewati batas SLA dengan `is_escalated = true`.
- Mencatat waktu terjadinya eskalasi.
- Menambahkan catatan aktivitas eskalasi ke dalam `ticket_logs`.
- Tidak melakukan eskalasi pada tiket yang sudah berstatus `Selesai` atau `Terkunci`.

Eskalasi menandai keterlambatan dan mencatat riwayatnya, bukan menaikkan tingkat prioritas tiket.

Pengecekan dapat dilakukan melalui dashboard/daftar tiket maupun perintah Artisan:

```bash
php artisan tickets:escalate-sla
```

Untuk menjalankan pengecekan secara berkala, Laravel Scheduler juga harus diaktifkan pada lingkungan server.

## Arsitektur Sistem dan Basis Data

### Arsitektur MVC + Service + Policy

Aplikasi dibangun menggunakan framework Laravel dengan pola arsitektur MVC (*Model-View-Controller*) serta pemisahan layanan bisnis (*Service*) dan pengaturan hak akses (*Policy*).

```mermaid
flowchart LR
    UI["Blade Views + Bootstrap 5"] --> RT["Routes + Role Middleware"]
    RT --> CT["Controllers + FormRequest Validation"]
    CT --> PL["Authorization Policies"]
    CT --> SV["Business Services"]
    SV --> MD["Eloquent Models"]
    MD --> DB[("MySQL / SQLite")]
    CT --> UI
```

### Entity Relationship Diagram (ERD)

Aplikasi menggunakan lima entitas utama, yaitu `users`, `categories`, `tickets`, `ticket_responses`, dan `ticket_logs`.

```mermaid
erDiagram
    USERS ||--o{ TICKETS : "melaporkan"
    USERS ||--o{ TICKETS : "menangani"
    CATEGORIES ||--o{ TICKETS : "mengelompokkan"
    TICKETS ||--o{ TICKET_RESPONSES : "memiliki"
    USERS ||--o{ TICKET_RESPONSES : "mengirim"
    TICKETS ||--o{ TICKET_LOGS : "mencatat"
    USERS ||--o{ TICKET_LOGS : "aktor perubahan"
```

## Teknologi yang Digunakan

| Bagian | Teknologi |
|---|---|
| Backend Framework | Laravel 13 |
| Bahasa Pemrograman | PHP 8.3 atau lebih baru |
| Database | MySQL |
| Database Pengujian | SQLite |
| Frontend | Blade Template Engine, HTML5, CSS3, JavaScript |
| UI Framework | Bootstrap 5.3 |
| Ikon | Bootstrap Icons |
| Pengujian Otomatis | PHPUnit 12 |

## Cara Menjalankan Proyek Secara Lokal

### Prasyarat

Pastikan perangkat telah memiliki:

- PHP 8.3 atau lebih baru.
- Composer 2.x.
- MySQL Server (Laragon, XAMPP, atau Docker).
- Git.

### Langkah Instalasi

**1. Clone repository**

```bash
git clone https://github.com/tikakukeko/PROJECT_AKHIR_PBKK_KELOMPOK_15.git
cd PROJECT_AKHIR_PBKK_KELOMPOK_15
```

**2. Install dependensi**

```bash
composer install
```

**3. Salin file konfigurasi environment**

```bash
cp .env.example .env
php artisan key:generate
```

Untuk pengguna Windows, file `.env.example` juga dapat disalin secara manual dan diubah namanya menjadi `.env`.

**4. Konfigurasi database**

Buat database dengan nama `helpdesk_pbkk`, kemudian sesuaikan konfigurasi pada file `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=helpdesk_pbkk
DB_USERNAME=root
DB_PASSWORD=
```

Sesuaikan username dan password dengan konfigurasi MySQL pada perangkat masing-masing.

**Alternatif menggunakan SQLite:**

Ubah konfigurasi database menjadi:

```env
DB_CONNECTION=sqlite
```

Kemudian buat file kosong bernama `database.sqlite` di dalam folder `database`.

**5. Jalankan migrasi dan seeder**

```bash
php artisan migrate:fresh --seed
```

Perintah ini akan membuat tabel sekaligus mengisi data contoh dari seeder. Perhatikan bahwa `migrate:fresh` menghapus tabel yang sudah ada pada database yang digunakan.

**6. Jalankan aplikasi**

```bash
php artisan serve
```

Buka browser dan akses:

```text
http://127.0.0.1:8000
```

**7. Menjalankan pengecekan eskalasi SLA secara manual (opsional)**

```bash
php artisan tickets:escalate-sla
```

**Catatan:** Agar pengecekan SLA berjalan otomatis secara berkala, Laravel Scheduler perlu diaktifkan pada lingkungan server. Menjalankan `php artisan serve` saja tidak otomatis mengaktifkan scheduler.

## Akun Demo

Aplikasi menyediakan akun demo dengan data sintetis/anonim dari `DatabaseSeeder`.

Kata sandi seluruh akun demo:

`password123`

| Peran | Email | Password |
|---|---|---|
| Koordinator | `koordinator@contoh.local` | `password123` |
| Petugas 1 | `petugas1@contoh.local` | `password123` |
| Petugas 2 | `petugas2@contoh.local` | `password123` |
| Pelapor 1 | `pelapor1@contoh.local` | `password123` |
| Pelapor 2 | `pelapor2@contoh.local` | `password123` |

## Pengujian Otomatis

Aplikasi dilengkapi dengan pengujian otomatis menggunakan PHPUnit, yang mencakup pengujian unit dan fitur. Pengujian menggunakan SQLite in-memory sesuai konfigurasi pengujian proyek.

Untuk menjalankan pengujian, gunakan perintah:

```bash
php artisan test
```

### Skenario Pengujian

Pengujian mencakup beberapa bagian berikut:

- **PriorityCalculatorServiceTest:** Menguji perhitungan tingkat prioritas, batas waktu SLA, dan validasi nilai dampak serta urgensi.
- **AuthAndRoleAccessTest:** Menguji proses autentikasi, pembatasan hak akses berdasarkan peran, dan pengelolaan kategori.
- **TicketWorkflowTest:** Menguji pembuatan tiket, validasi input, alur penanganan tiket, pembatasan akses, serta kerahasiaan catatan internal.
- **SlaEscalationTest:** Menguji mekanisme eskalasi berdasarkan batas waktu SLA dan memastikan tiket selesai atau terkunci tidak ikut dieskalasi.

**Catatan:** Jumlah pengujian dan hasil akhirnya mengikuti keluaran aktual perintah `php artisan test`. Jalankan pengujian terlebih dahulu sebelum mencantumkan jumlah tes dan status keberhasilannya.

## Struktur Direktori Utama

```text
├── app/
│   ├── Console/
│   │   └── Commands/
│   │       └── EscalateOverdueTickets.php
│   ├── Http/
│   │   ├── Controllers/
│   │   ├── Middleware/
│   │   └── Requests/
│   ├── Models/
│   ├── Policies/
│   └── Services/
├── database/
│   ├── migrations/
│   └── seeders/
├── docs/
│   ├── PROPOSAL.md
│   └── RANCANGAN_PROJECT.md
├── resources/
│   └── views/
├── routes/
│   ├── web.php
│   └── console.php
└── tests/
    ├── Feature/
    └── Unit/
```

## Tim Pengembang

**Kelompok 15 — Informatika, Universitas Bengkulu**

| No. | Nama | NPM |
|---|---|---|
| 1 | Atikah Putri Utami | G1A024027 |
| 2 | Aulia Afdhal Hafidzah | G1A024029 |
| 3 | Ali Akbar Bermano | G1A024041 |

---

**Mata Kuliah:** Pemrograman Berbasis Kerangka Kerja (PBKK)  
**Program Studi:** Informatika  
**Fakultas:** Teknik  
**Universitas:** Universitas Bengkulu  
**Tahun:** 2026
