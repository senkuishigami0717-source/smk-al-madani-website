# Penjelasan Teknis Website SMK Al-Madani Garut

Dokumen ini menjelaskan **seluruh elemen teknis** website: framework, bahasa pemrograman, database, arsitektur, contoh kode, keamanan, dan kemungkinan pertanyaan yang muncul.

---

## 1. Jawaban singkat (10 detik)

> “Website ini dibuat dengan **Laravel 12**, bahasa **PHP 8.2**, database **MySQL/MariaDB** (MariaDB 10.4), tampilan memakai **Blade + Tailwind CSS v4**, aset dibangun dengan **Vite**, dan ikon memakai **Font Awesome 6**. Ini aplikasi web server-side, **bukan** Next.js/React.”

---

## 2. Identitas teknis

| Elemen | Nilai |
|---|---|
| Nama aplikasi | Website & Dashboard SMK Al-Madani Garut |
| Jenis aplikasi | Web monolitik server-side (server-rendered) |
| Bahasa pemrograman | PHP **8.2.29** |
| Framework utama | **Laravel 12.72.0** |
| Database | **MariaDB 10.4.32** (protokol MySQL) |
| Nama database | `smk_al_madani_laravel` |
| Mesin tabel | InnoDB |
| Charset / collation | `utf8mb4` / `utf8mb4_unicode_ci` |
| ORM | Eloquent (bawaan Laravel) |
| Template engine | Blade (bawaan Laravel) |
| CSS | Tailwind CSS **4.3.5** + CSS desain asli |
| Build tool | Vite **7.3.8** + `laravel-vite-plugin` 2.1.0 |
| JavaScript | Vanilla JS (ES6), tanpa React/Vue/jQuery |
| Ikon | Font Awesome **6.5.1** (CDN) |
| Autentikasi | Session guard + Eloquent provider (custom, bukan Breeze/Jetstream) |
| Cache & session (lokal) | File |
| Cache & session (produksi) | Database (tabel `cache`, `sessions`) |
| Pengolah gambar | Ekstensi PHP **GD** |
| Peta | Google Maps embed |
| Testing | PHPUnit 11 / `php artisan test` |
| Node.js (hanya untuk build aset) | 24.21.0 |

---

## 3. Arsitektur: MVC

Laravel memakai pola **MVC (Model–View–Controller)**.

```
Browser
   │
   ▼
public/index.php  (titik masuk)
   │
   ▼
routes/web.php  (daftar URL)
   │
   ▼
Middleware  (auth, role, security headers)
   │
   ▼
Controller  (logika halaman)
   │
   ├──► Model (Eloquent) ──► Database MariaDB
   │
   ▼
Blade View + Tailwind  (tampilan HTML)
   │
   ▼
HTML dikirim ke browser
```

### Penjelasan tiap bagian

| Bagian | Tugas | Contoh di proyek |
|---|---|---|
| **Route** | Menentukan URL mana menjalankan kode apa | `routes/web.php` |
| **Middleware** | Menyaring request: harus login? role-nya siapa? | `EnsureRole.php`, `SecurityHeaders.php` |
| **Controller** | Mengambil data, memvalidasi input, memilih view | `PublicController`, `Admin\BeritaController` |
| **Model** | Mewakili tabel dan relasi database | `Berita`, `Siswa`, `Nilai` |
| **View** | Tampilan HTML | `resources/views/public/*.blade.php` |
| **Migration** | Riwayat pembuatan/perubahan tabel | `database/migrations/*.php` |
| **Seeder** | Data awal/contoh | `database/seeders/*.php` |

---

## 4. Struktur folder penting

