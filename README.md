# Helpdesk Tiket Layanan — Kelompok 15

## Deskripsi

**Helpdesk Tiket Layanan** merupakan aplikasi berbasis web yang dikembangkan untuk mempermudah proses pelaporan dan penanganan pengaduan layanan secara digital. Aplikasi ini memungkinkan pengguna membuat tiket laporan, petugas menangani laporan, serta koordinator memantau proses penyelesaian berdasarkan **perhitungan prioritas & SLA otomatis berbasis kategori** serta **eskalasi otomatis Service Level Agreement (SLA)**.

Proyek ini dikembangkan sebagai **Project Akhir** mata kuliah **Pemrograman Berbasis Kerangka Kerja (PBKK)**, Program Studi Informatika, Fakultas Teknik, Universitas Bengkulu oleh **Kelompok 15**.

---

## Tujuan

- Mendigitalisasi proses pelaporan dan pengaduan layanan agar terdokumentasi dengan rapi dan mudah dilacak.
- Mempermudah pengelolaan, triase, dan pemantauan status tiket secara transparan.
- Membantu menentukan prioritas penanganan secara objektif berdasarkan **SLA dasar kategori** dan matriks **Dampak × Urgensi**.
- Memantau batas waktu penyelesaian melalui **SLA** dan mendeteksi keterlambatan lewat **eskalasi otomatis terjadwal**.
- Menjaga integritas riwayat penanganan tiket hingga tahap penguncian sebagai arsip final (`Terkunci`).

---

## Fitur Utama

- **Autentikasi dan Otorisasi Sisi Server (RBAC):** Registrasi khusus *Pelapor* (anti *role spoofing*), login, logout, *middleware* peran (`role`), dan *Laravel Policies* (`TicketPolicy`, `CategoryPolicy`).
- **Pengajuan dan Pengelolaan Tiket (CRUD):** Pelapor dapat membuat, mengubah, menghapus (selama status `Lapor`), mencari, memfilter, dan memantau tiket miliknya.
- **Pengelolaan Kategori Layanan (CRUD):** Koordinator dapat menambah, mengubah, menonaktifkan, dan menghapus kategori layanan beserta nilai `default_sla_hours`.
- **Perhitungan Skor Prioritas & SLA Berbasis Kategori:** Menggabungkan `default_sla_hours` kategori dengan faktor prioritas dari matriks **Dampak (1–3) × Urgensi (1–3)** lengkap dengan *live preview* rumus pada formulir tiket.
- **Eskalasi Otomatis SLA & Kenaikan Prioritas:** Memeriksa tiket aktif yang melewati `sla_deadline_at` setiap 5 menit melalui **Laravel Scheduler** (`tickets:escalate-sla`), menandai eskalasi, **menaikkan prioritas otomatis 1 tingkat** (hingga `Critical`), dan mencatat aktivitas di `ticket_logs`.
- **Tanggapan dan Catatan Internal:** Memfasilitasi komunikasi antara pelapor, petugas, dan koordinator, termasuk catatan internal yang tersembunyi dari pelapor.
- **Riwayat Aktivitas (*Audit Trail*):** Mencatat seluruh perubahan status, triase, tanggapan, eskalasi, penyelesaian, dan penguncian tiket.
- **Dashboard & Antarmuka Modern Responsif:** Desain *Full-Viewport Bento SaaS* dengan *navbar* atas dan *sidebar* ikon kiri `fixed`, mode **Light / Dark**, serta tampilan responsif hingga layar ponsel (`390×844`).

---

## Jenis Pengguna dan Hak Akses (RBAC)

| Peran | Hak Akses dan Batasan Sisi Server |
| :--- | :--- |
| **Pelapor** | Membuat tiket, mengubah atau menghapus tiket **milik sendiri** selama berstatus `Lapor`, memantau progres & tanggapan publik (catatan internal disembunyikan), serta mengirim balasan selama tiket belum `Terkunci`. Ditolak (`403`) saat mengakses tiket pelapor lain atau menu Kategori. |
| **Petugas** | Melihat tiket yang ditugaskan kepadanya (dan antrean belum ditugaskan), mulai menangani tiket (`Ditanggapi`), mengirim tanggapan publik atau catatan internal, serta menyelesaikan tiket dengan ringkasan solusi. Ditolak (`403`) saat menangani tiket milik petugas lain, melakukan triase, atau mengunci tiket. |
| **Koordinator** | Mengelola CRUD kategori layanan & `default_sla_hours`, melakukan triase prioritas (hitung ulang SLA otomatis) & penugasan petugas, memantau seluruh tiket dan eskalasi SLA, menjalankan pemeriksaan SLA manual, serta mengunci tiket yang telah selesai (`Terkunci`). |

