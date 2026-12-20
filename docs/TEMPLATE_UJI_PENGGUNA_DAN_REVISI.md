# Lembar Uji Pengguna, Pengukuran Efektivitas, Revisi, Logbook & Refleksi (Kelompok 15)

Dokumen ini disusun sesuai ketentuan **Tahap 6 (Reintegrasi)**, **Lampiran A (Logbook)**, dan **Lampiran B (Refleksi & Peer Assessment)** pada Panduan Project Akhir PBKK Universitas Bengkulu.

---

## 1. Protokol & Catatan Pengujian Langsung dengan Pengguna (Minimal 2 Peserta)

### Daftar Tugas Simulasi (Diujikan pada ≥ 2 Calon Pengguna / Peserta Simulasi)
1. **Tugas 1 (Pelapor):** Login sebagai Pelapor (`pelapor1@contoh.local`), membuat 1 tiket pengaduan dengan memilih kategori, tingkat dampak, dan urgensi.
2. **Tugas 2 (Koordinator):** Login sebagai Koordinator (`koordinator@contoh.local`), memeriksa tiket masuk, menetapkan prioritas/kategori (Triase), dan menugaskan ke Petugas.
3. **Tugas 3 (Petugas):** Login sebagai Petugas (`petugas1@contoh.local`), menemukan tiket yang ditugaskan di dashboard, dan mengirim tanggapan.
4. **Tugas 4 (Petugas):** Menyelesaikan tiket dengan mengisi ringkasan solusi.
5. **Tugas 5 (Koordinator):** Memverifikasi tiket selesai dan mengunci tiket (`Terkunci`).

### Tabel Hasil Pengujian Pengguna (Dilaksanakan 20 Desember 2026, pukul 17.31–17.46 WIB)
| Peserta | Peran Simulasi | Berhasil Selesai? (Ya/Tidak) | Total Waktu (Detik) | Jumlah Kesalahan / Kendala | Umpan Balik & Saran Pengguna |
| :--- | :--- | :---: | :---: | :---: | :--- |
| Peserta 1 (`P1 / Penguji-A`, tiket `HD-2026-0006`) | Pelapor, Koordinator & Petugas (5 Tugas) | **Ya (5/5 — 100%)** | **229 detik** *(45+57+51+36+40 dtk)* | **0 kesalahan SLA/prioritas** *(0 error konsol/server)* | Alur buat tiket & live preview SLA di form Pelapor jelas; panel Triase Koordinator disarankan menampilkan SLA dasar kategori, label deskriptif Dampak/Urgensi (bukan angka 1–3 saja), dan *live preview* SLA. |
| Peserta 2 (`P2 / Penguji-B`, tiket `HD-2026-0007`) | Pelapor, Koordinator & Petugas (5 Tugas) | **Ya (5/5 — 100%)** | **161 detik** *(35+31+24+43+28 dtk aktif)* | **0 kesalahan SLA/prioritas** *(0 error konsol/server)* | Proses cepat & akurat (SIAKAD 4 jam × 0,50 = 2 jam); tombol *Kunci Tiket Sekarang* disarankan memakai dialog konfirmasi agar mencegah salah klik permanen, dan kartu *Selesai & Arsip* Koordinator diarahkan ke tiket `Selesai` yang siap dikunci. |

---

## 2. Pengukuran Efektivitas (*Before* Manual vs *After* Aplikasi Helpdesk)

| Indikator | Sebelum (Proses Manual: Chat/Spreadsheet) | Sesudah (Aplikasi Helpdesk) | Perubahan / Peningkatan |
| :--- | :---: | :---: | :--- |
| **Tingkat Keberhasilan Tugas (%)** *(Wajib)* | **60%** *(3/5 tugas; Tugas 2 salah hitung SLA & Tugas 5 arsip tidak terkunci)* | **100%** *(5/5 tugas untuk P1 & P2)* | **+40% lebih tinggi** |
| **Rata-rata Waktu Penyelesaian Alur (Detik)** *(Indikator Tambahan 1)* | **425 detik** *(P1: 444 dtk, P2: 406 dtk)* | **195 detik** *(P1: 229 dtk, P2: 161 dtk)* | **54,1% lebih cepat** *(hemat 230 detik)* |
| **Jumlah Kesalahan Penentuan Prioritas/SLA** *(Indikator Tambahan 2)* | **3 kesalahan** *(P1: 2, P2: 1)* | **0 kesalahan** | **Tereliminasi 100% oleh rumus otomatis** |

**Keterbatasan Pengukuran (Wajib Dicantumkan di Laporan):**
- Jumlah partisipan uji terbatas (simulasi skala kecil ≥ 2 orang) sehingga belum merepresentasikan populasi pengguna penuh secara statistik.
- Pengujian dilakukan pada lingkungan lokal (*localhost*) dengan skenario dan data sintetis, bukan beban operasional jaringan kampus yang sebenarnya.

