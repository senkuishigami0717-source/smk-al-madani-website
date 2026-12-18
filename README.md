# SMK Al-Madani Garut — Website & Dashboard (Laravel)

Aplikasi hasil migrasi dari website statis `website-smk.zip` (HTML/CSS/JS + `api.php` + MySQL) ke **Laravel 12 + Tailwind CSS v4 + Vite**. Tampilan publik dan dashboard dipertahankan sama seperti versi aslinya, tetapi data kini dirender server-side, tersimpan di MySQL, dan dilindungi autentikasi/otorisasi.

> - Panduan presentasi untuk guru: [`docs/PANDUAN-WEBSITE-UNTUK-GURU.md`](docs/PANDUAN-WEBSITE-UNTUK-GURU.md)
> - Penjelasan teknis (framework, database, contoh kode): [`docs/PENJELASAN-TEKNIS-WEBSITE.md`](docs/PENJELASAN-TEKNIS-WEBSITE.md)
> - Ringkasan teknis 1 halaman: [`docs/CHEAT-SHEET-TEKNIS.md`](docs/CHEAT-SHEET-TEKNIS.md)

## Demo Online

- URL: <http://smkalmadanigarut.great-site.net>
- Hosting: InfinityFree (PHP 8.4, MySQL/MariaDB)
- Status: HTTP sudah aktif. HTTPS menunggu pemasangan sertifikat SSL gratis dari panel hosting.

## Fitur

- **Website publik**: beranda (banner hero bergiliran menampilkan seluruh foto unggahan dari menu Galeri dan galeri foto ekskul; otomatis memakai gambar bawaan jika belum ada unggahan), tentang, program keahlian, berita (filter + pencarian + detail), galeri (filter + lightbox), ekstrakurikuler (detail lengkap: tentang, kegiatan rutin, prestasi, manfaat, info pembina/jadwal/status pendaftaran, galeri foto + lightbox), kontak (form tersimpan ke DB), dark mode, dan responsif.
- **Dashboard Admin** (`/admin`): statistik, berita, galeri, **akun ekstrakurikuler (admin membuat akun pengelola per ekskul; seluruh konten ekskul—identitas, info pendaftaran, kegiatan rutin, prestasi, manfaat, foto/logo, dan galeri foto—diubah sendiri oleh pengelola lewat panel ekskul)**, **program keahlian/jurusan (tambah, ubah, hapus, upload logo & foto hero)**, **testimoni alumni (tambah, ubah, hapus, upload foto, atur urutan & status tampil)**, **halaman Tentang Kami (teks, foto, foto sambutan kepala sekolah, visi & misi, sejarah, fasilitas, struktur organisasi)**, **jadwal pelajaran (tambah, ubah, hapus per guru)**, guru & staf, data siswa, pengguna, pesan kontak, reset data. Tersedia menu **Lihat Website** di sidebar untuk melihat halaman publik tanpa logout, dan tombol **Dashboard** di navbar publik saat sudah login.
- **Dashboard Guru** (`/guru`): input nilai, absensi, jadwal mengajar sendiri, data siswa, pengumuman.
- **Dashboard Kepala Sekolah** (`/kepsek`): laporan akademik, monitoring guru/siswa, jadwal seluruh guru, approval berita, berita, pengumuman.
- **Dashboard Ekskul** (`/panel-ekskul`): satu akun untuk satu ekskul. Pengelola mengubah nama, kategori, deskripsi, pembina, jadwal, status pendaftaran, link pendaftaran, kegiatan rutin, prestasi, manfaat, foto/logo, serta mengelola **Galeri Foto** (unggah banyak foto sekaligus, ubah keterangan, hapus) yang tampil dengan lightbox di halaman publik. Foto galeri pertama otomatis menjadi latar banner halaman ekskul dan thumbnail foto tampil di banner; logo berlatar gelap (mis. JPG hitam) otomatis ditampilkan pada kartu gelap agar rapi. Tersedia menu Lihat Website dan Profil Saya.
- **Profil semua role** (`/profil`): ubah nama, email, jabatan, foto profil, dan password; foto dikompres otomatis. Bisa dibuka dari avatar di header dashboard atau tombol **Profil** di navbar publik. Semua kolom password memiliki tombol **tampilkan/sembunyikan password** (ikon mata).
- **Ikon konsisten**: seluruh ikon UI memakai **Font Awesome 6**, tanpa emoji.
- **Keamanan**: password ter-hash (bcrypt), CSRF, validasi server-side, rate limit login, middleware role, sanitasi HTML konten berita, upload gambar divalidasi + dikompresi (GD), security headers + HSTS saat HTTPS.
- **SEO/berbagi**: slug ramah untuk berita/ekskul/jurusan, redirect 301 dari URL `.html` lama, canonical, meta description, Open Graph/Twitter Card + gambar 1200×630, JSON-LD `School` & `NewsArticle`, `sitemap.xml` dinamis, `robots.txt` dinamis.
- **Kesiapan produksi**: halaman error khusus (403/404/419/500/503), favicon & ikon PWA, manifest, skip-link aksesibilitas, kompresi + cache aset di `.htaccess`.

