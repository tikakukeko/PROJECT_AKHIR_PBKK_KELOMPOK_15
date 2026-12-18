# Rancangan Pengembangan Project Akhir PBKK: Helpdesk Tiket Layanan

> Dokumen ini disusun sebagai acuan resmi pengembangan project akhir mata kuliah **Pemrograman Berbasis Kerangka Kerja (PBKK)**, Program Studi Informatika, Fakultas Teknik, Universitas Bengkulu, agar selaras 100% dengan `Panduan_Project_Akhir_Pemrograman_Berbasis_Kerangka_Kerja.pdf` dan rubrik penilaian C6.

---

## 1. Identitas Proyek & Tim

| Komponen | Keterangan |
| :--- | :--- |
| **Judul Aplikasi** | Helpdesk Tiket Layanan (Kelompok 15) |
| **Tema Panduan** | Bidang **Layanan** — *Helpdesk dengan status dan prioritas tiket* |
| **Mata Kuliah** | Pemrograman Berbasis Kerangka Kerja (PBKK) |
| **Program Studi** | Informatika, Fakultas Teknik, Universitas Bengkulu |
| **Framework & Stack** | Laravel (PHP), MySQL, Blade, Bootstrap 5, HTML/CSS/JS |
| **Target Kognitif** | C6 (*Creating*) berbasis Project-Based Learning + Transformative Learning |
| **Durasi & Siklus** | 10 hari inti pengembangan + evaluasi & demo hingga hari ke-14 |

### Pembagian Peran Tim (3 Mahasiswa)
Sesuai panduan, **seluruh anggota wajib berkontribusi pada kode, keputusan desain, dan pengujian**, serta memahami arsitektur secara menyeluruh saat ujian individu:

1. **Anggota 1 — Backend & Data**
   - Tanggung jawab: Arsitektur aplikasi (MVC + Service & Policy), perancangan ERD & migrasi MySQL, seeder data sintetis, logika bisnis (perhitungan skor prioritas & eskalasi SLA), autentikasi & otorisasi sisi server (Policy/Middleware).
2. **Anggota 2 — Frontend & Integrasi**
   - Tanggung jawab: Desain antarmuka responsif (Bootstrap 5 + Blade), implementasi alur pengguna (*Pelapor*, *Petugas*, *Koordinator*), integrasi form & validasi input/error handling, dashboard pemantauan SLA & riwayat aktivitas tiket.
3. **Anggota 3 — QA & Pengembangan**
   - Tanggung jawab: Penulisan pengujian otomatis (PHPUnit/Pest Feature Tests), penyusunan minimal 8 skenario uji teknis, fitur pendukung (filter/pencarian/riwayat log), pelaksanaan uji pengguna & pengukuran efektivitas (before-after), revisi bukti temuan, serta penyusunan README, laporan, dan materi presentasi.

---

## 2. Analisis Kesesuaian Konsep terhadap Panduan