| Folder/file | Isi |
|---|---|
| `app/Http/Controllers/` | 35 controller: publik, admin, guru, kepsek, ekskul, auth, profil |
| `app/Models/` | 15 model: Berita, Galeri, Ekskul, EkskulFoto, Jurusan, Guru, Siswa, Nilai, Absensi, Jadwal, Pesan, Statistik, Testimoni, Tentang, User |
| `app/Http/Middleware/` | `EnsureRole` (hak akses) dan `SecurityHeaders` |
| `app/Services/ImageService.php` | Upload + kompresi gambar |
| `app/Traits/` | `HasSlug` (slug otomatis), `ClearsPublicCache` (hapus cache) |
| `app/Support/` | `Html` (sanitasi HTML), `DateInput` (parsing tanggal Indonesia) |
| `resources/views/` | 58 file Blade |
| `resources/css/` | `site.css`, `dashboard.css`, CSS asli |
| `resources/js/` | `site.js`, `dashboard.js` (vanilla JS) |
| `routes/web.php` | 114 rute |
| `database/migrations/` | 17 migration |
| `database/seeders/` | 12 seeder |
| `public/` | Document root: `index.php`, aset build, gambar, upload |
| `public/uploads/` | Foto berita, galeri, avatar, testimoni, tentang |
| `config/site.php` | Identitas sekolah, kontak, sosial media |
| `.env` | Kredensial & konfigurasi lingkungan (tidak untuk dibagikan) |

---

## 5. Database

### 5.1 Informasi umum

- **Jenis:** MySQL/MariaDB. Server yang dipakai: **MariaDB 10.4.32**.
- **Nama database:** `smk_al_madani_laravel`.
- **Engine:** InnoDB (mendukung transaksi & foreign key).
- **Charset:** `utf8mb4` (mendukung emoji dan karakter Indonesia).
- **Jumlah tabel:** 23 tabel (termasuk tabel bawaan Laravel).

### 5.2 Daftar tabel

| Kelompok | Tabel | Isi |
|---|---|---|
| Pengguna | `users` | Akun admin, guru, kepsek, pengguna, dan pengelola ekskul (kolom `ekskul_id` menautkan akun ke satu ekskul) |
| Pengguna | `password_reset_tokens`, `sessions` | Reset password & sesi login |
| Konten | `beritas` | Berita & pengumuman |
| Konten | `galeris` | Foto galeri |
| Konten | `ekskuls` | Ekstrakurikuler (identitas, pembina, jadwal, status & link pendaftaran, kegiatan rutin, prestasi, manfaat) |
| Konten | `ekskul_fotos` | Galeri foto kegiatan tiap ekskul (foto, keterangan, urutan) |
| Konten | `jurusans` | Program keahlian (MPLB, PPLG, PH) |
| Konten | `testimonis` | Testimoni alumni |
| Konten | `tentangs` | Isi halaman Tentang Kami dan foto sambutan kepala sekolah di beranda |
| Konten | `statistiks` | Angka statistik beranda |
| Akademik | `siswas` | Data siswa |
| Akademik | `gurus` | Guru & staf |
| Akademik | `nilais` | Nilai tugas, UTS, UAS |
| Akademik | `absensis` | Kehadiran siswa |
| Akademik | `jadwals` | Jadwal mengajar per guru |
| Komunikasi | `pesans` | Pesan dari formulir kontak |
| Framework | `migrations`, `cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs` | Bawaan Laravel |

### 5.3 Relasi utama

| Relasi | Keterangan |
|---|---|
| `nilais.siswa_id` → `siswas.id` | Satu nilai milik satu siswa |
| `absensis.siswa_id` → `siswas.id` | Satu absensi milik satu siswa |
| `nilais.guru_email` → `users.email` | Penanda guru penginput (relasi logis) |
| `absensis.guru_email` → `users.email` | Penanda guru pencatat (relasi logis) |
| `jadwals.guru_email` → `users.email` | Jadwal milik guru tertentu |
| `siswas.jurusan` → `jurusans.nama` | Relasi logis berdasarkan nama jurusan |
| `users.ekskul_id` → `ekskuls.id` | Satu akun pengelola terhubung ke satu ekskul |
| `ekskul_fotos.ekskul_id` → `ekskuls.id` | Satu ekskul punya banyak foto galeri (hapus ekskul = foto ikut terhapus) |
| `users.role` | Menentukan peran: `admin`, `guru`, `kepsek`, `pengguna`, `ekskul` |

