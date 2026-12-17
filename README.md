# Sistem Informasi Manajemen Organisasi dan Kesekretariatan Berbasis Web pada PC PMII Wonosobo

Aplikasi web administrasi organisasi dan kesekretariatan terintegrasi untuk **Pengurus Cabang Pergerakan Mahasiswa Islam Indonesia (PC PMII) Kabupaten Wonosobo** berbasis Laravel 12, PHP 8.2, MySQL (XAMPP), Tailwind CSS v4, Chart.js, dan DomPDF.

## Kategori Pengguna (2 Aktor)

1. **Pengunjung / Publik (Guest)** — Kader PMII dan masyarakat umum tanpa login. Hanya dapat melihat Beranda, Profil Organisasi, Struktur Kepengurusan, Berita & Kegiatan, Agenda Event, dan Kontak.
2. **Administrator** — Pengurus harian PC PMII Wonosobo (Ketua, Sekretaris, Bendahara) menggunakan satu kategori role (`administrator`) dengan hak akses penuh untuk mengelola seluruh modul dashboard.

## Modul & Fitur Utama

- **Halaman Publik Dinamis**: Beranda, Profil Organisasi (Sejarah, Visi, Misi, Tujuan), Struktur Kepengurusan per periode, Berita & Detail Berita, Agenda Event, serta Kontak & Media Sosial.
- **Autentikasi & Keamanan**: Login menggunakan username atau email, password hashing (`Bcrypt`), proteksi CSRF, validasi form & file upload, serta middleware `EnsureAdministrator` (`admin`) yang memblokir akses non-administrator dan guest.
- **Dashboard Administrator**: Metrik real-time dari database (Total Kader, Surat Masuk, Surat Keluar, Pemasukan, Pengeluaran, Saldo Organisasi, Jumlah Berita, Jumlah Event), grafik keuangan 6 bulan terakhir, aktivitas terbaru, agenda mendatang, serta ringkasan sebaran komisariat & jenjang kaderisasi.
- **Database Kader**: CRUD kader lengkap dengan pencarian, filter Komisariat/Fakultas/Jenjang, halaman detail profil kader, serta riwayat kaderisasi formal (**MAPABA, PKD, PKL**).
- **Struktur Organisasi**: CRUD susunan pengurus (terhubung opsional ke data kader), jabatan, bidang, periode, urutan tampil, dan foto pengurus.
- **Kesekretariatan & E-Arsip**: Pengelolaan surat masuk & surat keluar, upload/validasi dokumen PDF terorganisasi per jenis/tahun/bulan, pencarian, filter tanggal, serta download dokumen.
- **Generator Surat Otomatis**: Template resmi PMII (*Surat Undangan, Surat Permohonan, Surat Mandat, Surat Pemberitahuan*), live preview berkop PC PMII Wonosobo, cetak browser, download PDF (DomPDF), dan opsi arsip otomatis ke Surat Keluar.
- **Pengelolaan Keuangan (Buku Kas)**: Input pemasukan (debit) dan pengeluaran (kredit), perhitungan saldo otomatis (`Saldo = Total Pemasukan - Total Pengeluaran`), pencarian, filter tanggal, grafik bulanan/tahunan, serta cetak laporan keuangan PDF.
- **Publikasi Berita & Event + Pengaturan Website**: CRUD berita (draft/published) dan agenda event dengan upload gambar, serta pengaturan profil, visi-misi, kontak, logo, dan penandatangan surat.

## Akun Administrator Default (Hasil Seeder)

Ketiga pengurus harian berikut menggunakan role tunggal `administrator`:

| Jabatan | Username | Email | Password |
| :--- | :--- | :--- | :--- |
| Ketua PC PMII Wonosobo | `admin` | `admin@pmiiwonosobo.or.id` | `password123` |
| Sekretaris PC PMII Wonosobo | `sekretaris` | `sekretaris@pmiiwonosobo.or.id` | `password123` |
| Bendahara PC PMII Wonosobo | `bendahara` | `bendahara@pmiiwonosobo.or.id` | `password123` |

## Petunjuk Instalasi & Menjalankan Secara Lokal (XAMPP)

1. **Jalankan MySQL pada XAMPP Control Panel**
   - Buka **XAMPP Control Panel** lalu klik **Start** pada modul **MySQL** (dan **Apache** bila ingin menggunakan phpMyAdmin).
   - Pastikan database bernama `pc_pmii_wonosobo` sudah tersedia (bisa dibuat via phpMyAdmin atau perintah SQL `CREATE DATABASE IF NOT EXISTS pc_pmii_wonosobo;`).

2. **Konfigurasi Environment (`.env`)**
   Pastikan konfigurasi database di `.env` mengarah ke MySQL XAMPP:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=pc_pmii_wonosobo
   DB_USERNAME=root
   DB_PASSWORD=
   ```

3. **Instalasi Dependency & Build (Jika Memindahkan ke Komputer Baru)**
   ```powershell
   composer install
   npm install
   npm run build
   php artisan key:generate
   php artisan storage:link
   ```

4. **Migrasi Database & Data Awal (Seeder)**
   ```powershell
   php artisan migrate:fresh --seed
   ```

5. **Menjalankan Aplikasi**
   Jalankan server lokal Laravel:
   ```powershell
   php artisan serve
   ```
   Lalu buka browser dan akses:
   - Halaman Publik: `http://127.0.0.1:8000`
   - Login Administrator: `http://127.0.0.1:8000/login`

## Pengujian Sistem (Black Box Testing)

Jalankan pengujian otomatis dengan perintah:
```powershell
php artisan test
```
Suite pengujian mencakup seluruh skenario Black Box pada `tests/Feature/BlackBoxSystemTest.php`:
- Hak akses Guest vs Administrator (termasuk penolakan user non-admin).
- Login dengan username/email, validasi gagal, dan logout.
- CRUD Database Kader, pencarian, filter komisariat/fakultas, dan riwayat MAPABA/PKD/PKL.
- CRUD Struktur Organisasi dan tampilan halaman publik.
- Upload PDF, validasi format, pencarian, filter tanggal, dan download E-Arsip.
- Generator Surat Otomatis (4 template), preview, cetak PDF, dan arsip otomatis.
- Pencatatan Keuangan, perhitungan saldo otomatis, laporan bulanan/tahunan, dan export PDF.
- Publikasi Berita & Event serta pembaruan Pengaturan Website.