| Kriteria Panduan | Status Konsep Saat Ini | Tindakan Penyesuaian di Rancangan Ini |
| :--- | :--- | :--- |
| Pemilihan tema & satu alur layanan utama | **Sesuai** (Masuk tema resmi *Helpdesk dengan status dan prioritas tiket*; alur tunggal `Lapor → Triase → Tanggapi → Selesai → Terkunci`) | Memperjelas aturan transisi status (*state machine*) dan penguncian tiket. |
| Penggunaan 1 framework + alasan + arsitektur MVC | **Sesuai sebagian** (Sudah memilih Laravel, belum ada alasan & penjelasan pola MVC) | Menjelaskan alasan Laravel & struktur MVC + Service + Policy. |
| Minimal 3 entitas berelasi & ≥ 2 peran pengguna | **Sesuai** (Ada 3 peran: Pelapor, Petugas, Koordinator) | Merancang ERD lengkap 5 tabel berelasi + matriks RBAC sisi server. |
| CRUD minimal 2 entitas + alur bisnis utama + keamanan | **Sesuai** (Tiket, Kategori, Tanggapan, Auth) | Memastikan validasi `FormRequest`, penanganan error, dan `Policy` sisi server. |
| Perbandingan 2 alternatif desain & 1 kontribusi orisinal | **Perlu dilengkapi** (Kontribusi orisinal sudah ada: skor prioritas & eskalasi SLA; perbandingan 2 alternatif belum ditulis) | Menambahkan perbandingan 2 alternatif alur triase & arsitektur beserta justifikasinya. |
| Migrasi, data contoh sintetis, Git, README, tanpa rahasia di repo | **Perlu ditegaskan** | Menyusun aturan seeder data anonim/sintetis dan `.gitignore` ketat (`.env` tidak di-commit). |
| Minimal 8 skenario uji (normal, invalid, unauthorized, boundary) + ≥ 3 uji otomatis | **Belum ada di konsep awal** | Menyiapkan matriks 10 skenario uji & minimal 5 PHPUnit Feature Tests. |
| Uji 2 calon pengguna + ukur efektivitas (before-after) + ≥ 1 revisi | **Belum ada di konsep awal** | Menyiapkan protokol simulasi manual vs sistem, metrik task completion & waktu/kesalahan, serta log revisi. |
| 6 Tahap Pembelajaran Transformatif + Deliverables (Proposal, Laporan, Logbook, Refleksi, Slide) | **Belum terstruktur** | Memetakan seluruh tahap transformatif dan jadwal hari 1–14 ke dalam dokumen ini. |

---

## 3. Tahapan Pembelajaran Transformatif (Tahap 1–3)

### Tahap 1: Dilema Awal (Asumsi & Kelemahan Proses Manual)
- **Gambaran Proses Manual Saat Ini:** Pelaporan kendala layanan masih dilakukan melalui pesan singkat (WhatsApp), formulir terpisah, atau laporan lisan tanpa nomor tiket baku.
- **Kelemahan Utama Proses Manual:**
  1. Laporan mudah tenggelam di riwayat chat sehingga tidak terlacak statusnya.
  2. Penanganan bersifat *First-In First-Out* (FIFO) atau subjektif, bukan berdasarkan urgensi dan dampak.
  3. Tidak ada batas waktu penyelesaian (SLA) yang terukur sehingga laporan mendesak berisiko terlambat ditangani.
  4. Laporan yang sudah ditutup sering dibuka ulang di chat tanpa riwayat audit yang jelas.
- **Asumsi Awal Tim (untuk dikritisi):**
  - *Asumsi 1:* Petugas sudah tahu mana tiket paling mendesak hanya dari deskripsi teks pelapor.
  - *Asumsi 2:* Pelapor cukup mengirim teks bebas tanpa kategori dan tingkat dampak/urgensi.

### Tahap 2: Refleksi Kritis (Validasi Asumsi)
- **Aktivitas Hari 1–2:** Lakukan wawancara singkat (5–10 menit) atau observasi simulasi dengan minimal 2–3 responden (mahasiswa/staf/asisten lab) mengenai pengalaman mereka saat melaporkan kendala layanan (misal kendala IT/akademik/fasilitas).
- **Bukti Wajib:** Catat temuan nyata yang mematahkan atau memodifikasi asumsi awal (misal: *"Pelapor sering menandai semua masalah sebagai 'darurat', sehingga dibutuhkan matriks Dampak × Urgensi yang terstruktur, bukan sekadar input bebas"*). Simpan catatan ini untuk **Proposal 1 Halaman (Hari 2)** dan **Bab Masalah Laporan**.

### Tahap 3: Eksplorasi Kolaboratif (Perbandingan 2 Alternatif Desain)

