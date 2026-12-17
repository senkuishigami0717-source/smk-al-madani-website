# Cheat Sheet Teknis — Website SMK Al-Madani

## Jawaban 10 detik

> “Laravel 12, PHP 8.2, database MySQL/MariaDB (MariaDB 10.4), tampilan Blade + Tailwind CSS v4, build pakai Vite, ikon Font Awesome 6. Bukan Next.js atau React.”

---

## Stack

| Elemen | Nilai |
|---|---|
| Framework | Laravel **12.72.0** |
| Bahasa | PHP **8.2.29** |
| Database | **MariaDB 10.4.32** (MySQL) |
| Nama database | `smk_al_madani_laravel` |
| ORM | Eloquent |
| Template | Blade |
| CSS | Tailwind CSS **4.3.5** + CSS asli |
| Build | Vite **7.3.8** |
| JS | Vanilla JavaScript |
| Ikon | Font Awesome **6.5.1** |
| Auth | Session + 5 role |
| Hosting | Shared hosting PHP 8.2 + MySQL |

---

## Angka proyek

- **22 tabel** database
- **15 migration**, **12 seeder**
- **34 controller**, **14 model**, **57 view**
- **110 rute**

---

## 12 pertanyaan yang paling mungkin muncul

**1. Pakai framework apa?**
Laravel 12.72.0.

**2. Bahasa pemrogramannya?**
PHP 8.2.29.

**3. Database-nya apa?**
MySQL/MariaDB. Servernya MariaDB 10.4.32, database `smk_al_madani_laravel`, engine InnoDB.

**4. Kenapa MySQL?**
Standar shared hosting, mendukung banyak pengguna, mudah dibackup lewat cPanel/phpMyAdmin.

**5. Frontend-nya React/Next.js?**
Bukan. Blade + Tailwind CSS v4 + JavaScript vanilla.

**6. Apa itu Blade?**
Template engine Laravel untuk menampilkan data ke HTML dengan aman.

**7. Apa itu Tailwind?**
Framework CSS utility. Desain asli sekolah tetap dipertahankan.

**8. Vite itu apa?**
Build tool untuk menggabungkan dan mengecilkan CSS/JS.

**9. ORM-nya apa?**
Eloquent. Contoh: model `Berita` mewakili tabel `beritas`.

**10. Autentikasinya?**
Session guard bawaan Laravel, login custom, 5 role: admin, guru, kepsek, pengguna, ekskul.

**11. Ada API-nya?**
Tidak. Ini aplikasi monolitik server-side, bukan SPA.

**12. Relasi tabelnya contohnya?**
`nilais.siswa_id` → `siswas.id`; satu siswa punya banyak nilai. Absensi juga terhubung ke siswa.

---

## Contoh singkat

**Route**
```php
Route::get('/berita/{slug}', [PublicController::class, 'beritaShow']);
```

**Controller**
```php
$berita = Berita::query()->published()->where('slug', $slug)->firstOrFail();
return view('public.berita.show', compact('berita'));
```

**Model**
```php
public function scopePublished(Builder $query): Builder
{
    return $query->where('status', 'published');
}
```

**Blade**
```blade
@foreach ($berita as $item)
    <h3>{{ $item->judul }}</h3>
@endforeach
```

**SQL**
```sql
SELECT judul, slug, tanggal
FROM beritas
WHERE status = 'published'
ORDER BY tanggal DESC
LIMIT 3;
```

---

## Jangan salah sebut

| Jangan | Yang benar |
|---|---|
| Next.js / React / Vue | Laravel + Blade |
| Bootstrap | Tailwind CSS |
| WordPress / CodeIgniter | Laravel 12 |
| PostgreSQL / SQLite / MongoDB | MySQL/MariaDB |
| Laravel 10/11 | Laravel 12 |
| Tailwind 3 | Tailwind 4 |
| API terpisah / SPA | Monolit server-side |
| jQuery | Vanilla JS |
| phpMyAdmin | Alat administrasi, bukan database |

---

## Kalimat penutup

> “Jadi arsitekturnya MVC: route mengarah ke controller, controller mengambil data lewat model Eloquent, lalu ditampilkan lewat Blade. Database-nya MySQL/MariaDB. Tampilannya responsif, ada dark mode, dan seluruh ikon memakai Font Awesome.”