## Kanal Resmi & Identitas

Semua tautan sosial, alamat, telepon, dan WhatsApp diatur di **`config/site.php`** — tidak perlu menyentuh Blade.

```php
'socials' => [
    'facebook'  => 'https://www.facebook.com/1621897138058732',
    'instagram' => 'https://www.instagram.com/smkalmadanigarut',
    'tiktok'    => 'https://www.tiktok.com/@smkalmadanigarut',
    'youtube'   => 'https://www.youtube.com/@smkalmadanigarut5175',
],
```

Ikon di footer dan kartu "Ikuti Kami" pada halaman kontak dibuat otomatis dari daftar tersebut. Kanal yang bernilai `null` atau `#` otomatis disembunyikan, jadi tidak ada link mati di website.

Status tautan saat ini:

| Kanal | URL | Catatan |
| --- | --- | --- |
| Instagram | `instagram.com/smkalmadanigarut` | aktif |
| YouTube | `youtube.com/@smkalmadanigarut5175` | aktif |
| Facebook | `facebook.com/1621897138058732` | halaman lama — mohon dicek |
| TikTok | `tiktok.com/@smkalmadanigarut` | aktif - mohon dicek |

## Yang Perlu Dilengkapi Sebelum Go-Live

1. Ganti password 5 akun demo dan hapus akun yang tidak dipakai.
2. Ganti data contoh (statistik, berita, galeri, guru) dengan data asli sekolah.
3. Cek URL TikTok (`tiktok.com/@smkalmadanigarut`) dan Facebook di `config/site.php`.
4. Set `APP_URL`, `APP_ENV=production`, `APP_DEBUG=false`, `APP_FORCE_HTTPS=true` di `.env` hosting.
5. Aktifkan HTTPS, lalu daftarkan website di **Google Search Console** (verifikasi domain) dan submit `https://domain/sitemap.xml`.
6. Opsional: pasang Google Analytics/Matomo bila ingin statistik pengunjung — saat ini belum ada tracking apa pun.
7. Backup rutin: database + folder `public/uploads/`.

## Stack

- PHP 8.2+, Laravel 12
- MySQL (database: `smk_al_madani_laravel`)
- Tailwind CSS v4 + Vite 7
- Font Awesome 6 (CDN)

## Setup

```bash
cd smk-al-madani
composer install
cp .env.example .env
php artisan key:generate

# sesuaikan kredensial DB di .env, lalu:
php -d extension=pdo_mysql artisan migrate:fresh --seed

npm install
npm run build
```

### Menjalankan website tanpa OpenCode (Windows)

Cara termudah: klik dua kali **`jalankan-website.bat`** di folder proyek, atau shortcut **Website SMK Al-Madani** di Desktop.

Skrip tersebut otomatis:

1. menyalakan server lokal di `http://127.0.0.1:8000`,
2. membuka browser,
3. memastikan service MySQL/MariaDB (`mysql`) sudah berjalan — service ini otomatis menyala saat Windows dinyalakan.

