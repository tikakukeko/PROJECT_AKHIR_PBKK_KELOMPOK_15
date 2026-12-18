# Helpdesk Tiket Layanan

## Deskripsi
**Helpdesk Tiket Layanan** merupakan aplikasi berbasis web yang dikembangkan untuk mempermudah proses pelaporan dan penanganan pengaduan layanan secara digital. Aplikasi ini memungkinkan pengguna membuat tiket laporan, petugas menangani laporan, serta koordinator memantau proses penyelesaian berdasarkan tingkat prioritas otomatis dan *Service Level Agreement* (SLA).

Proyek ini dikembangkan sebagai **Project Akhir** mata kuliah **Pemrograman Berbasis Kerangka Kerja (PBKK)**, Program Studi Informatika, Fakultas Teknik, Universitas Bengkulu (Kelompok 15).

---

## Tujuan
- Mendigitalisasi proses pelaporan dan pengaduan layanan agar terdata rapi dan mudah dilacak.
- Mempermudah pengelolaan, triase, dan pemantauan status tiket secara transparan.
- Membantu petugas dan koordinator menentukan prioritas penanganan secara objektif berbasis matriks **Dampak × Urgensi**.
- Memantau batas waktu penyelesaian melalui **SLA** dan mendeteksi keterlambatan lewat **eskalasi otomatis**.
- Menjaga integritas riwayat penanganan hingga tahap arsip terkunci (`Terkunci`).

---

## Fitur Utama
- **Autentikasi & Otorisasi Sisi Server (RBAC):** Registrasi pelapor, login/logout, *middleware* peran (`role`), dan *Laravel Policies* (`TicketPolicy`, `CategoryPolicy`).
- **Pengajuan & Pengelolaan Tiket (CRUD):** Pelapor membuat tiket, mengubah/menghapus tiket selama masih berstatus `Lapor`, serta memfilter/mencari daftar tiket.
- **Pengelolaan Kategori Layanan (CRUD):** Koordinator mengelola kategori layanan dan referensi SLA default.
- **Penentuan Skor Prioritas Otomatis:** Perhitungan otomatis berbasis Dampak (1–3) × Urgensi (1–3) lengkap dengan *live preview* di formulir pembuatan tiket.
- **Pemantauan & Eskalasi Otomatis SLA:** Deteksi tiket aktif yang melewati `sla_deadline_at` baik melalui *dashboard/list* maupun *Artisan command* `php artisan tickets:escalate-sla`.
- **Tanggapan, Catatan Internal, & Riwayat Aktivitas:** Diskusi antara Pelapor, Petugas, dan Koordinator, catatan internal khusus tim teknis (tersembunyi dari Pelapor), serta *audit trail* lengkap (`ticket_logs`).
- **Dashboard Pemantauan:** Ringkasan KPI status tiket, antrean prioritas tertinggi, dan peringatan tiket tereskalasi SLA.

---

## Jenis Pengguna & Hak Akses (RBAC)

| Peran | Hak Akses & Tanggung Jawab |
| :--- | :--- |
| **Pelapor** | Membuat tiket laporan, mengubah/menghapus tiket selama status masih `Lapor`, memantau progres & SLA tiket milik sendiri, serta mengirim balasan klarifikasi selama belum `Terkunci`. |
| **Petugas** | Melihat tiket yang ditugaskan (dan antrean belum ditugaskan), mulai menangani tiket (`Ditanggapi`), mengirim tanggapan/catatan internal, dan menandai tiket `Selesai` beserta ringkasan solusi. |
| **Koordinator** | Mengelola CRUD Kategori Layanan, melakukan `Triase Prioritas` & penugasan petugas, memantau seluruh tiket dan eskalasi SLA, menjalankan pengecekan eskalasi manual, serta mengunci tiket selesai (`Terkunci`). |

---

## Alur Sistem (*State Machine*)

```text
Lapor (open) → Triase Prioritas (triaged) → Ditanggapi (in_progress) → Selesai (resolved) → Terkunci (locked)
```

1. **Lapor (`open`):** Pelapor mengajukan tiket; sistem otomatis menghitung skor prioritas dan batas waktu SLA.
2. **Triase Prioritas (`triaged`):** Koordinator memverifikasi kategori/dampak/urgensi (dapat menyesuaikan bila perlu) dan menugaskan Petugas.
3. **Ditanggapi (`in_progress`):** Petugas menangani laporan dan berdiskusi dengan Pelapor (atau otomatis berpindah saat tanggapan pertama petugas dikirim).
4. **Selesai (`resolved`):** Petugas menyelesaikan laporan dengan wajib mengisi ringkasan solusi; perhitungan keterlambatan SLA berhenti.
5. **Terkunci (`locked`):** Koordinator mengunci tiket sebagai arsip final. Segala permintaan ubah/balas pada tiket `Terkunci` ditolak di sisi server (`HTTP 403`).