### 5.4 Contoh isi database saat ini

| Tabel | Jumlah baris |
|---|---|
| `users` | 5 |
| `beritas` | 3 |
| `galeris` | 7 |
| `ekskuls` | 9 |
| `ekskul_fotos` | 0 |
| `jurusans` | 3 |
| `siswas` | 5 |
| `gurus` | 6 |
| `nilais` | 3 |
| `absensis` | 5 |
| `testimonis` | 3 |
| `tentangs` | 1 |
| `statistiks` | 1 |
| `pesans` | 1 |
| `jadwals` | 6 |

### 5.5 Contoh query SQL

**Ambil 3 berita terbaru yang sudah terbit:**

```sql
SELECT judul, slug, tanggal
FROM beritas
WHERE status = 'published'
ORDER BY tanggal DESC
LIMIT 3;
```

**Hitung rata-rata nilai:**

```sql
SELECT ROUND(AVG((tugas + uts + uas) / 3)) AS rata_rata
FROM nilais;
```

**Gabungkan nilai dengan data siswa:**

```sql
SELECT s.nama, s.kelas, n.mapel, n.tugas, n.uts, n.uas
FROM nilais n
JOIN siswas s ON s.id = n.siswa_id
ORDER BY s.kelas, s.nama;
```

**Rekap absensi hari ini:**

```sql
SELECT s.nama, a.tanggal, a.status
FROM absensis a
JOIN siswas s ON s.id = a.siswa_id
WHERE a.tanggal = CURDATE();
```

### 5.6 Contoh query Eloquent (yang dipakai di kode)

```php
// 9 berita terbaru, dibagi per halaman
$berita = Berita::query()
    ->published()
    ->latest('tanggal')
    ->paginate(9);

// Rata-rata nilai seluruh sekolah
$rata = Nilai::query()
    ->avg(DB::raw('(tugas + uts + uas) / 3'));

// Siswa tertentu
$siswa = Siswa::query()
    ->where('kelas', 'XI PPLG 1')
    ->orderBy('nama')
    ->get();
```

### 5.7 Migration dan seeder

- **Migration** adalah file riwayat perubahan struktur database. Contoh: `2026_11_17_000002_create_beritas_table.php`.
- Perintah menjalankan: `php artisan migrate`.
- **Seeder** mengisi data awal/contoh, dijalankan dengan `php artisan db:seed`.
- Keuntungan migration: struktur database bisa dibuat ulang di komputer/hosting lain tanpa impor manual.

---

## 6. Contoh kode per lapisan

### 6.1 Route

```php
Route::get('/berita/{slug}', [PublicController::class, 'beritaShow'])
    ->name('berita.show');
```

Artinya: URL `/berita/...` ditangani oleh method `beritaShow` di `PublicController`.

### 6.2 Controller

```php
public function beritaShow(string $slug): View
{
    $berita = Berita::query()
        ->published()
        ->where('slug', $slug)
        ->firstOrFail();

    $lainnya = Berita::query()
        ->published()
        ->whereKeyNot($berita->id)
        ->orderByDesc('tanggal')
        ->take(3)
        ->get();

    return view('public.berita.show', compact('berita', 'lainnya'));
}
```

### 6.3 Model

```php
class Berita extends Model
{
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published');
    }
}
```

### 6.4 Migration

```php
Schema::create('beritas', function (Blueprint $table) {
    $table->id();
    $table->string('judul', 255);
    $table->string('slug', 280)->unique();
    $table->string('kategori', 50)->default('PENGUMUMAN')->index();
    $table->date('tanggal');
    $table->text('ringkasan')->nullable();
    $table->string('gambar')->nullable();
    $table->longText('konten')->nullable();
    $table->enum('status', ['draft', 'published'])->default('published')->index();
    $table->string('penulis', 150)->nullable();
    $table->unsignedInteger('views')->default(0);
    $table->timestamps();

    $table->index(['status', 'tanggal']);
});
```

