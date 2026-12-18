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

### Tabel Hasil Pengujian Pengguna
| Peserta | Peran Simulasi | Berhasil Selesai? (Ya/Tidak) | Total Waktu (Detik) | Jumlah Kesalahan / Kendala | Umpan Balik & Saran Pengguna |
| :--- | :--- | :---: | :---: | :---: | :--- |
| Peserta 1 (`[Inisial]`) | Pelapor & Petugas | `[Ya/Tidak]` | `[... detik]` | `[... kesalahan]` | `[Catat temuan nyata]` |
| Peserta 2 (`[Inisial]`) | Koordinator | `[Ya/Tidak]` | `[... detik]` | `[... kesalahan]` | `[Catat temuan nyata]` |

---

## 2. Pengukuran Efektivitas (*Before* Manual vs *After* Aplikasi Helpdesk)

| Indikator | Sebelum (Proses Manual: Chat/Spreadsheet) | Sesudah (Aplikasi Helpdesk) | Perubahan / Peningkatan |
| :--- | :---: | :---: | :--- |
| **Tingkat Keberhasilan Tugas (%)** *(Wajib)* | `[mis. 60%]` | `[mis. 100%]` | `[+40%]` |
| **Rata-rata Waktu Penyelesaian Alur (Detik)** *(Indikator Tambahan 1)* | `[mis. 320 detik]` | `[mis. 115 detik]` | `[-64% lebih cepat]` |
| **Jumlah Kesalahan Penentuan Prioritas/SLA** *(Indikator Tambahan 2)* | `[mis. 3 kesalahan]` | `[0 kesalahan]` | `[Tereliminasi oleh rumus otomatis]` |

**Keterbatasan Pengukuran (Wajib Dicantumkan di Laporan):**
- Jumlah partisipan uji terbatas (simulasi skala kecil ≥ 2 orang) sehingga belum merepresentasikan populasi pengguna penuh secara statistik.
- Pengujian dilakukan pada lingkungan lokal (*localhost*) dengan skenario dan data sintetis, bukan beban operasional jaringan kampus yang sebenarnya.

---

## 3. Dokumentasi Revisi Berdasarkan Temuan Pengujian (Minimal 1 Revisi Berbukti)

| No | Temuan Saat Uji / Evaluasi | Kondisi Sebelum Revisi | Perbaikan yang Dilakukan | Kondisi Sesudah Revisi & Bukti Commit |
| :-: | :--- | :--- | :--- | :--- |
| 1 | Kolom `default_sla_hours` pada kategori sebelumnya belum memengaruhi batas SLA tiket | `PriorityCalculatorService` hanya memakai angka statis berdasarkan level prioritas | Mengintegrasikan `default_sla_hours` kategori × faktor prioritas (*0.25× / 0.50× / 1.00× / 1.50×*) beserta *live preview* rumus pada form tiket | SLA berubah dinamis saat kategori maupun dampak/urgensi diubah (terverifikasi PHPUnit & browser) |
| 2 | Eskalasi SLA belum menaikkan tingkat prioritas tiket yang terlambat | `SlaEscalationService` hanya menandai `is_escalated = true` | Menambahkan promosi otomatis 1 tingkat prioritas (`Low → Medium → High → Critical`) saat melewati SLA + verifikasi Scheduler 5 menit | Tiket terlambat otomatis naik prioritas & tercatat pada audit log |
| 3 | `[Tambahkan temuan langsung dari uji 2 peserta Anda di sini]` | `[Kondisi awal]` | `[Perubahan UI/validasi/alur]` | `[Bukti commit & screenshot setelah revisi]` |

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