---

## Kontribusi & Inovasi (Di Luar CRUD Standar)

### 1. Perhitungan Skor Prioritas Otomatis (`PriorityCalculatorService`)
Skor dihitung deterministik dari input **Dampak (1–3)** × **Urgensi (1–3)**:

| Skor (`Dampak × Urgensi`) | Level Prioritas | Batas Waktu SLA |
| :---: | :--- | :---: |
| `1 – 2` | **Low** (Rendah) | 72 Jam |
| `3 – 4` | **Medium** (Sedang) | 24 Jam |
| `6` | **High** (Tinggi) | 8 Jam |
| `9` | **Critical** (Kritis) | 2 Jam |

### 2. Eskalasi Otomatis Melewati Batas SLA (`SlaEscalationService`)
- Tiket aktif (`open`, `triaged`, `in_progress`) yang melewati `sla_deadline_at` otomatis ditandai `is_escalated = true`, waktu eskalasi dicatat, dan sistem menulis log audit `escalated` di `ticket_logs`.
- Berjalan otomatis saat *Dashboard* / *Daftar Tiket* diakses maupun secara terjadwal lewat perintah `php artisan tickets:escalate-sla`.
- Tiket yang sudah `Selesai` atau `Terkunci` tidak akan pernah dieskalasi.

---

## Arsitektur Sistem & Basis Data

### Arsitektur MVC + Service & Policy Layer
Aplikasi dibangun menggunakan **Laravel** dengan pemisahan tanggung jawab yang jelas agar mudah diuji dan dipelihara:

```mermaid
flowchart LR
    UI["Blade Views + Bootstrap 5"] --> RT["Routes + Role Middleware"]
    RT --> CT["Controllers + FormRequest Validation"]
    CT --> PL["Authorization Policies (Ticket & Category)"]
    CT --> SV["Business Services (Priority, SLA Escalation, Workflow)"]
    SV --> MD["Eloquent Models (5 Entitas)"]
    MD --> DB[("MySQL / SQLite")]
    CT --> UI
```

### Entity Relationship Diagram (ERD)

```mermaid
erDiagram
    USERS ||--o{ TICKETS : "melaporkan (reporter_id)"
    USERS ||--o{ TICKETS : "menangani (assignee_id)"
    CATEGORIES ||--o{ TICKETS : "mengelompokkan"
    TICKETS ||--o{ TICKET_RESPONSES : "memiliki"
    USERS ||--o{ TICKET_RESPONSES : "mengirim"
    TICKETS ||--o{ TICKET_LOGS : "mencatat riwayat"
    USERS ||--o{ TICKET_LOGS : "aktor perubahan"
```

---

## Teknologi yang Digunakan
- **Backend Framework:** Laravel 13 (PHP ≥ 8.3)
- **Database:** MySQL (mendukung SQLite untuk pengujian cepat)
- **Frontend:** Blade Template Engine, HTML5, CSS3, JavaScript, Bootstrap 5.3 & Bootstrap Icons
- **Pengujian Otomatis:** PHPUnit 12

---

## Cara Menjalankan Proyek Secara Lokal

### Prasyarat
- **PHP ≥ 8.3** (ekstensi `pdo_mysql`, `pdo_sqlite`, `mbstring`, `openssl`, `fileinfo`)
- **Composer ≥ 2.x**
- **MySQL Server** (Laragon, XAMPP, atau Docker MySQL)

### Langkah Instalasi

1. **Clone repository dan masuk ke direktori proyek:**
   ```bash
   git clone https://github.com/tikakukeko/PROJECT_AKHIR_PEMROGRAMAN_BERBASIS_KERANGKA_KERJA_KELOMPOK_4.git
   cd PROJECT_AKHIR_PEMROGRAMAN_BERBASIS_KERANGKA_KERJA_KELOMPOK_4
   ```

2. **Install dependensi PHP:**
   ```bash
   composer install
   ```

3. **Salin file konfigurasi environment dan buat `APP_KEY`:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   > **Keamanan:** Jangan pernah melakukan *commit* file `.env` yang berisi kata sandi/kredensial ke repository Git.

