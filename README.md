# Helpdesk Tiket Layanan — Kelompok 15

## Deskripsi
**Helpdesk Tiket Layanan** merupakan aplikasi berbasis web yang dikembangkan untuk mempermudah proses pelaporan dan penanganan pengaduan layanan secara digital. Aplikasi ini memungkinkan pengguna membuat tiket laporan, petugas menangani laporan, serta koordinator memantau proses penyelesaian berdasarkan **perhitungan prioritas otomatis berbasis kategori & matriks Dampak × Urgensi** serta **eskalasi otomatis Service Level Agreement (SLA)**.

Proyek ini dikembangkan sebagai **Project Akhir** mata kuliah **Pemrograman Berbasis Kerangka Kerja (PBKK)**, Program Studi Informatika, Fakultas Teknik, Universitas Bengkulu (**Kelompok 15**).

---

## Tim Pengembang (Kelompok 15)

| No | Nama Lengkap | NPM | Peran Utama | Tanggung Jawab |
| :-: | :--- | :--- | :--- | :--- |
| 1 | `[Isi Nama Anggota 1]` | `[Isi NPM 1]` | **Backend & Data** | Arsitektur MVC/Service/Policy, basis data & migrasi, logika SLA/eskalasi, kontrol akses sisi server |
| 2 | `[Isi Nama Anggota 2]` | `[Isi NPM 2]` | **Frontend & Integrasi** | Antarmuka Bento SaaS + Bootstrap 5 (*Light/Dark*, responsif), integrasi alur & validasi form |
| 3 | `[Isi Nama Anggota 3]` | `[Isi NPM 3]` | **QA & Pengembangan** | Pengujian otomatis (PHPUnit), pengujian E2E & pengguna, evaluasi efektivitas, dan dokumentasi |

---

## Tujuan & Fitur Utama
- **Autentikasi & Otorisasi Sisi Server (RBAC):** Registrasi khusus *Pelapor* (anti *role spoofing*), login/logout, *middleware* peran (`role`), dan *Laravel Policies* (`TicketPolicy`, `CategoryPolicy`).
- **CRUD Tiket & Kategori Layanan:** Pengelolaan kategori layanan beserta `default_sla_hours` oleh Koordinator, serta pembuatan/ubah/hapus tiket oleh Pelapor selama berstatus `Lapor`.
- **Perhitungan Skor Prioritas & SLA Berbasis Kategori (`PriorityCalculatorService`):** Menggabungkan `default_sla_hours` kategori dengan faktor prioritas dari matriks **Dampak (1–3) × Urgensi (1–3)**, lengkap dengan *live preview* rumus pada formulir tiket.
- **Eskalasi Otomatis SLA & Kenaikan Prioritas (`SlaEscalationService` + Laravel Scheduler 5 Menit):** Mendeteksi tiket aktif yang melewati `sla_deadline_at`, menandai `is_escalated = true`, **menaikkan tingkat prioritas otomatis 1 level** (hingga `Critical`), dan mencatat log audit otomatis tanpa menyentuh tiket `Selesai`/`Terkunci`.
- **Alur State Machine Terkendali:** `Lapor → Triase Prioritas → Ditanggapi → Selesai → Terkunci` dengan proteksi sisi server (`HTTP 403`) saat tiket sudah `Terkunci`.
- **Tanggapan, Catatan Internal, & Audit Trail:** Diskusi transparan antara Pelapor & Petugas, catatan internal tersembunyi dari Pelapor, dan riwayat aktivitas lengkap (`ticket_logs`).
- **Antarmuka Modern Responsif (*Light / Dark Mode*):** Tata letak *Full-Viewport Bento SaaS* dengan *navbar* atas dan *sidebar* ikon melengkung `position: fixed`, ramah desktop maupun HP (`390×844`).

---

## Jenis Pengguna & Matriks Hak Akses (RBAC)