---

## Alur Sistem (*State Machine*)

Alur penanganan tiket dalam aplikasi:

```text
Lapor (open) → Triase Prioritas (triaged) → Ditanggapi (in_progress) → Selesai (resolved) → Terkunci (locked)
```

1. **Lapor (`open`):** Pelapor mengajukan tiket. Sistem otomatis menghitung skor prioritas (`Dampak × Urgensi`) dan batas waktu SLA berdasarkan `default_sla_hours` kategori.
2. **Triase Prioritas (`triaged`):** Koordinator memverifikasi/menyesuaikan kategori, dampak, dan urgensi (SLA dihitung ulang otomatis), lalu menugaskan petugas.
3. **Ditanggapi (`in_progress`):** Petugas mulai menangani laporan dan berkomunikasi dengan pelapor (status berpindah otomatis saat tanggapan pertama petugas dikirim).
4. **Selesai (`resolved`):** Petugas menyelesaikan laporan dengan wajib mengisi ringkasan solusi; perhitungan keterlambatan SLA berhenti.
5. **Terkunci (`locked`):** Koordinator mengunci tiket sebagai arsip final. Seluruh upaya perubahan maupun tanggapan baru ditolak di sisi server (`HTTP 403`).

---

## Kontribusi dan Inovasi (Di Luar CRUD Standar)

### 1. Perhitungan Skor Prioritas & SLA Berbasis Kategori (`PriorityCalculatorService`)

Setiap kategori layanan memiliki `default_sla_hours` (contoh: *Sistem Informasi Akademik* = `4 jam`, *Jaringan & Internet* = `8 jam`, *Fasilitas Lab* = `24 jam`, *Administrasi* = `48 jam`). Skor `Dampak (1–3) × Urgensi (1–3)` kemudian menerapkan faktor pengali pada `default_sla_hours` dengan batas minimum `1 jam` (`ceil(default_sla_hours × faktor)`):

| Skor (`Dampak × Urgensi`) | Tingkat Prioritas | Faktor Pengali SLA Kategori | Contoh (Kategori 8 Jam) |
| :---: | :--- | :---: | :---: |
| `9` | **Critical** (Kritis) | `0.25 × default_sla_hours` | `2 jam` |
| `6` | **High** (Tinggi) | `0.50 × default_sla_hours` | `4 jam` |
| `3 – 4` | **Medium** (Sedang) | `1.00 × default_sla_hours` | `8 jam` |
| `1 – 2` | **Low** (Rendah) | `1.50 × default_sla_hours` | `12 jam` |

### 2. Eskalasi Otomatis SLA & Kenaikan Prioritas (`SlaEscalationService` + Scheduler 5 Menit)

Sistem menjalankan `tickets:escalate-sla` secara otomatis setiap **5 menit** (`*/5 * * * *` dengan `withoutOverlapping()`) di `routes/console.php`, didukung juga pengecekan saat dashboard/daftar tiket diakses:

- Memeriksa tiket aktif (`open`, `triaged`, `in_progress`) yang melewati `sla_deadline_at`.
- Menandai `is_escalated = true` dan mencatat `escalated_at`.
- **Menaikkan tingkat prioritas otomatis 1 level** (`Low → Medium`, `Medium → High`, `High → Critical`) beserta skor minimalnya.
- Menambahkan entri audit `escalated` otomatis ke `ticket_logs`.
- Tiket berstatus `Selesai` (`resolved`) atau `Terkunci` (`locked`) **tidak pernah dieskalasi**.

---

## Arsitektur Sistem dan Basis Data

### Arsitektur MVC + Service + Policy + Scheduler

![Diagram Arsitektur Sistem](docs/screenshots/diagram-arsitektur.png)

### Entity Relationship Diagram (ERD — Notasi Chen, 5 Entitas Aktual)

Aplikasi menggunakan lima entitas berelasi, yaitu `users`, `categories`, `tickets`, `ticket_responses`, dan `ticket_logs`:

![ERD Notasi Chen Helpdesk Tiket Layanan](docs/screenshots/diagram-erd.png)

---

## Screenshot Aplikasi