#### Perbandingan Alternatif Alur Triase & Arsitektur
| Aspek Perbandingan | Alternatif A: Triase Manual (FIFO) + Fat Controller | Alternatif B (Dipilih): Weighted Priority Matrix + SLA State Machine + MVC Service/Policy |
| :--- | :--- | :--- |
| **Penentuan Prioritas** | Petugas membaca tiket satu per satu dan memilih prioritas secara subjektif (`Low/Med/High`). | Sistem menghitung skor otomatis dari parameter **Dampak** dan **Urgensi**, menentukan prioritas (`Low`, `Medium`, `High`, `Critical`) serta `sla_deadline_at` secara konsisten. |
| **Pengawasan SLA** | Koordinator mengecek manual waktu pembuatan tiket di tabel. | Sistem menandai status SLA (*Aman*, *Mendekati Batas*, *Melewati Batas*) dan melakukan **eskalasi otomatis** saat melewati `sla_deadline_at`. |
| **Struktur Kode Laravel** | Logika perhitungan, otorisasi, dan query diletakkan langsung di dalam `Controller`. | Memisahkan logika bisnis ke `Service` (`PriorityService`, `SlaEscalationService`), otorisasi ke `Policy`, dan validasi ke `FormRequest`. |
| **Kelebihan** | Cepat dibuat, jumlah kelas sedikit. | Konsisten, adil, mudah diuji lewat unit/feature test, dan mencegah duplikasi logika. |
| **Kelemahan** | Rentan bias petugas, kode sulit diuji otomatis (*tightly coupled*). | Membutuhkan perancangan kelas tambahan di awal. |

**Alasan Pemilihan Alternatif B:** Menjawab kelemahan proses manual secara langsung (objektivitas triase & keterukuran SLA) sekaligus memenuhi prinsip rekayasa perangkat lunak di Laravel sehingga pengujian otomatis (*automated testing*) dapat berjalan terisolasi dan rapi.

---

## 4. Konstruksi Pengetahuan: Arsitektur, Aturan Bisnis & Basis Data (Tahap 4)

### 4.1 Alasan Pemilihan Framework & Arsitektur
- **Mengapa Laravel:** Memiliki ekosistem bawaan yang matang untuk aplikasi berbasis peran dan form bisnis: *Eloquent ORM* untuk relasi basis data, *Database Migrations & Seeders* untuk reproduksibilitas skema dan data contoh, *Form Request Validation* untuk keamanan input, *Authorization Policies & Middleware* untuk kontrol akses sisi server, serta *PHPUnit/Pest* terintegrasi untuk pengujian otomatis.
- **Pola Arsitektur (MVC + Service & Policy Layer):**
  - **Model:** Representasi entitas & relasi Eloquent (`User`, `Category`, `Ticket`, `TicketResponse`, `TicketLog`).
  - **View:** Antarmuka Blade + Bootstrap 5 dengan komponen status badge, filter, dan modal/form terstruktur.
  - **Controller:** Menerima HTTP request tervalidasi (`FormRequest`), memanggil `Policy` untuk otorisasi, mendelegasikan proses bisnis ke `Service`, lalu mengembalikan View/Redirect.
  - **Service:** Menampung logika inti orisinal (`PriorityCalculatorService` dan `SlaEscalationService`).

### 4.2 Peran Pengguna & Matriks Kontrol Akses Sisi Server (RBAC)
> Seluruh pembatasan akses **wajib** ditegakkan di sisi server melalui Middleware (`role:...`) dan Laravel Policy (`TicketPolicy`, `CategoryPolicy`), bukan sekadar menyembunyikan tombol di UI.

