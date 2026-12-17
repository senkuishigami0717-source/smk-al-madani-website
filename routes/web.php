<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Ekskul as EkskulPanel;
use App\Http\Controllers\Guru;
use App\Http\Controllers\Kepsek;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\SitemapController;
use App\Models\Berita;
use App\Models\Ekskul;
use App\Models\Jurusan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public website
|--------------------------------------------------------------------------
*/

Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/tentang', [PublicController::class, 'tentang'])->name('tentang');

Route::get('/berita', [PublicController::class, 'beritaIndex'])->name('berita.index');
Route::get('/berita/{slug}', [PublicController::class, 'beritaShow'])->name('berita.show');

Route::get('/galeri', [PublicController::class, 'galeri'])->name('galeri');

Route::get('/ekskul', [PublicController::class, 'ekskulIndex'])->name('ekskul.index');
Route::get('/ekskul/{slug}', [PublicController::class, 'ekskulShow'])->name('ekskul.show');

Route::get('/jurusan/{slug}', [PublicController::class, 'jurusanShow'])->name('jurusan.show');

Route::get('/kontak', [PublicController::class, 'kontak'])->name('kontak');
Route::post('/kontak', [PublicController::class, 'kontakStore'])
    ->middleware('throttle:10,1')
    ->name('kontak.store');

Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');
Route::get('/robots.txt', [SitemapController::class, 'robots'])->name('robots');

/*
|--------------------------------------------------------------------------
| Legacy static URL redirects
|--------------------------------------------------------------------------
*/

Route::redirect('/index.html', '/', 301);
Route::redirect('/tentang.html', '/tentang', 301);
Route::redirect('/berita.html', '/berita', 301);
Route::redirect('/galeri.html', '/galeri', 301);
Route::redirect('/ekskul.html', '/ekskul', 301);
Route::redirect('/kontak.html', '/kontak', 301);
Route::redirect('/login.html', '/login', 301);
Route::redirect('/admin-dashboard.html', '/admin', 301);
Route::redirect('/guru-dashboard.html', '/guru', 301);
Route::redirect('/kepsek-dashboard.html', '/kepsek', 301);

Route::get('/berita-detail.html', function () {
    $berita = Berita::query()->find(request()->integer('id'));
    $berita ??= Berita::query()->published()->orderByDesc('tanggal')->first();

    return $berita
        ? redirect()->route('berita.show', $berita->slug, 301)
        : redirect()->route('berita.index', [], 301);
});

Route::get('/ekskul-detail.html', function () {
    $ekskul = Ekskul::query()->find(request()->integer('id'));
    $ekskul ??= Ekskul::query()->orderBy('nama')->first();

    return $ekskul
        ? redirect()->route('ekskul.show', $ekskul->slug, 301)
        : redirect()->route('ekskul.index', [], 301);
});

Route::get('/jurusan-detail.html', function () {
    $key = (string) request()->query('id', '');
    $jurusan = Jurusan::query()->where('slug', $key)->first()
        ?? Jurusan::query()->orderBy('urutan')->first();

    return $jurusan
        ? redirect()->route('jurusan.show', $jurusan->slug, 301)
        : redirect()->route('home', [], 301);
});

/*
|--------------------------------------------------------------------------
| Authentication
|--------------------------------------------------------------------------
*/

Route::get('/login', [LoginController::class, 'show'])
    ->middleware('guest')
    ->name('login');

Route::post('/login', [LoginController::class, 'store'])
    ->middleware(['guest', 'throttle:10,1'])
    ->name('login.store');