---

## 3. Dokumentasi Revisi Berdasarkan Temuan Pengujian (Minimal 1 Revisi Berbukti)

| No | Temuan Saat Uji / Evaluasi | Kondisi Sebelum Revisi | Perbaikan yang Dilakukan | Kondisi Sesudah Revisi & Bukti Commit |
| :-: | :--- | :--- | :--- | :--- |
| 1 | Kolom `default_sla_hours` pada kategori sebelumnya belum memengaruhi batas SLA tiket | `PriorityCalculatorService` hanya memakai angka statis berdasarkan level prioritas | Mengintegrasikan `default_sla_hours` kategori × faktor prioritas (*0.25× / 0.50× / 1.00× / 1.50×*) beserta *live preview* rumus pada form tiket | SLA berubah dinamis saat kategori maupun dampak/urgensi diubah (terverifikasi PHPUnit & browser) |
| 2 | Eskalasi SLA belum menaikkan tingkat prioritas tiket yang terlambat | `SlaEscalationService` hanya menandai `is_escalated = true` | Menambahkan promosi otomatis 1 tingkat prioritas (`Low → Medium → High → Critical`) saat melewati SLA + verifikasi Scheduler 5 menit | Tiket terlambat otomatis naik prioritas & tercatat pada audit log |
| 3 | Panel Triase Koordinator kurang informatif (dropdown hanya angka 1–3 tanpa info SLA kategori & live preview), tombol Kunci Tiket tanpa konfirmasi, & pintasan kartu Selesai di Dashboard | Dropdown Triase di `tickets/show.blade.php` hanya menampilkan angka `1/2/3`, tanpa jam SLA kategori & tanpa live preview; form Kunci langsung submit; kartu *Selesai & Arsip* hanya filter `status=locked` | Menambahkan SLA dasar kategori, label `IMPACT_LABELS`/`URGENCY_LABELS`, kotak *live preview* SLA JS di panel Triase, `confirm()` pada form Kunci Tiket, dan pintasan `status=resolved` di Dashboard Koordinator | Commit `6aeead0`; screenshot `revisi-triase-sebelum.png` vs `revisi-triase-sesudah.png`; uji ulang browser (0 error) & 19 PHPUnit lulus |

---

## 4. Logbook Kontribusi (Lampiran A)

| Hari | Nama / NPM | Aktivitas dan Hasil | Bukti / Tautan Commit |
| :-: | :--- | :--- | :--- |
| 1–2 | `[Nama / NPM]` | Analisis masalah manual, validasi asumsi, penyusunan Proposal 1 halaman | `docs/PROPOSAL.md` |
| 3–4 | `[Nama / NPM]` | Perancangan arsitektur MVC/Service, ERD 5 entitas, setup Laravel & migrasi | `database/migrations/` |
| 5–7 | `[Nama / NPM]` | Implementasi RBAC, CRUD Kategori & Tiket, Priority & SLA Escalation Service | `app/Services/`, `app/Policies/` |
| 8–10 | `[Nama / NPM]` | Rancang ulang UI Full-Viewport Bento + Fixed Navbar, integrasi 19 test PHPUnit | `resources/views/`, `tests/` |
| 11–12 | `[Nama / NPM]` | Pengujian langsung dengan ≥ 2 peserta simulasi & pengukuran efektivitas | Tabel Bagian 1 & 2 di atas |
| 13 | `[Nama / NPM]` | Revisi hasil uji pengguna, finalisasi README, screenshot, dan laporan kelompok | Commit revisi & `README.md` |

---

## 5. Template Refleksi Individu (200–300 Kata per Anggota — Lampiran B)

Masing-masing anggota menuliskan refleksi 200–300 kata yang menjawab 5 pertanyaan panduan:
1. Apa asumsi awal Anda sebelum memulai proyek?
2. Bukti nyata apa (dari observasi/pengujian) yang mengubah asumsi tersebut?
3. Keputusan arsitektur atau kode spesifik apa yang Anda kontribusikan?
4. Apa yang diperbaiki setelah pengujian teknis & uji pengguna?
5. Apa yang akan Anda lakukan berbeda pada proyek berikutnya?

### Peer Assessment (Skor 1–4)
| Nama Rekan | Kontribusi (1–4) | Kolaborasi (1–4) | Tanggung Jawab (1–4) | Bukti Singkat |
| :--- | :---: | :---: | :---: | :--- |
| `[Nama Rekan 1]` | `[1-4]` | `[1-4]` | `[1-4]` | `[Contoh: migrasi & service SLA]` |
| `[Nama Rekan 2]` | `[1-4]` | `[1-4]` | `[1-4]` | `[Contoh: blade UI & validasi]` |