| Fitur / Aksi | Pelapor | Petugas | Koordinator |
| :--- | :---: | :---: | :---: |
| Register / Login / Logout | ✅ | ✅ | ✅ |
| Membuat tiket laporan baru | ✅ | ❌ | ❌ *(opsional/fokus pengawasan)* |
| Melihat daftar tiket | Hanya tiket milik sendiri | Tiket yang ditugaskan / antrean aktif | Semua tiket & tiket tereskalasi |
| Mengedit / membatalkan tiket saat status `Lapor` | ✅ (milik sendiri, sebelum Triase) | ❌ | ❌ |
| Melakukan Triase & penugasan petugas | ❌ | ❌ | ✅ (atau otomatis + konfirmasi) |
| Mengubah status ke `Tanggapi` & mengirim tanggapan | ✅ (balasan klarifikasi selama belum `Terkunci`) | ✅ (selama belum `Terkunci`) | ✅ (catatan/arahan eskalasi) |
| Menandai tiket `Selesai` | ❌ *(konfirmasi jika diperlukan)* | ✅ | ✅ |
| Mengunci tiket (`Terkunci`) | ❌ | ❌ | ✅ *(atau otomatis setelah `Selesai`)* |
| CRUD Kategori Layanan & SLA default | ❌ | ❌ | ✅ |
| Memantau Dashboard SLA & Daftar Eskalasi | ❌ | Ringkasan tugas pribadi | ✅ (Penuh) |

### 4.3 Alur Bisnis Utama & State Machine Tiket
Alur utama sesuai rancangan: **`Lapor → Triase Prioritas → Tanggapi → Selesai → Terkunci`**

1. **`Lapor` (`open`):** Pelapor mengisi judul, kategori, deskripsi, tingkat dampak (*rendah/sedang/tinggi*), dan urgensi (*rendah/sedang/tinggi*). Sistem langsung menghitung **Skor Prioritas Awal** dan **Batas Waktu SLA (`sla_deadline_at`)**, serta mencatat log awal.
2. **`Triase Prioritas` (`triaged`):** Koordinator (atau triase awal sistem) meninjau/menyesuaikan kategori, dampak/urgensi bila pelapor melebih-lebihkan, lalu menugaskan ke *Petugas*.
3. **`Tanggapi` (`in_progress`):** *Petugas* menangani laporan dan mengirim tanggapan berkala; *Pelapor* dapat membalas untuk klarifikasi. Setiap perubahan dicatat di `ticket_logs`.
4. **`Selesai` (`resolved`):** *Petugas* menyatakan penanganan tuntas dan menyertakan ringkasan solusi. Penghitung SLA dihentikan (`resolved_at` tercatat).
5. **`Terkunci` (`locked`):** *Koordinator* mengunci tiket (atau terkunci otomatis setelah verifikasi selesai). Pada status `Terkunci`, seluruh form balasan dan perubahan status **ditolak di sisi server (HTTP 403)** untuk menjaga integritas arsip audit.
6. **Status / Flag Eskalasi (`is_escalated = true`):** Jika tiket masih berstatus `open`, `triaged`, atau `in_progress` dan `now() > sla_deadline_at`, tiket otomatis dieskalasi (ditandai merah di dashboard Koordinator, naik prioritas/alert, dan tercatat di `ticket_logs`).

### 4.4 Rancangan Kontribusi Orisinal (Di Luar CRUD Standar)

#### 1. Perhitungan Skor Prioritas & SLA Berbasis Kategori (Matriks Dampak × Urgensi × `default_sla_hours`)
Untuk menghilangkan triase subjektif sekaligus memanfaatkan SLA spesifik tiap kategori layanan, setiap tiket dihitung dari `default_sla_hours` kategori dan matriks **Dampak (1–3) × Urgensi (1–3)**:
- `Skor = Dampak × Urgensi` (rentang nilai: `1` s.d. `9`).
- **Pemetaan Prioritas & Faktor Pengali SLA Kategori (minimal 1 jam, dibulatkan ke atas):**
  - Skor `1–2` → **Low** (`1.50 × default_sla_hours`)
  - Skor `3–4` → **Medium** (`1.00 × default_sla_hours`)
  - Skor `6` → **High** (`0.50 × default_sla_hours`)
  - Skor `9` → **Critical** (`0.25 × default_sla_hours`)
- *Catatan:* Apabila saat triase Koordinator mengubah kategori atau melakukan *override* dampak/urgensi, sistem otomatis menghitung ulang skor prioritas dan `sla_deadline_at`, lalu mencatat alasannya di `ticket_logs`.