### 6.5 Blade (tampilan)

```blade
@foreach ($berita as $item)
    <article class="berita-card">
        <h3>{{ $item->judul }}</h3>
        <p>{{ $item->ringkasan }}</p>
        <a href="{{ route('berita.show', $item->slug) }}">Baca selengkapnya</a>
    </article>
@endforeach
```

`{{ }}` otomatis meng-escape HTML agar aman dari XSS.

### 6.6 Validasi form

```php
$data = $request->validate([
    'nama'  => ['required', 'string', 'max:150'],
    'email' => ['required', 'email', 'max:100'],
    'pesan' => ['required', 'string', 'max:5000'],
]);
```

### 6.7 Middleware role

```php
Route::prefix('admin')
    ->middleware(['auth', 'role:admin'])
    ->group(function () {
        Route::get('/', [Admin\DashboardController::class, 'index']);
    });
```

Jika guru membuka `/admin`, middleware menolak dengan **403 Forbidden**.

---

## 7. Elemen frontend

| Elemen | Keterangan |
|---|---|
| **Blade** | Template engine Laravel: `@extends`, `@section`, `@foreach`, `{{ }}` |
| **Tailwind CSS v4** | Utility CSS untuk layout dan komponen; desain asli tetap dipertahankan di `site-original.css` |
| **Vite** | Menggabungkan & mengecilkan CSS/JS, menghasilkan file ber-hash di `public/build` |
| **Vanilla JS** | Menu mobile, dark mode, lightbox galeri, animasi reveal, preview upload, konfirmasi hapus, repeater form |
| **Font Awesome 6** | Seluruh ikon UI (bukan emoji) |
| **Responsif** | Media query untuk HP, tablet, desktop |
| **Dark mode** | Disimpan di `localStorage` browser |
| **Tanpa SPA** | Setiap halaman dirender server; bukan React/Vue/Next.js |

---

## 8. Autentikasi dan hak akses

- Login memakai **session** (cookie), bukan token API.
- Password disimpan dengan **bcrypt** (`Hash::make`).
- Ada 5 role: `admin`, `guru`, `kepsek`, `pengguna`, `ekskul`.
- Setelah login, pengguna diarahkan ke dashboard sesuai role.
- Middleware `role:...` membatasi akses per menu.
- Guru hanya bisa mengedit nilai/absensi yang **ia input sendiri**.
- Semua role bisa mengubah profil dan foto sendiri.

Alur login:

```
POST /login
  → LoginController
  → Auth::attempt(email, password)
  → session dibuat
  → redirect ke dashboard sesuai role
```

---

## 9. Keamanan

| Perlindungan | Penjelasan |
|---|---|
| **Password hashing** | Password tidak disimpan sebagai teks biasa |
| **CSRF token** | Form dilindungi token agar tidak bisa dikirim dari situs lain |
| **Validasi server-side** | Semua input diperiksa di server, bukan hanya browser |
| **Middleware role** | Menu admin/guru/kepsek dipisahkan |
| **Ownership check** | Guru tidak bisa mengubah nilai guru lain |
| **Sanitasi HTML** | Konten berita dibersihkan dari tag berbahaya |
| **Validasi upload** | Hanya gambar JPG/PNG/WebP, maksimal 5 MB |
| **Re-encode gambar** | Gambar diproses ulang dengan GD untuk membuang kode berbahaya |
| **Rate limit** | Login dan form kontak dibatasi 10 percobaan/menit |
| **Security headers** | `X-Content-Type-Options`, `X-Frame-Options`, `Referrer-Policy`, HSTS saat HTTPS |
| **Proteksi folder upload** | `.htaccess` menolak eksekusi PHP di `public/uploads/` |
| **Produksi** | `APP_DEBUG=false`, HTTPS, cookie `secure` |

---

## 10. Performa dan cache