**Jangan tutup jendela hitam** selama website dipakai. Tekan `Ctrl+C` atau tutup jendela untuk mematikan website. Data dan file tetap tersimpan meskipun server dimatikan.

Menjalankan manual lewat PowerShell (dari folder proyek):

```powershell
cd smk-al-madani\public
php -S 127.0.0.1:8000 ..\vendor\laravel\framework\src\Illuminate\Foundation\resources\server.php
```

Buka `http://127.0.0.1:8000`. Jika `pdo_mysql` belum dimuat, tambahkan `-d extension=pdo_mysql` setelah `php`.

### Akun demo (hasil seeder)

| Role | Email | Password |
| --- | --- | --- |
| Admin | `admin@smkalmadani.sch.id` | `admin123` |
| Guru | `guru@smkalmadani.sch.id` | `guru123` |
| Kepala Sekolah | `kepsek@smkalmadani.sch.id` | `kepsek123` |
| Pengguna | `user@email.com` | `user123` |
| Pengelola Ekskul (English Club) | `ekskul@smkalmadani.sch.id` | `ekskul123` |

> Ganti password akun demo sebelum dipakai di lingkungan produksi.

## Struktur Penting

```
app/
  Http/Controllers/PublicController.php   # halaman publik
  Http/Controllers/ProfileController.php  # profil semua role
  Http/Controllers/Admin|Guru|Kepsek|Ekskul/ # controller per role
  Http/Middleware/EnsureRole.php          # middleware role
  Models/                                 # Berita, Galeri, Ekskul, EkskulFoto, Guru, Siswa, Nilai, Absensi, Pesan, Statistik, User
  Services/ImageService.php               # upload + kompresi gambar
  Support/Html.php, DateInput.php         # sanitasi HTML & parsing tanggal Indonesia
resources/
  css/site.css, dashboard.css             # entry Tailwind (import CSS asli)
  css/site-original.css, dashboard-original.css
  js/site.js, dashboard.js                # progressive enhancement
  js/password-toggle.js                   # tombol tampilkan/sembunyikan password
  views/layouts/site.blade.php            # layout publik
  views/layouts/dashboard.blade.php       # layout dashboard (menu per role)
  views/profile/edit.blade.php            # form profil bersama
routes/web.php                            # seluruh rute publik, auth, dan dashboard
database/migrations, database/seeders
```

- Bundle publik dan dashboard dipisah (`site.*` dan `dashboard.*`) agar halaman publik tidak memuat aset dashboard.
- URL lama seperti `/index.html`, `/berita.html`, `/admin-dashboard.html` dialihkan permanen (301) ke rute baru.
- Konten berita disanitasi dengan whitelist tag sebelum disimpan.
- Foto profil dan gambar konten disimpan di `public/uploads/` (bukan `storage/`), sehingga tidak memerlukan `php artisan storage:link` dan tetap bisa ditulis pada shared hosting.

## Database untuk Hosting

Aplikasi ini memakai **MySQL**, dan untuk hosting gunakan **MySQL 8.0+** atau **MariaDB 10.4+**. Ini pilihan yang paling cocok karena:

- Seluruh migrasi, query agregat (`AVG`, `SUM`), `JSON`, dan `ENUM` sudah berjalan di MySQL.
- Hampir semua shared hosting/cPanel/Plesk menyediakan MySQL/MariaDB + phpMyAdmin.
- Driver `pdo_mysql` umumnya sudah aktif; cukup pastikan ekstensi `pdo_mysql` dan `gd` aktif di PHP hosting.

Langkah membuat database di hosting:

1. Buat database baru, misalnya `smk_al_madani`.
2. Buat user database khusus (jangan memakai `root`) dan beri hak penuh hanya ke database tersebut.
3. Catat host (biasanya `localhost`), nama database, username, dan password untuk diisi ke `.env`.
4. Impor struktur dan data dengan `php artisan migrate --force` (bukan `migrate:fresh`).

Jika hosting tidak menyediakan SSH/Composer/Artisan (hanya cPanel + phpMyAdmin), ekspor database dari komputer lokal lalu impor ke database hosting:

```bash
mysqldump -u root smk_al_madani_laravel > smk_al_madani.sql
```