| Peran | Hak Akses & Batasan Sisi Server |
| :--- | :--- |
| **Pelapor** | Membuat tiket, mengubah/menghapus tiket **milik sendiri** selama berstatus `Lapor`, melihat tanggapan publik (catatan internal disembunyikan), dan membalas selama tiket belum `Terkunci`. Ditolak (`403`) saat mengakses tiket pelapor lain atau menu Kategori. |
| **Petugas** | Melihat & menangani tiket yang **ditugaskan kepadanya** (serta antrean belum ditugaskan), mengirim tanggapan publik/catatan internal, dan menandai tiket `Selesai` beserta solusi. Ditolak (`403`) saat menangani tiket milik petugas lain, melakukan triase, atau mengunci tiket. |
| **Koordinator** | Mengelola CRUD Kategori Layanan & `default_sla_hours`, melakukan `Triase Prioritas` & penugasan petugas, memantau seluruh tiket/eskalasi SLA, memicu pemeriksaan SLA manual, serta mengunci tiket `Selesai` menjadi `Terkunci`. |

---

## Kontribusi Orisinal (Di Luar CRUD Standar)

### 1. Rumus SLA Terpadu: Kategori × Matriks Prioritas (`PriorityCalculatorService`)
Setiap kategori memiliki `default_sla_hours` sebagai dasar waktu penanganan (misal: *Sistem Informasi Akademik* = `4 jam`, *Jaringan & Internet* = `8 jam`, *Fasilitas Lab* = `24 jam`, *Administrasi* = `48 jam`). Skor prioritas `Dampak (1–3) × Urgensi (1–3)` kemudian menerapkan faktor pengali pada `default_sla_hours` (minimal `1 jam`, dibulatkan ke atas):

| Skor (`Dampak × Urgensi`) | Tingkat Prioritas | Faktor Pengali SLA Kategori | Contoh (Kategori 8 jam) |
| :---: | :--- | :---: | :---: |
| `9` | **Critical** (Kritis) | `0.25 × default_sla_hours` | `2 Jam` |
| `6` | **High** (Tinggi) | `0.50 × default_sla_hours` | `4 Jam` |
| `3 – 4` | **Medium** (Sedang) | `1.00 × default_sla_hours` | `8 Jam` |
| `1 – 2` | **Low** (Rendah) | `1.50 × default_sla_hours` | `12 Jam` |

### 2. Eskalasi Otomatis SLA + Kenaikan Prioritas (`SlaEscalationService` & Scheduler)
- Terjadwal otomatis setiap **5 menit** (`*/5 * * * *`) melalui `routes/console.php` (`Schedule::command('tickets:escalate-sla')->everyFiveMinutes()->withoutOverlapping()`), didukung juga pengecekan otomatis saat *Dashboard* / *Daftar Tiket* dibuka.
- Ketika tiket aktif (`open`, `triaged`, `in_progress`) melewati `sla_deadline_at`:
  1. `is_escalated` menjadi `true` dan `escalated_at` tercatat.
  2. **Prioritas otomatis naik 1 tingkat:** `Low → Medium (skor ≥ 3)`, `Medium → High (skor ≥ 6)`, `High → Critical (skor 9)`, dan `Critical` tetap `Critical`.
  3. Sistem mencatat entri `escalated` otomatis di `ticket_logs` beserta prioritas lama dan baru.
- Tiket berstatus `Selesai` (`resolved`) atau `Terkunci` (`locked`) **tidak pernah dieskalasi**.

---

## Arsitektur Sistem & ERD Aktual

### Diagram Arsitektur (MVC + Service & Policy Layer)
```mermaid
flowchart LR
    UI["Blade Views + Bootstrap 5 (Full-Viewport Bento Light/Dark)"] --> RT["Routes + Role Middleware"]
    RT --> CT["Controllers + FormRequest Validation"]
    CT --> PL["Authorization Policies (TicketPolicy & CategoryPolicy)"]
    CT --> SV["Business Services (PriorityCalculator, SlaEscalation, TicketWorkflow)"]
    SCH["Laravel Scheduler (*/5 menit) & Artisan CLI"] --> SV
    SV --> MD["Eloquent Models (5 Entitas)"]
    MD --> DB[("MySQL / SQLite")]
    CT --> UI
```