#### 2. Eskalasi Otomatis Melewati Batas SLA + Promosi Prioritas (Scheduler 5 Menit & Deterministik)
- **Laravel Scheduler (Tiap 5 Menit):** `Schedule::command('tickets:escalate-sla')->everyFiveMinutes()->withoutOverlapping()` di `routes/console.php` (dijalankan lokal dengan `php artisan schedule:work` atau cron server).
- **Promosi Prioritas Otomatis:** Saat tiket aktif melewati `sla_deadline_at`, `SlaEscalationService` menandai `is_escalated = true`, mencatat `escalated_at`, **menaikkan `priority_level` satu tingkat** (`Low → Medium → High → Critical`), dan menulis log `escalated` di `ticket_logs`. Tiket `Selesai`/`Terkunci` tidak ikut dieskalasi.
- **Lazy Check Pengaman:** Dashboard & daftar tiket juga memanggil `SlaEscalationService` agar demo lokal tetap konsisten kapan pun dibuka.

### 4.5 Rancangan ERD & Skema Basis Data (5 Entitas Berelasi)

```mermaid
erDiagram
    USERS ||--o{ TICKETS : "melaporkan (reporter_id)"
    USERS ||--o{ TICKETS : "menangani (assignee_id)"
    CATEGORIES ||--o{ TICKETS : "mengelompokkan (category_id)"
    TICKETS ||--o{ TICKET_RESPONSES : "memiliki"
    USERS ||--o{ TICKET_RESPONSES : "mengirim"
    TICKETS ||--o{ TICKET_LOGS : "mencatat riwayat"
    USERS ||--o{ TICKET_LOGS : "aktor perubahan"

    USERS {
        bigint id PK
        string name
        string email UK
        string password
        enum role "pelapor, petugas, koordinator"
        timestamps created_at_updated_at
    }

    CATEGORIES {
        bigint id PK
        string name
        string description
        int default_sla_hours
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
        int priority_score
        enum priority_level "low, medium, high, critical"
        enum status "open, triaged, in_progress, resolved, locked"
        datetime sla_deadline_at
        boolean is_escalated
        datetime escalated_at "nullable"
        datetime resolved_at "nullable"
        datetime locked_at "nullable"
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
        string action "created, triaged, status_changed, escalated, locked"
        string old_value "nullable"
        string new_value "nullable"
        text note "nullable"
        timestamp created_at
    }
```

### 4.6 Daftar Operasi CRUD (Melampaui Syarat Minimal 2 Entitas)
1. **CRUD Kategori (`categories`):** Koordinator dapat Create, Read, Update, Nonaktifkan/Delete kategori layanan beserta target SLA default.
2. **CRUD Tiket (`tickets`):** Pelapor Create/Read/Update (selama `open`)/Delete atau Cancel; Petugas & Koordinator Read & Update status/triase/penugasan.
3. **Create & Read Tanggapan (`ticket_responses`) & Riwayat (`ticket_logs`):** Selama status tiket bukan `locked`.
4. **Read/Manage Pengguna (`users`) *(opsional tambahan)*:** Koordinator melihat daftar petugas untuk penugasan.

---

## 5. Rencana Implementasi & Keamanan Repository (Tahap 5)

### 5.1 Struktur Direktori Utama Laravel
```text
app/
├── Console/Commands/EscalateOverdueTickets.php
├── Http/
│   ├── Controllers/
│   │   ├── Auth/
│   │   ├── CategoryController.php
│   │   ├── DashboardController.php
│   │   ├── TicketController.php
│   │   └── TicketResponseController.php
│   ├── Middleware/EnsureUserHasRole.php
│   └── Requests/
│       ├── StoreCategoryRequest.php
│       ├── StoreTicketRequest.php
│       ├── TriageTicketRequest.php
│       └── StoreTicketResponseRequest.php
├── Models/
│   ├── Category.php
│   ├── Ticket.php
│   ├── TicketLog.php
│   ├── TicketResponse.php
│   └── User.php
├── Policies/
│   ├── CategoryPolicy.php
│   └── TicketPolicy.php
└── Services/
    ├── PriorityCalculatorService.php
    └── SlaEscalationService.php
database/
├── factories/
├── migrations/
└── seeders/ (UserSeeder, CategorySeeder, TicketSeeder - data sintetis)
tests/
└── Feature/
    ├── AuthAndRoleAccessTest.php
    ├── PriorityCalculationTest.php
    ├── SlaEscalationTest.php
    └── TicketWorkflowTest.php
```