### 1. Login & Dashboard Koordinator (Light Mode & Dark Mode)
![Halaman Login](docs/screenshots/login-page.png)
![Dashboard Koordinator Light Mode](docs/screenshots/dashboard-koordinator-light.png)
![Dashboard Koordinator Dark Mode](docs/screenshots/dashboard-koordinator-dark.png)

### 2. Dashboard Petugas & Form Buat Tiket (*Live Preview* SLA Kategori × Prioritas)
![Dashboard Petugas](docs/screenshots/dashboard-petugas.png)
![Form Buat Tiket Live Preview SLA](docs/screenshots/form-buat-tiket-sla.png)

### 3. Daftar Tiket, CRUD Kategori, Detail Tiket Terkunci & Responsif Mobile
![Daftar Tiket](docs/screenshots/daftar-tiket.png)
![Kategori Layanan](docs/screenshots/kategori-layanan.png)
![Detail Tiket Terkunci](docs/screenshots/detail-tiket-terkunci.png)
![Tampilan Mobile Responsif](docs/screenshots/mobile-responsive.png)

---

## Teknologi yang Digunakan

| Bagian | Teknologi |
| :--- | :--- |
| Backend Framework | Laravel 13 |
| Bahasa Pemrograman | PHP 8.3 atau lebih baru |
| Database | MySQL (Docker / Laragon / XAMPP) |
| Database Pengujian | SQLite (*in-memory*) |
| Frontend | Blade Template Engine, HTML5, CSS3, JavaScript |
| UI Framework & Ikon | Bootstrap 5.3 & Bootstrap Icons |
| Pengujian Otomatis | PHPUnit 12 |

---

## Panduan Instalasi & Menjalankan Secara Lokal

### Prasyarat

- PHP 8.3 atau lebih baru (ekstensi `pdo_mysql`, `pdo_sqlite`, `mbstring`, `openssl`, `fileinfo`)
- Composer 2.x
- MySQL Server (Docker, Laragon, atau XAMPP) atau SQLite
- Git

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

**3. Salin file konfigurasi environment & buat `APP_KEY`**
```bash
cp .env.example .env
php artisan key:generate
```
> **Keamanan:** Jangan pernah melakukan *commit* file `.env` yang berisi kata sandi/kredensial ke repository Git.

**4. Konfigurasi database pada `.env`**

Buat database bernama `helpdesk_pbkk` di MySQL (port `3306`), lalu sesuaikan `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=helpdesk_pbkk
DB_USERNAME=root
DB_PASSWORD=kata_sandi_mysql_anda
```
*(Alternatif lokal cepat menggunakan SQLite: ubah `DB_CONNECTION=sqlite` dan buat file kosong `database/database.sqlite`.)*

**5. Jalankan migrasi dan *seeder* data contoh sintetis**
```bash
php artisan migrate:fresh --seed
```

**6. Jalankan server aplikasi lokal**
```bash
php artisan serve
```
Buka browser dan akses **`http://127.0.0.1:8000`**.

**7. Aktifkan Laravel Scheduler (eskalasi SLA otomatis setiap 5 menit)**

Buka terminal kedua dan jalankan:
```bash
php artisan schedule:work
```
*(Gunakan `php artisan schedule:list` untuk melihat jadwal aktif, atau `php artisan tickets:escalate-sla` untuk menjalankan pemeriksaan SLA satu kali secara manual.)*

---

## Akun Demo (Data Sintetis / Anonim)

Seluruh akun demo dihasilkan oleh `DatabaseSeeder` dengan kata sandi: **`password123`**

| Peran | Email | Password |
| :--- | :--- | :--- |
| Koordinator | `koordinator@contoh.local` | `password123` |
| Petugas 1 | `petugas1@contoh.local` | `password123` |
| Petugas 2 | `petugas2@contoh.local` | `password123` |
| Pelapor 1 | `pelapor1@contoh.local` | `password123` |
| Pelapor 2 | `pelapor2@contoh.local` | `password123` |

---

## Pengujian Sistem (Otomatis PHPUnit & E2E Browser)

Aplikasi dilengkapi pengujian otomatis (*Unit* & *Feature Tests*) yang berjalan pada SQLite *in-memory* (`phpunit.xml`). Jalankan pengujian dengan:

```bash
php artisan test
```

![Bukti Verifikasi Scheduler & PHPUnit](docs/screenshots/bukti-phpunit.png)

### Ringkasan Skenario Uji Terverifikasi (**19 Tests, 103 Assertions — PASSED**)