- **Server-side rendering** — HTML sudah jadi saat dikirim, tidak perlu menunggu JavaScript.
- **Pagination** — daftar berita/nilai/absensi dibagi 20–9 per halaman.
- **Eager loading** — `with('siswa')` mengurangi query berulang.
- **Cache halaman publik** — statistik, berita, galeri, ekskul, guru, jurusan, testimoni, dan tentang disimpan 10 menit; sitemap 1 jam.
- **Invalidasi otomatis** — trait `ClearsPublicCache` menghapus cache saat data berubah.
- **Kompresi gambar** — maksimal 1400 px; JPEG/WebP kualitas 82, PNG kompresi level 7.
- **Aset ber-hash** — CSS/JS di-cache browser hingga 1 tahun.
- **Gzip/deflate** — aktif lewat `.htaccess`.
- **Lazy loading** — gambar dimuat saat dibutuhkan.

---

## 11. SEO dan PWA

- Judul & meta description per halaman.
- Canonical URL.
- Open Graph & Twitter Card untuk berbagi ke media sosial.
- JSON-LD `School` dan `NewsArticle`.
- `sitemap.xml` dinamis.
- `robots.txt` dinamis (menu admin tidak diindeks).
- Slug ramah SEO: `/berita/siswa-pplg-juara-1-lomba-coding-nasional`.
- Redirect 301 dari URL lama `.html`.
- Favicon, ikon 192/512, `site.webmanifest`, `theme-color`.
- Bukan PWA penuh: belum ada service worker/offline mode.

---

## 12. Kebutuhan hosting

| Kebutuhan | Detail |
|---|---|
| PHP | Minimal 8.2 |
| Ekstensi PHP | `pdo_mysql`, `gd`, `mbstring`, `openssl`, `fileinfo`, `ctype`, `json`, `tokenizer` |
| Database | MySQL 8.0+ atau MariaDB 10.4+ |
| Web server | Apache (dengan `.htaccess`) atau Nginx |
| Document root | Harus ke folder `public/` |
| Folder writable | `storage/`, `bootstrap/cache/`, `public/uploads/` |
| HTTPS | Wajib untuk produksi |
| Composer | Untuk `composer install --no-dev` (jika tersedia SSH) |
| Node/npm | Tidak wajib di server jika `public/build` sudah diupload |

Perintah produksi:

```bash
composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan optimize
```

---

## 13. Angka-angka proyek

| Item | Jumlah |
|---|---|
| Rute | **105** (47 GET, 10 redirect lama, 48 aksi POST/PUT/PATCH/DELETE) |
| Controller | **32** |
| Model | **14** |
| View Blade | **55** |
| Migration | **13** |
| Seeder | **12** |
| Tabel database | **22** |

---

## 14. Q&A cepat (kemungkinan pertanyaan)

### “Pakai framework apa?”
**Laravel 12.72.0.** Bahasa PHP 8.2.29.

### “Database-nya apa?”
**MySQL/MariaDB.** Servernya MariaDB 10.4.32, database `smk_al_madani_laravel`, engine InnoDB, charset utf8mb4.

### “Kenapa pakai MySQL, bukan SQLite?”
Karena MySQL/MariaDB adalah standar shared hosting, mendukung banyak pengguna bersamaan, mudah dibackup lewat cPanel/phpMyAdmin, dan sudah dipakai untuk data produksi.

### “Frontend-nya pakai React/Next.js?”
**Tidak.** Tampilan memakai **Blade** (template Laravel) + **Tailwind CSS v4** + **JavaScript vanilla**. Tidak ada React, Vue, atau Next.js.

### “Apa itu Blade?”
Template engine bawaan Laravel. Fungsinya menyisipkan data dari controller ke HTML dengan aman, misalnya `{{ $berita->judul }}`.

### “Apa itu Tailwind?”
Framework CSS berbasis utility. Digunakan bersama CSS desain asli sekolah agar tampilan tetap sama seperti versi lama.