Route::post('/logout', [LoginController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::get('/dashboard', function () {
    return redirect()->to(Auth::user()->dashboard_route);
})->middleware('auth')->name('dashboard');

/*
|--------------------------------------------------------------------------
| Profile (all roles)
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function (): void {
    Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profil/foto', [ProfileController::class, 'destroyPhoto'])->name('profile.photo.destroy');
});

/*
|--------------------------------------------------------------------------
| Administrator
|--------------------------------------------------------------------------
*/

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:admin'])
    ->group(function (): void {
        Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');

        Route::get('/statistik', [Admin\StatistikController::class, 'edit'])->name('statistik.edit');
        Route::put('/statistik', [Admin\StatistikController::class, 'update'])->name('statistik.update');

        Route::get('/berita', [Admin\BeritaController::class, 'index'])->name('berita.index');
        Route::post('/berita', [Admin\BeritaController::class, 'store'])->name('berita.store');
        Route::put('/berita/{berita}', [Admin\BeritaController::class, 'update'])->name('berita.update');
        Route::delete('/berita/{berita}', [Admin\BeritaController::class, 'destroy'])->name('berita.destroy');

        Route::get('/galeri', [Admin\GaleriController::class, 'index'])->name('galeri.index');
        Route::post('/galeri', [Admin\GaleriController::class, 'store'])->name('galeri.store');
        Route::put('/galeri/{galeri}', [Admin\GaleriController::class, 'update'])->name('galeri.update');
        Route::delete('/galeri/{galeri}', [Admin\GaleriController::class, 'destroy'])->name('galeri.destroy');

        Route::get('/ekskul', [Admin\EkskulController::class, 'index'])->name('ekskul.index');
        Route::post('/ekskul', [Admin\EkskulController::class, 'store'])->name('ekskul.store');
        Route::post('/ekskul/{ekskul}/akun', [Admin\EkskulController::class, 'storeAccount'])->name('ekskul.akun.store');
        Route::put('/ekskul/{ekskul}/akun', [Admin\EkskulController::class, 'updateAccount'])->name('ekskul.akun.update');
        Route::delete('/ekskul/{ekskul}/akun', [Admin\EkskulController::class, 'destroyAccount'])->name('ekskul.akun.destroy');
        Route::delete('/ekskul/{ekskul}', [Admin\EkskulController::class, 'destroy'])->name('ekskul.destroy');

        Route::get('/jurusan', [Admin\JurusanController::class, 'index'])->name('jurusan.index');
        Route::post('/jurusan', [Admin\JurusanController::class, 'store'])->name('jurusan.store');
        Route::put('/jurusan/{jurusan}', [Admin\JurusanController::class, 'update'])->name('jurusan.update');
        Route::delete('/jurusan/{jurusan}', [Admin\JurusanController::class, 'destroy'])->name('jurusan.destroy');

        Route::get('/testimoni', [Admin\TestimoniController::class, 'index'])->name('testimoni.index');
        Route::post('/testimoni', [Admin\TestimoniController::class, 'store'])->name('testimoni.store');
        Route::put('/testimoni/{testimoni}', [Admin\TestimoniController::class, 'update'])->name('testimoni.update');
        Route::delete('/testimoni/{testimoni}', [Admin\TestimoniController::class, 'destroy'])->name('testimoni.destroy');

        Route::get('/tentang', [Admin\TentangController::class, 'edit'])->name('tentang.edit');
        Route::put('/tentang', [Admin\TentangController::class, 'update'])->name('tentang.update');

        Route::get('/guru', [Admin\GuruController::class, 'index'])->name('guru.index');
        Route::post('/guru', [Admin\GuruController::class, 'store'])->name('guru.store');
        Route::put('/guru/{guru}', [Admin\GuruController::class, 'update'])->name('guru.update');
        Route::delete('/guru/{guru}', [Admin\GuruController::class, 'destroy'])->name('guru.destroy');

        Route::get('/siswa', [Admin\SiswaController::class, 'index'])->name('siswa.index');
        Route::post('/siswa', [Admin\SiswaController::class, 'store'])->name('siswa.store');
        Route::put('/siswa/{siswa}', [Admin\SiswaController::class, 'update'])->name('siswa.update');
        Route::delete('/siswa/{siswa}', [Admin\SiswaController::class, 'destroy'])->name('siswa.destroy');

        Route::get('/jadwal', [Admin\JadwalController::class, 'index'])->name('jadwal.index');
        Route::post('/jadwal', [Admin\JadwalController::class, 'store'])->name('jadwal.store');
        Route::put('/jadwal/{jadwal}', [Admin\JadwalController::class, 'update'])->name('jadwal.update');
        Route::delete('/jadwal/{jadwal}', [Admin\JadwalController::class, 'destroy'])->name('jadwal.destroy');

        Route::get('/pengguna', [Admin\UserController::class, 'index'])->name('pengguna.index');
        Route::post('/pengguna', [Admin\UserController::class, 'store'])->name('pengguna.store');
        Route::put('/pengguna/{user}', [Admin\UserController::class, 'update'])->name('pengguna.update');
        Route::delete('/pengguna/{user}', [Admin\UserController::class, 'destroy'])->name('pengguna.destroy');

        Route::get('/pesan', [Admin\PesanController::class, 'index'])->name('pesan.index');
        Route::patch('/pesan/{pesan}/read', [Admin\PesanController::class, 'read'])->name('pesan.read');
        Route::delete('/pesan/{pesan}', [Admin\PesanController::class, 'destroy'])->name('pesan.destroy');

        Route::get('/reset', [Admin\ResetDataController::class, 'show'])->name('reset.show');
        Route::delete('/reset', [Admin\ResetDataController::class, 'destroy'])->name('reset.destroy');
    });

/*
|--------------------------------------------------------------------------
| Guru
|--------------------------------------------------------------------------
*/

Route::prefix('guru')
    ->name('guru.')
    ->middleware(['auth', 'role:guru'])
    ->group(function (): void {
        Route::get('/', [Guru\DashboardController::class, 'index'])->name('dashboard');

        Route::get('/nilai', [Guru\NilaiController::class, 'index'])->name('nilai.index');
        Route::post('/nilai', [Guru\NilaiController::class, 'store'])->name('nilai.store');
        Route::put('/nilai/{nilai}', [Guru\NilaiController::class, 'update'])->name('nilai.update');
        Route::delete('/nilai/{nilai}', [Guru\NilaiController::class, 'destroy'])->name('nilai.destroy');

        Route::get('/absensi', [Guru\AbsensiController::class, 'index'])->name('absensi.index');
        Route::post('/absensi', [Guru\AbsensiController::class, 'store'])->name('absensi.store');
        Route::put('/absensi/{absensi}', [Guru\AbsensiController::class, 'update'])->name('absensi.update');
        Route::delete('/absensi/{absensi}', [Guru\AbsensiController::class, 'destroy'])->name('absensi.destroy');

        Route::get('/jadwal', [Guru\JadwalController::class, 'index'])->name('jadwal.index');
        Route::get('/siswa', [Guru\SiswaController::class, 'index'])->name('siswa.index');

        Route::get('/pengumuman', [Guru\PengumumanController::class, 'index'])->name('pengumuman.index');
        Route::post('/pengumuman', [Guru\PengumumanController::class, 'store'])->name('pengumuman.store');
    });

/*
|--------------------------------------------------------------------------
| Kepala sekolah
|--------------------------------------------------------------------------
*/

Route::prefix('kepsek')
    ->name('kepsek.')
    ->middleware(['auth', 'role:kepsek'])
    ->group(function (): void {
        Route::get('/', [Kepsek\DashboardController::class, 'index'])->name('dashboard');

        Route::get('/laporan-akademik', [Kepsek\LaporanController::class, 'index'])->name('laporan.index');
        Route::get('/monitoring-guru', [Kepsek\MonitoringController::class, 'guru'])->name('monitoring.guru');
        Route::get('/monitoring-siswa', [Kepsek\MonitoringController::class, 'siswa'])->name('monitoring.siswa');
        Route::get('/jadwal', [Kepsek\JadwalController::class, 'index'])->name('jadwal.index');

        Route::get('/approval', [Kepsek\ApprovalController::class, 'index'])->name('approval.index');
        Route::post('/approval/{berita}/approve', [Kepsek\ApprovalController::class, 'approve'])->name('approval.approve');
        Route::post('/approval/{berita}/reject', [Kepsek\ApprovalController::class, 'reject'])->name('approval.reject');

        Route::get('/berita', [Kepsek\BeritaController::class, 'index'])->name('berita.index');

        Route::get('/pengumuman', [Kepsek\PengumumanController::class, 'index'])->name('pengumuman.index');
        Route::post('/pengumuman', [Kepsek\PengumumanController::class, 'store'])->name('pengumuman.store');
    });

/*
|--------------------------------------------------------------------------
| Pengelola ekstrakurikuler (satu akun per ekskul)
|--------------------------------------------------------------------------
*/

Route::prefix('panel-ekskul')
    ->name('ekskul.')
    ->middleware(['auth', 'role:ekskul'])
    ->group(function (): void {
        Route::get('/', [EkskulPanel\DashboardController::class, 'index'])->name('dashboard');
        Route::get('/profil', [EkskulPanel\ProfilController::class, 'edit'])->name('profil.edit');
        Route::put('/profil', [EkskulPanel\ProfilController::class, 'update'])->name('profil.update');
        Route::get('/galeri', [EkskulPanel\GaleriController::class, 'index'])->name('galeri.index');
        Route::post('/galeri', [EkskulPanel\GaleriController::class, 'store'])->name('galeri.store');
        Route::put('/galeri/{foto}', [EkskulPanel\GaleriController::class, 'update'])->name('galeri.update');
        Route::delete('/galeri/{foto}', [EkskulPanel\GaleriController::class, 'destroy'])->name('galeri.destroy');
    });