### Entity Relationship Diagram (ERD — Sesuai Skema Database Aktual)
```mermaid
erDiagram
    USERS ||--o{ TICKETS : "melaporkan (reporter_id)"
    USERS ||--o{ TICKETS : "menangani (assignee_id)"
    CATEGORIES ||--o{ TICKETS : "mengelompokkan (category_id)"
    TICKETS ||--o{ TICKET_RESPONSES : "memiliki (ticket_id)"
    USERS ||--o{ TICKET_RESPONSES : "mengirim (user_id)"
    TICKETS ||--o{ TICKET_LOGS : "mencatat riwayat (ticket_id)"
    USERS ||--o{ TICKET_LOGS : "aktor perubahan (actor_id)"

    USERS {
        bigint id PK
        string name
        string email UK
        string role "pelapor | petugas | koordinator"
        string password
        timestamp email_verified_at
        timestamps created_at_updated_at
    }

    CATEGORIES {
        bigint id PK
        string name UK
        text description
        int default_sla_hours "dasar SLA kategori"
        boolean is_active
        timestamps created_at_updated_at
    }

    TICKETS {
        bigint id PK
        string ticket_code UK
        bigint reporter_id FK
        bigint assignee_id FK "nullable"
        bigint category_id FK
        string title
        text description
        tinyint impact "1-3"
        tinyint urgency "1-3"
        tinyint priority_score "1-9"
        string priority_level "low | medium | high | critical"
        string status "open | triaged | in_progress | resolved | locked"
        timestamp sla_deadline_at
        boolean is_escalated
        timestamp escalated_at "nullable"
        timestamp resolved_at "nullable"
        timestamp locked_at "nullable"
        text resolution_note "nullable"
        timestamps created_at_updated_at
    }

    TICKET_RESPONSES {
        bigint id PK
        bigint ticket_id FK
        bigint user_id FK
        text message
        boolean is_internal_note
        timestamps created_at_updated_at
    }

    TICKET_LOGS {
        bigint id PK
        bigint ticket_id FK
        bigint actor_id FK "nullable"
        string action
        string old_value "nullable"
        string new_value "nullable"
        text note "nullable"
        timestamp created_at
    }
```

---

## Screenshot Aplikasi

### 1. Dashboard Koordinator (Light Mode & Dark Mode — Full-Viewport & Fixed Navbar)
![Dashboard Koordinator Light Mode](docs/screenshots/dashboard-koordinator-light.png)
![Dashboard Koordinator Dark Mode](docs/screenshots/dashboard-koordinator-dark.png)

### 2. Dashboard Petugas & Form Buat Tiket (Live Preview SLA Kategori × Prioritas)
![Dashboard Petugas](docs/screenshots/dashboard-petugas.png)
![Form Buat Tiket Live Preview SLA](docs/screenshots/form-buat-tiket-sla.png)

### 3. Detail Tiket Terkunci (Stepper 5 Tahap + Audit Trail) & Tampilan Mobile Responsif
![Detail Tiket Terkunci](docs/screenshots/detail-tiket-terkunci.png)
![Tampilan Mobile Responsif](docs/screenshots/mobile-responsive.png)

---

## Panduan Instalasi & Menjalankan Secara Lokal

### Prasyarat
- **PHP ≥ 8.3** (ekstensi `pdo_mysql`, `pdo_sqlite`, `mbstring`, `openssl`, `fileinfo`)
- **Composer ≥ 2.x**
- **MySQL Server** (Docker MySQL / Laragon / XAMPP) atau SQLite

### Langkah Instalasi
```bash
# 1. Clone repository & masuk ke direktori proyek
git clone https://github.com/tikakukeko/PROJECT_AKHIR_PEMROGRAMAN_BERBASIS_KERANGKA_KERJA_KELOMPOK_4.git
cd PROJECT_AKHIR_PEMROGRAMAN_BERBASIS_KERANGKA_KERJA_KELOMPOK_4

# 2. Pasang dependensi PHP
composer install

# 3. Salin konfigurasi environment & buat APP_KEY (JANGAN commit file .env)
cp .env.example .env
php artisan key:generate
```

4. **Konfigurasi database di `.env`:**
   - **MySQL (disarankan — port `3306`):** Buat database `helpdesk_pbkk`, lalu isi:
     ```env
     DB_CONNECTION=mysql
     DB_HOST=127.0.0.1
     DB_PORT=3306
     DB_DATABASE=helpdesk_pbkk
     DB_USERNAME=root
     DB_PASSWORD=kata_sandi_mysql_anda
     ```
   - **SQLite (alternatif lokal cepat):** Set `DB_CONNECTION=sqlite` dan buat file kosong `database/database.sqlite`.