### “Vite itu apa?”
Build tool untuk menggabungkan, mengecilkan, dan memberi hash pada file CSS/JS. Hasilnya ada di `public/build`.

### “ORM-nya apa?”
**Eloquent**, ORM bawaan Laravel. Tabel `beritas` dipresentasikan oleh model `Berita`.

### “Autentikasinya pakai apa?”
Session guard bawaan Laravel dengan controller login sendiri. Bukan Breeze, bukan Jetstream, bukan JWT.

### “Ada API-nya?”
**Tidak ada API terpisah.** Ini aplikasi monolitik: route web langsung mengembalikan HTML.

### “Berapa tabelnya?”
**23 tabel**, termasuk tabel bawaan Laravel. Tabel utama: `users`, `beritas`, `galeris`, `ekskuls`, `ekskul_fotos`, `jurusans`, `siswas`, `gurus`, `nilais`, `absensis`, `jadwals`, `pesans`, `testimonis`, `tentangs`, `statistiks`.

### “Contoh relasinya?”
`nilais.siswa_id` berhubungan dengan `siswas.id`. Satu siswa bisa punya banyak nilai. Absensi juga berhubungan ke siswa.

### “Bagaimana keamanannya?”
Password di-hash, CSRF, validasi server, middleware role, pengecekan kepemilikan data, sanitasi HTML, validasi upload, rate limit, security headers, dan HTTPS di produksi.

### “Kalau datanya banyak, kuat?”
Pagination, query terbatas, eager loading, cache halaman publik, dan InnoDB. Untuk skala sekolah, cukup.

### “Bisa di-hosting murah?”
Bisa. Cukup shared hosting PHP 8.2 + MySQL/MariaDB. Tidak butuh Redis, queue worker, atau server khusus.

### “Apakah responsive?”
Ya. Tampilan diuji di desktop dan HP. Ada menu hamburger dan dark mode.

### “Apakah sudah online?”
Belum. Saat ini berjalan lokal. Kode sudah siap hosting; tinggal konfigurasi `.env`, database, dan HTTPS di server.

### “Apa kekurangannya?”
Jadwal mengajar **sudah bisa diatur admin** (guru melihat jadwalnya sendiri, kepala sekolah melihat semua). Panel siswa/orang tua belum ada, belum terintegrasi e-Rapor/SPMB/perpustakaan, dan belum ada notifikasi WhatsApp/email otomatis.

---

## 15. Jangan salah sebut

| Jangan bilang | Yang benar |
|---|---|
| Next.js / React / Vue | Laravel + Blade |
| Bootstrap / Material UI | Tailwind CSS v4 + CSS asli |
| WordPress / CodeIgniter | Laravel 12 |
| PostgreSQL / SQLite / MongoDB | MySQL/MariaDB |
| Laravel 10 / 11 | Laravel 12.72 |
| Tailwind 3 | Tailwind 4.3.5 |
| API terpisah / SPA | Monolit server-side |
| jQuery | Vanilla JavaScript |
| phpMyAdmin | Itu alat administrasi database, bukan database-nya |
| Firebase | Database lokal MySQL/MariaDB |

---

## 16. Script penjelasan 1 menit

> “Website SMK Al-Madani ini dibangun dengan **Laravel 12** dan **PHP 8.2**. Datanya disimpan di **MySQL/MariaDB**, yaitu MariaDB 10.4 dengan database `smk_al_madani_laravel`. Untuk tampilan, saya memakai **Blade** sebagai template engine, **Tailwind CSS v4** untuk styling, **Vite** untuk build aset, dan **JavaScript vanilla** untuk interaksi seperti menu mobile dan dark mode. Ikonnya memakai **Font Awesome 6**. Arsitekturnya MVC: route mengarah ke controller, controller mengambil data lewat model Eloquent, lalu data ditampilkan lewat Blade. Autentikasi memakai session dengan empat peran: admin, guru, kepala sekolah, dan pengguna. Website ini bukan React atau Next.js, dan tidak memakai API terpisah.”