### 5.2 Standar Keamanan & Data Sintetis (Wajib Panduan)
- **Larangan Rahasia di Git:** File `.env` wajib masuk `.gitignore`. Hanya `.env.example` (tanpa password/key produksi) yang disimpan di repository.
- **Data Sintetis / Anonim:** Semua akun uji dan data tiket di `DatabaseSeeder` menggunakan nama/email fiktif (contoh: `pelapor1@contoh.local`, `petugas1@contoh.local`, `koordinator@contoh.local`), **dilarang keras** memakai NIK, nomor HP, atau data pribadi nyata.
- **Validasi & Error Handling:** Seluruh form menggunakan Laravel `FormRequest` dengan pesan error Bahasa Indonesia yang jelas di UI, serta penanganan halaman `403 Forbidden` dan `404 Not Found` yang ramah pengguna.

---

## 6. Rencana Pengujian Teknis (Minimal 8 Skenario & ≥ 3 Otomatis)

### 6.1 Matriks 10 Skenario Uji Teknis

| No | Kategori | Skenario Uji | Input / Kondisi | Hasil yang Diharapkan | Jenis Uji |
| :---: | :--- | :--- | :--- | :--- | :--- |
| 1 | **Normal** | Pelapor membuat tiket valid | Judul, kategori valid, Dampak=3, Urgensi=3 | Tiket tersimpan (`status=open`), `priority_score=9`, `priority_level=critical`, `sla_deadline_at = +2 jam` | Otomatis + Manual |
| 2 | **Normal** | Alur lengkap sampai `Terkunci` | `open` → `triaged` (Koordinator) → `in_progress` + tanggapan (Petugas) → `resolved` → `locked` | Status berubah berurutan dan seluruh riwayat tercatat di `ticket_logs` | Otomatis + Manual |
| 3 | **Normal** | Koordinator CRUD Kategori | Tambah & ubah kategori "Jaringan Kampus" | Kategori tersimpan di DB dan muncul di dropdown buat tiket | Otomatis + Manual |
| 4 | **Input Tidak Valid** | Submit tiket dengan field kosong / dampak di luar rentang | `title = ""`, `impact = 99` | Gagal validasi (HTTP 302/422), error ditampilkan, data tidak masuk DB | Otomatis |
| 5 | **Input Tidak Valid** | Kirim tanggapan kosong atau melebihi batas karakter | `message = ""` | Gagal validasi, pesan error tampil di form tanggapan | Manual / Otomatis |
| 6 | **Akses Tanpa Izin** | Pelapor mencoba mengakses halaman CRUD Kategori | Login sebagai `pelapor`, akses `POST /categories` | Ditolak sisi server (`HTTP 403 Forbidden`) | Otomatis |
| 7 | **Akses Tanpa Izin** | Pelapor A mencoba melihat/mengedit tiket milik Pelapor B | Login `pelapor_a`, akses `/tickets/{id_b}` | Ditolak sisi server (`HTTP 403 Forbidden`) | Otomatis |
| 8 | **Akses Tanpa Izin** | Petugas mencoba mengunci (`locked`) tiket atau melakukan triase | Login `petugas`, kirim request lock/triase | Ditolak oleh `TicketPolicy` (`HTTP 403`) | Otomatis |
| 9 | **Kasus Batas** | Membalas / mengubah tiket yang sudah berstatus `Terkunci` | Status tiket `locked`, Petugas/Pelapor kirim tanggapan baru | Ditolak sisi server (`HTTP 403`), pesan tiket sudah terkunci | Otomatis |
| 10 | **Kasus Batas** | Eskalasi otomatis tepat setelah melewati `sla_deadline_at` | Simulasi waktu `sla_deadline_at + 1 menit` lalu jalankan `SlaEscalationService` | `is_escalated` menjadi `true`, `escalated_at` terisi, log `escalated` dibuat (tiket `resolved`/`locked` tidak ikut tereskalasi) | Otomatis |