4. **Konfigurasi Database pada `.env`:**
   - **Menggunakan MySQL (disarankan — Laragon / XAMPP / Docker port `3306`):**
     Buat database bernama `helpdesk_pbkk`, lalu sesuaikan `.env`:
     ```env
     DB_CONNECTION=mysql
     DB_HOST=127.0.0.1
     DB_PORT=3306
     DB_DATABASE=helpdesk_pbkk
     DB_USERNAME=root
     DB_PASSWORD=kata_sandi_mysql_anda
     ```
   - **Alternatif cepat menggunakan SQLite:**
     Ubah `DB_CONNECTION=sqlite` (komentari baris `DB_HOST` s.d. `DB_PASSWORD`), lalu buat file kosong `database/database.sqlite`.

5. **Jalankan migrasi skema dan *seeder* data contoh sintetis:**
   ```bash
   php artisan migrate:fresh --seed
   ```

6. **Jalankan server pengembangan lokal:**
   ```bash
   php artisan serve
   ```
   Buka browser dan akses **`http://127.0.0.1:8000`**.

7. **Menjalankan pengecekan eskalasi SLA via CLI (opsional):**
   ```bash
   php artisan tickets:escalate-sla
   ```

---

## Akun Demo (Data Sintetis / Anonim)

Seluruh data pada `DatabaseSeeder` bersifat sintetis/anonim (bukan data pribadi nyata). Kata sandi semua akun demo adalah **`password123`**:

| Peran | Email | Password |
| :--- | :--- | :--- |
| **Koordinator** | `koordinator@contoh.local` | `password123` |
| **Petugas 1** | `petugas1@contoh.local` | `password123` |
| **Petugas 2** | `petugas2@contoh.local` | `password123` |
| **Pelapor 1** | `pelapor1@contoh.local` | `password123` |
| **Pelapor 2** | `pelapor2@contoh.local` | `password123` |

---

## Pengujian Otomatis

Aplikasi dilengkapi pengujian otomatis (*Unit* & *Feature Tests*) yang berjalan pada SQLite *in-memory* (`phpunit.xml`) sehingga tidak mengganggu database lokal Anda.

Jalankan pengujian dengan perintah:
```bash
php artisan test
```

### Ringkasan Skenario Uji Terverifikasi (**15 Tests, 79 Assertions — PASSED**)
- **`PriorityCalculatorServiceTest`:** Verifikasi seluruh level prioritas (`Low`, `Medium`, `High`, `Critical`), perhitungan tenggat SLA, dan penolakan input di luar rentang `1–3`.
- **`AuthAndRoleAccessTest`:** Registrasi terkunci ke peran `pelapor` (anti *role spoofing*), penolakan akses CRUD kategori bagi `pelapor` (`403`), isolasi tiket antar pelapor (`403`), dan CRUD kategori penuh oleh `koordinator`.
- **`TicketWorkflowTest`:** Pembuatan tiket valid + skor/SLA otomatis, penolakan *input* tidak valid, alur penuh `Lapor → Triase → Ditanggapi → Selesai → Terkunci`, penolakan triase/lock oleh `petugas` (`403`), penolakan tanggapan pada tiket `Terkunci` (`403`), serta kerahasiaan catatan internal.
- **`SlaEscalationTest`:** Uji batas waktu 1 menit sebelum & 1 menit sesudah `sla_deadline_at` via `SlaEscalationService` dan perintah `tickets:escalate-sla`, serta jaminan tiket `Selesai`/`Terkunci` tidak ikut tereskalasi.

---

## Struktur Direktori Utama

```text
├── app/
│   ├── Console/Commands/EscalateOverdueTickets.php
│   ├── Http/
│   │   ├── Controllers/ (Auth, Dashboard, Category, Ticket, TicketResponse)
│   │   ├── Middleware/EnsureUserHasRole.php
│   │   └── Requests/ (FormRequest Validations)
│   ├── Models/ (User, Category, Ticket, TicketResponse, TicketLog)
│   ├── Policies/ (TicketPolicy, CategoryPolicy)
│   └── Services/ (PriorityCalculatorService, SlaEscalationService, TicketWorkflowService)
├── database/
│   ├── migrations/
│   └── seeders/DatabaseSeeder.php
├── docs/
│   ├── PROPOSAL.md
│   └── RANCANGAN_PROJECT.md
├── resources/views/
│   ├── auth/, categories/, errors/, layouts/, tickets/, dashboard.blade.php
├── routes/ (web.php, console.php)
└── tests/ (Unit & Feature Tests)
```

---

## Tim Pengembang (Kelompok 15)
- **Anggota 1** — Backend & Database
- **Anggota 2** — Frontend & Integrasi
- **Anggota 3** — QA & Pengembangan

**Mata Kuliah:** Pemrograman Berbasis Kerangka Kerja  
**Program Studi:** Informatika — Fakultas Teknik, Universitas Bengkulu