| No | Skenario Pengujian | Metode | Hasil Verifikasi | Status |
| :-: | :--- | :--- | :--- | :---: |
| 1 | Login dengan akun benar & registrasi Pelapor | PHPUnit + Browser | Berhasil masuk; *role spoofing* saat daftar diblokir ke `pelapor` | ✅ LULUS |
| 2 | Login dengan password salah | PHPUnit + Browser | Login ditolak dengan pesan error jelas, tetap *guest* | ✅ LULUS |
| 3 | Pelapor membuat tiket valid | PHPUnit + Browser | Tiket tersimpan, skor & SLA sesuai `default_sla_hours` kategori × faktor | ✅ LULUS |
| 4 | Submit input tiket tidak valid (kosong / dampak `99`) | PHPUnit | Gagal validasi `FormRequest`, data tidak masuk DB | ✅ LULUS |
| 5 | Pelapor mengakses/mengubah/menghapus tiket pelapor lain | PHPUnit | Ditolak sisi server (`HTTP 403 Forbidden`) | ✅ LULUS |
| 6 | Koordinator melakukan triase, ubah kategori & tugaskan Petugas | PHPUnit + Browser | Status `Triase Prioritas`, petugas tersimpan, SLA dihitung ulang | ✅ LULUS |
| 7 | Petugas mengirim tanggapan publik, catatan internal & selesaikan tiket | PHPUnit + Browser | Status `Ditanggapi → Selesai`; catatan internal tersembunyi dari Pelapor | ✅ LULUS |
| 8 | Petugas menangani tiket petugas lain / triase / kunci tiket | PHPUnit | Ditolak sisi server oleh `TicketPolicy` (`HTTP 403`) | ✅ LULUS |
| 9 | Tiket aktif melewati batas SLA + Scheduler `*/5` menit | PHPUnit + CLI | `is_escalated = true`, prioritas naik 1 level; tiket `Selesai`/`Terkunci` aman | ✅ LULUS |
| 10 | Pelapor & Petugas memberi tanggapan pada tiket `Terkunci` | PHPUnit + Browser | Ditolak sisi server (`HTTP 403`), form balasan terkunci | ✅ LULUS |

---

## Struktur Direktori Utama

```text
├── app/
│   ├── Console/Commands/EscalateOverdueTickets.php
│   ├── Http/ (Controllers, Middleware, Requests)
│   ├── Models/ (User, Category, Ticket, TicketResponse, TicketLog)
│   ├── Policies/ (TicketPolicy, CategoryPolicy)
│   └── Services/ (PriorityCalculatorService, SlaEscalationService, TicketWorkflowService)
├── database/ (factories, migrations, seeders)
├── docs/
│   ├── PROPOSAL.md
│   ├── RANCANGAN_PROJECT.md
│   ├── TEMPLATE_UJI_PENGGUNA_DAN_REVISI.md
│   ├── Laporan_Project_Akhir_PBKK_Kelompok_15.docx
│   ├── Laporan_Project_Akhir_PBKK_Kelompok_15.pdf
│   └── screenshots/
├── resources/views/
├── routes/ (web.php, console.php)
└── tests/ (Feature, Unit)
```

---

## Dokumen Pendukung Proyek

- [Proposal 1 Halaman (Lampiran A)](docs/PROPOSAL.md)
- [Rancangan Pengembangan & Arsitektur PBKK](docs/RANCANGAN_PROJECT.md)
- [Template Uji Pengguna (≥ 2 Peserta), Efektivitas, Revisi, Logbook & Refleksi](docs/TEMPLATE_UJI_PENGGUNA_DAN_REVISI.md)
- [Laporan Project Akhir (Word .docx)](docs/Laporan_Project_Akhir_PBKK_Kelompok_15.docx) & [Laporan Project Akhir (PDF)](docs/Laporan_Project_Akhir_PBKK_Kelompok_15.pdf)

---

## Tim Pengembang

**Kelompok 15 — Informatika, Universitas Bengkulu**

| No. | Nama | NPM |
| :-: | :--- | :--- |
| 1 | Atikah Putri Utami | `G1A024027` |
| 2 | Aulia Afdhal Hafidzah | `G1A024029` |
| 3 | Ali Akbar Bermano | `G1A024041` |

---

**Mata Kuliah:** Pemrograman Berbasis Kerangka Kerja (PBKK)  
**Program Studi:** Informatika  
**Fakultas:** Teknik  
**Universitas:** Universitas Bengkulu  
**Tahun:** 2026