*(Minimal 5 skenario otomatis di atas akan diimplementasikan dalam PHPUnit/Pest agar melampaui syarat minimal 3 pengujian otomatis, dan seluruh hasil `php artisan test` di-screenshot/disimpan sebagai bukti di repository & laporan).*

---

## 7. Uji Pengguna, Pengukuran Efektivitas, & Revisi (Tahap 6 — Reintegrasi)

### 7.1 Protokol Uji Pengguna (Minimal 2 Calon Pengguna / Peserta Simulasi)
- **Partisipan:** Minimal 2–3 peserta simulasi yang memerankan *Pelapor* dan *Petugas/Koordinator* (di luar pembuat kode modul terkait).
- **Skenario Tugas:**
  1. Membuat 1 tiket laporan dengan kategori dan tingkat dampak/urgensi tertentu.
  2. Menemukan tiket dengan prioritas tertinggi/tereskalasi di dashboard dan memberikan tanggapan hingga selesai.

### 7.2 Pengukuran Efektivitas (Before vs After)
Bandingkan proses **Sebelum** (simulasi manual: mengirim laporan via chat/tabel spreadsheet lalu diurutkan manual) vs **Sesudah** (menggunakan aplikasi *Helpdesk Tiket Layanan*):

| Indikator Efektivitas | Metode Pengukuran | Contoh Target Evaluasi |
| :--- | :--- | :--- |
| **1. Tingkat Keberhasilan Tugas** *(Wajib Panduan)* | Persentase skenario tugas yang selesai tuntas tanpa bantuan operator (`berhasil / total tugas × 100%`) | Naik dari kondisi manual (mis. salah prioritas/terlewat) ke ~100% di sistem |
| **2. Indikator Tambahan: Waktu Penyelesaian & Kesalahan** *(Pilih min. 1)* | Stopwatch (detik) mulai dari membuat laporan hingga triase prioritas & status tercatat; serta jumlah kesalahan penentuan prioritas/SLA | Waktu triase & pelacakan turun signifikan; kesalahan penetapan prioritas berkurang |

- **Keterbatasan Uji (Wajib Dijelaskan di Laporan):** Jumlah partisipan terbatas (simulasi skala kecil), lingkungan pengujian lokal (*localhost*), dan data yang digunakan adalah skenario sintetis sehingga belum mencerminkan beban produksi jaringan nyata.

### 7.3 Siklus Revisi (Minimal 1 Revisi Berbukti)
- Catat setiap kebingungan atau keluhan peserta saat uji pengguna (contoh potensial: *label "Dampak" dan "Urgensi" membingungkan pelapor awam* → **Revisi:** tambahkan teks bantuan contoh konkret di bawah dropdown Dampak & Urgensi serta preview estimasi SLA).
- Dokumentasikan bukti **Sebelum Revisi → Temuan Uji → Perubahan Kode/UI (commit Git) → Setelah Revisi**.

---

## 8. Jadwal Pelaksanaan 14 Hari & Checkpoint