Setelah itu cukup unggah aplikasi + `public/build`, isi `.env`, dan impor `smk_al_madani.sql` melalui phpMyAdmin. Isi `APP_KEY` produksi dengan nilai baru dari `php artisan key:generate --show` (jalankan di lokal), lalu kosongkan tabel `sessions` dan `cache` hasil impor agar tidak membawa sesi lokal.

> SQLite tetap bisa dipakai untuk pengembangan lokal, tetapi tidak disarankan untuk hosting produksi karena keterbatasan konkurensi dan backup.

## Deploy ke Hosting

Template konfigurasi produksi tersedia di `.env.production.example`.

```bash
# 1. Siapkan aplikasi (di server atau upload hasil build)
composer install --no-dev --optimize-autoloader

# 2. Buat .env produksi
cp .env.production.example .env
php artisan key:generate

# 3. Isi DB_*, APP_URL, dan APP_KEY di .env, lalu:
php artisan migrate --force

# 4. Build aset (bisa juga dijalankan lokal lalu upload folder public/build)
npm ci
npm run build

# 5. Cache konfigurasi, rute, dan view
php artisan optimize
```

Checklist hosting:

- **Document root** harus mengarah ke folder `public/`, bukan root proyek. Jika hosting tidak mengizinkan, file `.htaccess` di root proyek sudah disiapkan untuk meneruskan semua permintaan ke `public/` sekaligus memblokir akses langsung ke `.env`, `storage/`, `vendor/`, dan folder internal lainnya.
- **Nginx**: arahkan `root` ke `public/` lalu gunakan `try_files $uri $uri/ /index.php?$query_string;` pada blok `location /`. Tambahkan `location ~* ^/uploads/.*\.php$ { deny all; }` agar folder upload tidak bisa mengeksekusi skrip.
- Folder `public/uploads/` sudah memiliki `.htaccess` yang menolak file skrip (PHP/CGI) dan mematikan directory listing.
- **PHP**: aktifkan ekstensi `pdo_mysql`, `gd`, `mbstring`, `openssl`, `fileinfo`, `ctype`, `json`, dan `tokenizer` (standar Laravel).
- Set `APP_ENV=production`, `APP_DEBUG=false`, dan `APP_URL=https://domain-anda`.
- Aktifkan HTTPS (Let's Encrypt/cPanel AutoSSL), lalu set `APP_FORCE_HTTPS=true` dan `SESSION_SECURE_COOKIE=true`. Middleware akan mengirim HSTS saat koneksi HTTPS.
- Pastikan folder `storage/` dan `bootstrap/cache/` dapat ditulis web server (`755`/`775` sesuai hosting).
- Pastikan `public/uploads/` dapat ditulis karena foto berita, galeri, dan avatar disimpan di sana.
- Ganti password seluruh akun demo sebelum website dibuka untuk publik.
- Jangan pernah menjalankan `php artisan migrate:fresh` atau `db:seed` di produksi.
- Setelah mengubah `.env` di server, jalankan `php artisan optimize:clear` lalu `php artisan optimize`.
- Backup rutin: database MySQL + folder `public/uploads/`.
- Tidak perlu queue worker; `QUEUE_CONNECTION=sync` dan email kontak disimpan ke database.

## Perintah Berguna

```bash
php artisan route:list                 # daftar rute
php artisan view:cache                 # kompilasi Blade
php artisan optimize                   # cache config + route + view (produksi)
php artisan optimize:clear             # bersihkan cache setelah ubah .env
php artisan migrate --force            # migrasi di produksi
php artisan migrate:fresh --seed       # reset DB + data contoh (HANYA lokal)
npm run build                          # build aset produksi
```

## Catatan

- Database lama `smk_al_madani` tidak disentuh; aplikasi ini memakai `smk_al_madani_laravel` secara lokal.
- Data contoh: 3 berita, 7 galeri, 9 ekskul, 6 guru, 5 siswa, 3 nilai, 5 absensi, 1 pesan.
- Semua role (admin, guru, kepsek, pengguna) dapat membuka `/profil` untuk mengubah data diri, foto, dan password.
