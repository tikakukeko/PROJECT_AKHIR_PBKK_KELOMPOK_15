# Indeks Berkas Pengumpulan & Panduan Demo — Kelompok 15 (PBKK)

Dokumen ini merangkum seluruh berkas wajib pengumpulan **Project Akhir Pemrograman Berbasis Kerangka Kerja (PBKK)** Universitas Bengkulu yang telah digabungkan dalam folder `docs/`, sekaligus panduan rekaman video demo singkat (3–5 menit).

---

## 1. Daftar Lengkap Berkas Pengumpulan di Folder `docs/`

| No | Ketentuan Panduan PBKK (Bagian 6 & Lampiran A–B) | Berkas di Folder `docs/` | Status |
| :-: | :--- | :--- | :--- |
| 1 | **Proposal 1 Halaman** (Lampiran A) | `Proposal_1_Halaman_Kelompok_15.docx` & `PROPOSAL.md` | ✅ Siap kumpul (tepat 1 halaman) |
| 2 | **Laporan Kelompok 5–8 Halaman** | `Laporan_UAS_PBKK_Kelompok_15_8_Halaman.docx` | ✅ Lengkap (termasuk data uji pengguna, efektivitas, & revisi `6aeead0`) |
| 3 | **Lampiran Catatan Uji Pengguna Aktual (Hari 11–12)** | `Catatan_Uji_Pengguna_Kelompok_15.docx` & `Catatan_Uji_Pengguna_Kelompok_15_Dengan_Screenshot.docx` | ✅ Lengkap (hasil uji P1 & P2 + bukti screenshot sebelum–sesudah revisi) |
| 4 | **Logbook Kontribusi & Refleksi Individu (Lampiran A & B)** | `Logbook_dan_Refleksi_Kelompok_15.docx` | ⚠️ Hash commit revisi (`6aeead0`) terisi; lengkapi refleksi pribadi 200–300 kata tiap anggota, *peer assessment*, & link video demo |
| 5 | **Slide Presentasi (Maksimal 8 Slide)** | `Presentasi_Kelompok_15_PBKK.pptx` | ✅ Tepat 8 slide & Slide 7 sudah tersinkron dengan hasil uji pengguna |
| 6 | **Diagram Arsitektur, ERD, Screenshot UI & Bukti PHPUnit** | `screenshots/` (`diagram-arsitektur.png`, `diagram-erd.png`, `bukti-phpunit.png`, & 8 screenshot UI) | ✅ Lengkap & terverifikasi |
| 7 | **Rancangan & Template Pendukung** | `RANCANGAN_PROJECT.md`, `TEMPLATE_UJI_PENGGUNA_DAN_REVISI.md` | ✅ Lengkap |

**Tautan Repositori GitHub:**  
`https://github.com/tikakukeko/PROJECT_AKHIR_PBKK_KELOMPOK_15`

---

## 2. Skrip Rekaman Video Demo Singkat (3–5 Menit — Hari 14)

Untuk melengkapi kolom **Bukti Demo** pada baris Hari 14 di `Logbook_dan_Refleksi_Kelompok_15.docx`, rekam layar (±3–5 menit menggunakan OBS / Windows Game Bar `Win + Alt + R`), lalu unggah ke Google Drive (*Anyone with the link can view*) atau YouTube (*Unlisted*).

### Persiapan Sebelum Merekam
1. Pastikan MySQL aktif dan database bersih dengan data contoh sintetis:
   ```powershell
   cd "D:\SEMESTER 5\UAS PBKK\helpdesk-tiket-layanan"
   php artisan migrate:fresh --seed
   php artisan serve
   ```
2. Buka browser ke `http://127.0.0.1:8000` dan siapkan 1 jendela PowerShell.

### Urutan Adegan Demo (Total ~4 Menit)
1. **0:00 – 0:45 | Pelapor Membuat Tiket (`pelapor1@contoh.local` / `password123`):**
   - Login sebagai Pelapor → klik **Buat Tiket**.
   - Pilih kategori (*Jaringan & Internet* = 8 jam), ubah *Dampak* & *Urgensi* untuk menunjukkan **Live Preview Skor & Batas SLA** yang berubah otomatis → simpan tiket (status **Lapor / `open`**).
2. **0:45 – 1:40 | Koordinator Triase & Penugasan (`koordinator@contoh.local` / `password123`):**
   - Login sebagai Koordinator → tunjukkan **Dashboard Bento (Light/Dark Mode)** & menu **Kategori SLA**.
   - Buka tiket baru → lakukan **Triase Prioritas** dan tugaskan ke **Petugas 1** → simpan (status **Triase Prioritas / `triaged`**).
3. **1:40 – 2:40 | Petugas Menanggapi & Menyelesaikan (`petugas1@contoh.local` / `password123`):**
   - Login sebagai Petugas 1 → buka tiket yang ditugaskan.
   - Kirim **tanggapan publik** (status otomatis menjadi **Ditanggapi / `in_progress`**) + tambahkan **catatan internal** (tersembunyi dari Pelapor).
   - Isi ringkasan solusi → tandai **Selesai (`resolved`)**.
4. **2:40 – 3:25 | Koordinator Mengunci Arsip (`koordinator@contoh.local`):**
   - Login kembali sebagai Koordinator → buka tiket berstatus *Selesai* → klik **Kunci Tiket (`locked`)**.
   - Tunjukkan **Audit Trail (`ticket_logs`)** lengkap dan bukti form balasan terkunci (akses ubah/balas ditolak `HTTP 403`).
5. **3:25 – 4:05 | Bukti Terminal Scheduler & PHPUnit:**
   - Beralih ke PowerShell dan jalankan:
     ```powershell
     php artisan schedule:list; php vendor/bin/phpunit --testdox
     ```
   - Tunjukkan jadwal `*/5 * * * * php artisan tickets:escalate-sla` dan hasil `OK (19 tests, 103 assertions)`.