| Hari | Aktivitas Utama | PIC Utama | Bukti / Deliverable |
| :---: | :--- | :--- | :--- |
| **1–2** | Validasi asumsi (wawancara singkat), finalisasi kebutuhan, perbandingan 2 alternatif, susun proposal | Semua Anggota | **Proposal 1 Halaman (Lampiran A)** — *Checkpoint 1* |
| **3–4** | Setup Git repo & Laravel, konfigurasi `.gitignore`, desain ERD final, buat migrasi & seeder sintetis | Anggota 1 (utama), 2, 3 | Diagram Arsitektur, ERD, Repo awal terstruktur |
| **5–7** | Implementasi Auth & RBAC, CRUD Kategori & Tiket, `PriorityCalculatorService`, `SlaEscalationService`, View utama | Anggota 1 & 2 (kode), Anggota 3 (draft test) | Aplikasi inti berjalan — *Checkpoint 2* |
| **8–10** | Integrasi alur penuh `Lapor → Triase → Tanggapi → Selesai → Terkunci`, validasi, error handling, eksekusi 10 skenario uji & ≥ 3–5 Feature Tests | Anggota 3 (utama), 1 & 2 | Aplikasi versi awal + hasil `php artisan test` lulus |
| **11–12** | Uji pengguna (≥ 2 peserta simulasi), pengukuran efektivitas (before-after), catat umpan balik | Anggota 3 (fasilitator), 1 & 2 | Catatan uji, tabel metrik efektivitas, daftar temuan |
| **13** | Implementasi minimal 1–2 revisi hasil uji pengguna, finalisasi `README.md`, Laporan Kelompok (5–8 hal), Logbook & Refleksi Individu (200–300 kata) | Semua Anggota | Aplikasi akhir (revisi ter-commit), Laporan, Logbook |
| **14** | Finalisasi slide (maks. 8 slide), simulasi demo 5 menit, Demo & Ujian Individu | Semua Anggota | **Checkpoint 3** (Presentasi & Tanya Jawab Individu) |

---

## 9. Checklist Pengumpulan Akhir & Tips Rubrik Nilai Maksimal

### Daftar Berkas Pengumpulan
- [ ] **Proposal 1 Halaman** (dikumpulkan Hari ke-2, sesuai format Lampiran A panduan).
- [ ] **Repository Git** berisi:
  - Kode sumber Laravel lengkap (tanpa `.env` dan tanpa folder `vendor/`).
  - Migrasi database & seeder data contoh sintetis.
  - `README.md` panduan instalasi lokal langkah demi langkah (`composer install`, `.env.example`, `migrate --seed`, `php artisan test`, akun demo).
  - Diagram Arsitektur & ERD (`.png` / `.md`).
  - Bukti hasil pengujian otomatis (`php artisan test`) & skenario uji.
- [ ] **Laporan Kelompok (5–8 halaman):** Masalah & kritik asumsi awal, perbandingan 2 alternatif desain, arsitektur & ERD, implementasi, kontribusi inovasi (Skor Prioritas & Eskalasi SLA), hasil 8+ skenario uji, pengukuran efektivitas & keterbatasan, bukti revisi, dan referensi (termasuk dokumentasi penggunaan AI generatif jika digunakan).
- [ ] **Logbook Kontribusi & Refleksi Individu** (200–300 kata per anggota + *Peer Assessment* sesuai Lampiran B).
- [ ] **Slide Presentasi (Maksimal 8 Slide)** untuk sesi 15 menit (5 menit paparan, 5 menit demo langsung, 5 menit tanya jawab individu).

### Fokus Rubrik Penilaian (Agar Memenuhi Skor 4 — Unggul)
1. **Desain & Inovasi (Bobot 20) + Prototipe (15) + Efektivitas & Revisi (10) = 45% Nilai Total:** Jangan menambah fitur di luar alur utama. Pastikan alur tunggal `Lapor → Triase → Tanggapi → Selesai → Terkunci` berjalan mulus tanpa bug saat demo 5 menit, dan tunjukkan bukti nyata perhitungan skor prioritas, eskalasi SLA, serta revisi dari umpan balik pengguna.
2. **Penguasaan Individu (Bobot 15):** Setiap anggota wajib mampu menjelaskan kode *Controller/Policy/Service/View* saat ditanya dosen, termasuk alasan pemilihan Laravel dan arsitektur MVC.
3. **Etika Akademik:** Jika memakai bantuan AI generatif saat coding, catat bagian yang dibantu di laporan dan pastikan setiap baris kode dipahami serta diverifikasi dengan pengujian sendiri.