5. **Jalankan migrasi & *seeder* data contoh sintetis:**
   ```bash
   php artisan migrate:fresh --seed
   ```

6. **Jalankan server aplikasi lokal:**
   ```bash
   php artisan serve
   ```
   Akses di browser pada **`http://127.0.0.1:8000`**.

7. **Aktifkan Laravel Scheduler (pemeriksaan eskalasi SLA otomatis setiap 5 menit):**
   Buka terminal kedua dan jalankan:
   ```bash
   php artisan schedule:work
   ```
   *(Untuk memverifikasi jadwal terdaftar, jalankan `php artisan schedule:list`; untuk eksekusi satu kali manual jalankan `php artisan tickets:escalate-sla`.)*

---

## Akun Demo (Data Sintetis / Anonim)

Seluruh akun dan tiket contoh pada `DatabaseSeeder` menggunakan data sintetis (kata sandi semua akun: **`password123`**):

| Peran | Email | Password |
| :--- | :--- | :--- |
| **Koordinator** | `koordinator@contoh.local` | `password123` |
| **Petugas 1** | `petugas1@contoh.local` | `password123` |
| **Petugas 2** | `petugas2@contoh.local` | `password123` |
| **Pelapor 1** | `pelapor1@contoh.local` | `password123` |
| **Pelapor 2** | `pelapor2@contoh.local` | `password123` |

---

## Pengujian Sistem (Otomatis & Manual E2E)

Jalankan seluruh suite pengujian otomatis (SQLite *in-memory* pada `phpunit.xml`):
```bash
php artisan test
```

### Matriks Skenario & Hasil Pengujian (**19 Tests, 103 Assertions — PASSED**)

| No | Skenario Pengujian | Metode | Hasil Diharapkan | Status |
| :-: | :--- | :--- | :--- | :---: |
| 1 | Login dengan akun benar | PHPUnit + Browser | Berhasil masuk & redirect ke `/dashboard` | ✅ LULUS |
| 2 | Login dengan password salah | PHPUnit + Browser | Login ditolak, pesan error tampil, tetap *guest* | ✅ LULUS |
| 3 | Pelapor membuat tiket valid | PHPUnit + Browser | Tiket tersimpan, skor & SLA dihitung dari `default_sla_hours` kategori × faktor prioritas | ✅ LULUS |
| 4 | Input tiket tidak valid (judul kosong, dampak di luar 1–3) | PHPUnit | Gagal validasi, data tidak tersimpan | ✅ LULUS |
| 5 | Pelapor mengakses/mengubah/menghapus tiket pelapor lain | PHPUnit | Akses ditolak sisi server (`HTTP 403`) | ✅ LULUS |
| 6 | Koordinator melakukan triase & penugasan petugas | PHPUnit + Browser | Status menjadi `Triase Prioritas`, petugas tersimpan, SLA dihitung ulang jika kategori diubah | ✅ LULUS |
| 7 | Petugas memberikan tanggapan & catatan internal | PHPUnit + Browser | Tanggapan tersimpan, status otomatis `Ditanggapi`, catatan internal tidak terlihat Pelapor | ✅ LULUS |
| 8 | Petugas mencoba menangani tiket petugas lain / triase / lock | PHPUnit | Akses ditolak sisi server (`HTTP 403`) | ✅ LULUS |
| 9 | Tiket aktif melewati batas SLA (Scheduler 5 menit & service) | PHPUnit + CLI | `is_escalated = true`, prioritas naik 1 tingkat (hingga `Critical`), log `escalated` dibuat; tiket `Selesai`/`Terkunci` tidak dieskalasi | ✅ LULUS |
| 10 | Pelapor & Petugas memberi tanggapan pada tiket `Terkunci` | PHPUnit + Browser | Akses ditolak sisi server (`HTTP 403`), form balasan terkunci | ✅ LULUS |

---

## Dokumen Pendukung Proyek
- [Proposal 1 Halaman (Lampiran A)](docs/PROPOSAL.md)
- [Rancangan Pengembangan & Arsitektur PBKK](docs/RANCANGAN_PROJECT.md)
- [Template Uji Pengguna (≥ 2 Peserta), Efektivitas Before–After, Revisi, Logbook & Refleksi](docs/TEMPLATE_UJI_PENGGUNA_DAN_REVISI.md)
