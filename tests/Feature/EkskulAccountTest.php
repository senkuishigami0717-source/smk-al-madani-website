<?php

namespace Tests\Feature;

use App\Models\Ekskul;
use App\Models\EkskulFoto;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class EkskulAccountTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_extracurricular_with_its_account(): void
    {
        $admin = $this->user('admin', 'admin@example.test');

        $this->actingAs($admin)
            ->post(route('admin.ekskul.store'), [
                'ekskul_nama' => 'Robotik',
                'kategori' => 'Akademik',
                'akun_nama' => 'Pembina Robotik',
                'email' => 'robotik@example.test',
                'password' => 'rahasia123',
            ])
            ->assertRedirect(route('admin.ekskul.index'));

        $ekskul = Ekskul::query()->where('nama', 'Robotik')->firstOrFail();

        $this->assertDatabaseHas('users', [
            'email' => 'robotik@example.test',
            'role' => 'ekskul',
            'ekskul_id' => $ekskul->id,
            'status' => 'aktif',
        ]);
    }

    public function test_admin_can_create_account_for_existing_extracurricular(): void
    {
        $admin = $this->user('admin', 'admin@example.test');
        $ekskul = Ekskul::query()->create([
            'nama' => 'Pramuka',
            'kategori' => 'Organisasi',
            'deskripsi' => 'Belajar kepemimpinan.',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.ekskul.index', ['akun' => $ekskul->id]))
            ->assertOk()
            ->assertSee('Buat Akun Pramuka');

        $this->actingAs($admin)
            ->post(route('admin.ekskul.akun.store', $ekskul), [
                'akun_nama' => 'Pembina Pramuka',
                'email' => 'pramuka@example.test',
                'password' => 'rahasia123',
            ])
            ->assertRedirect(route('admin.ekskul.index'));

        $this->assertDatabaseHas('users', [
            'email' => 'pramuka@example.test',
            'role' => 'ekskul',
            'ekskul_id' => $ekskul->id,
        ]);
    }

    public function test_extracurricular_user_can_update_own_profile_and_upload_photo(): void
    {
        $ekskul = Ekskul::query()->create([
            'nama' => 'Robotik',
            'kategori' => 'Akademik',
            'deskripsi' => 'Deskripsi lama.',
        ]);
        $other = Ekskul::query()->create([
            'nama' => 'Futsal',
            'kategori' => 'Olahraga',
            'deskripsi' => 'Tetap.',
        ]);
        $user = $this->user('ekskul', 'robotik@example.test', $ekskul->id);

        $this->actingAs($user)->get(route('ekskul.dashboard'))
            ->assertOk()
            ->assertSee('Dashboard Ekskul')
            ->assertSee('Profil Ekskul')
            ->assertSee('Galeri Foto');

        $this->actingAs($user)->get(route('ekskul.profil.edit'))
            ->assertOk()
            ->assertSee('Profil Ekstrakurikuler')
            ->assertSee('Ganti Foto / Logo Ekskul')
            ->assertSee('Kegiatan Rutin')
            ->assertSee('Prestasi &amp; Pencapaian', false)
            ->assertSee('Status Pendaftaran');

        $response = $this->actingAs($user)->put(route('ekskul.profil.update'), [
            'nama' => 'Robotik Al-Madani',
            'kategori' => 'Akademik',
            'deskripsi' => 'Belajar membuat robot.',
            'pembina' => 'Pak Budi',
            'jadwal' => 'Setiap Jumat, 14.00 - 16.00',
            'status_pendaftaran' => 'Buka Pendaftaran',
            'kegiatan_rutin' => "Latihan rutin mingguan\nPersiapan lomba",
            'prestasi' => "Juara 1 LKS Kabupaten\nJuara 2 Robotik Provinsi",
            'manfaat' => "Mengembangkan Bakat\nMelatih Kerja Sama Tim",
            'kontak_pendaftaran' => 'https://wa.me/6282114810277',
            'gambar_file' => UploadedFile::fake()->image('robotik.png', 400, 400),
        ]);

        $response->assertRedirect(route('ekskul.profil.edit'));
        $response->assertSessionHasNoErrors();

        $ekskul->refresh();
        $other->refresh();

        $this->assertSame('Robotik Al-Madani', $ekskul->nama);
        $this->assertSame('Belajar membuat robot.', $ekskul->deskripsi);
        $this->assertSame('Pak Budi', $ekskul->pembina);
        $this->assertSame('Setiap Jumat, 14.00 - 16.00', $ekskul->jadwal);
        $this->assertSame(['Latihan rutin mingguan', 'Persiapan lomba'], $ekskul->kegiatan_rutin_list);
        $this->assertSame(['Juara 1 LKS Kabupaten', 'Juara 2 Robotik Provinsi'], $ekskul->prestasi_list);
        $this->assertSame(['Mengembangkan Bakat', 'Melatih Kerja Sama Tim'], $ekskul->manfaat_list);
        $this->assertStringStartsWith('uploads/ekskul/', $ekskul->gambar);
        $this->assertFileExists(public_path($ekskul->gambar));
        $this->assertSame('Futsal', $other->nama);
        $this->assertTrue($ekskul->profil_lengkap);

        $publicResponse = $this->get(route('ekskul.show', $ekskul->slug))
            ->assertOk()
            ->assertSee('Robotik Al-Madani')
            ->assertSee(asset($ekskul->gambar), false)
            ->assertSee('Pak Budi')
            ->assertSee('Setiap Jumat, 14.00 - 16.00')
            ->assertSee('Latihan rutin mingguan')
            ->assertSee('Juara 1 LKS Kabupaten')
            ->assertSee('Mengembangkan Bakat')
            ->assertSee('https://wa.me/6282114810277', false);

        @unlink(public_path($ekskul->gambar));
    }

    public function test_public_page_uses_defaults_when_detail_fields_are_empty(): void
    {
        $ekskul = Ekskul::query()->create([
            'nama' => 'Pramuka',
            'kategori' => 'Organisasi',
            'deskripsi' => 'Belajar kepemimpinan.',
        ]);

        $this->get(route('ekskul.show', $ekskul->slug))
            ->assertOk()
            ->assertSee('Tim Kesiswaan')
            ->assertSee('Lihat Pengumuman')
            ->assertSee('Buka Pendaftaran')
            ->assertSee('Latihan rutin mingguan')
            ->assertSee('Mengembangkan Bakat')
            ->assertSee(asset('images/logo.png'), false)
            ->assertSee('src="'.asset('images/logo.png').'" alt="Logo Pramuka"', false)
            ->assertDontSee('Galeri Kegiatan')
            ->assertDontSee('ekskul-hero-galeri', false);
    }

    public function test_extracurricular_user_can_manage_own_gallery_photos(): void
    {
        $ekskul = Ekskul::query()->create([
            'nama' => 'Robotik',
            'kategori' => 'Akademik',
            'deskripsi' => 'Belajar membuat robot.',
        ]);
        $other = Ekskul::query()->create([
            'nama' => 'Futsal',
            'kategori' => 'Olahraga',
            'deskripsi' => 'Olahraga favorit.',
        ]);
        $user = $this->user('ekskul', 'robotik@example.test', $ekskul->id);
        $otherUser = $this->user('ekskul', 'futsal@example.test', $other->id);

        $this->actingAs($user)->get(route('ekskul.galeri.index'))
            ->assertOk()
            ->assertSee('Unggah Foto Kegiatan');

        $this->actingAs($user)->post(route('ekskul.galeri.store'), [
            'foto' => [
                UploadedFile::fake()->image('latihan1.jpg', 800, 600),
                UploadedFile::fake()->image('latihan2.png', 800, 600),
            ],
            'keterangan' => 'Latihan rutin',
        ])->assertRedirect(route('ekskul.galeri.index'))->assertSessionHasNoErrors();

        $fotos = $ekskul->fotos()->get();
        $this->assertCount(2, $fotos);

        foreach ($fotos as $foto) {
            $this->assertStringStartsWith('uploads/ekskul/galeri/', $foto->gambar);
            $this->assertFileExists(public_path($foto->gambar));
            $this->assertSame('Latihan rutin', $foto->keterangan);
        }

        $this->get(route('ekskul.show', $ekskul->slug))
            ->assertOk()
            ->assertSee('Galeri Kegiatan')
            ->assertSee('ekskul-hero-galeri', false)
            ->assertSee('ekskul-hero-thumb', false)
            ->assertSee('data-lightbox="'.asset($fotos[0]->gambar).'"', false)
            ->assertSee(asset($fotos[0]->gambar), false);

        $foto = $fotos->first();

        $this->actingAs($otherUser)->put(route('ekskul.galeri.update', $foto), ['keterangan' => 'Ambil alih'])->assertForbidden();
        $this->actingAs($otherUser)->delete(route('ekskul.galeri.destroy', $foto))->assertForbidden();

        $this->actingAs($user)->put(route('ekskul.galeri.update', $foto), ['keterangan' => 'Latihan Jumat'])
            ->assertRedirect(route('ekskul.galeri.index'));
        $this->assertSame('Latihan Jumat', $foto->fresh()->keterangan);

        $path = $foto->gambar;
        $this->actingAs($user)->delete(route('ekskul.galeri.destroy', $foto))
            ->assertRedirect(route('ekskul.galeri.index'));
        $this->assertDatabaseMissing('ekskul_fotos', ['id' => $foto->id]);
        $this->assertFileDoesNotExist(public_path($path));

        foreach (EkskulFoto::query()->where('ekskul_id', $ekskul->id)->get() as $sisa) {
            @unlink(public_path($sisa->gambar));
        }
    }

    public function test_public_page_handles_closed_and_upcoming_registration_status(): void
    {
        $ekskul = Ekskul::query()->create([
            'nama' => 'Paduan Suara',
            'kategori' => 'Seni',
            'deskripsi' => 'Bernyanyi bersama.',
            'status_pendaftaran' => 'Tutup Pendaftaran',
            'kontak_pendaftaran' => 'https://wa.me/6282114810277',
        ]);

        $this->get(route('ekskul.show', $ekskul->slug))
            ->assertOk()
            ->assertSee('Tutup Pendaftaran')
            ->assertSee('ekskul-status-tutup', false)
            ->assertSee('Hubungi Kami')
            ->assertSee(route('kontak'), false)
            ->assertDontSee('Daftar Sekarang');

        $ekskul->update(['status_pendaftaran' => 'Segera Dibuka']);

        $this->get(route('ekskul.show', $ekskul->slug))
            ->assertOk()
            ->assertSee('Segera Dibuka')
            ->assertSee('ekskul-status-segera', false)
            ->assertSee('Daftar Sekarang')
            ->assertSee('https://wa.me/6282114810277', false);
    }

    public function test_admin_deleting_extracurricular_removes_gallery_files(): void
    {
        $admin = $this->user('admin', 'admin@example.test');
        $ekskul = Ekskul::query()->create([
            'nama' => 'Pramuka',
            'kategori' => 'Organisasi',
            'deskripsi' => 'Belajar kepemimpinan.',
        ]);
        $path = 'uploads/ekskul/galeri/test-'.uniqid().'.jpg';
        @mkdir(dirname(public_path($path)), 0775, true);
        file_put_contents(public_path($path), 'dummy');
        $foto = $ekskul->fotos()->create([
            'gambar' => $path,
            'keterangan' => 'Tes',
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.ekskul.destroy', $ekskul))
            ->assertRedirect(route('admin.ekskul.index'));

        $this->assertDatabaseMissing('ekskul_fotos', ['id' => $foto->id]);
        $this->assertFileDoesNotExist(public_path($path));
    }

    public function test_extracurricular_user_cannot_open_admin_panel(): void
    {
        $ekskul = Ekskul::query()->create([
            'nama' => 'Robotik',
            'kategori' => 'Akademik',
        ]);
        $user = $this->user('ekskul', 'robotik@example.test', $ekskul->id);

        $this->actingAs($user)->get(route('admin.dashboard'))->assertForbidden();
        $this->actingAs($user)->get(route('admin.ekskul.index'))->assertForbidden();
    }

    public function test_admin_panel_only_manages_accounts_not_extracurricular_content(): void
    {
        $admin = $this->user('admin', 'admin@example.test');
        Ekskul::query()->create([
            'nama' => 'Pramuka',
            'kategori' => 'Organisasi',
            'deskripsi' => 'Belajar kepemimpinan.',
        ]);

        $this->actingAs($admin)->get(route('admin.ekskul.index'))
            ->assertOk()
            ->assertSee('Akun Ekstrakurikuler')
            ->assertSee('Pramuka')
            ->assertDontSee('Upload Icon/Gambar');

        $this->assertFalse(Route::has('admin.ekskul.update'));
    }

    public function test_dark_background_logo_uses_dark_logo_card(): void
    {
        $ekskul = Ekskul::query()->create([
            'nama' => 'Paskibra',
            'kategori' => 'Organisasi',
            'deskripsi' => 'Pasukan pengibar bendera.',
        ]);
        $user = $this->user('ekskul', 'paskibra@example.test', $ekskul->id);

        $payload = [
            'nama' => 'Paskibra',
            'kategori' => 'Organisasi',
            'deskripsi' => 'Pasukan pengibar bendera.',
            'status_pendaftaran' => 'Buka Pendaftaran',
        ];

        $this->actingAs($user)->put(route('ekskul.profil.update'), [
            ...$payload,
            'gambar_file' => $this->logoUpload('paskibra-hitam.jpg', 0, 0, 0),
        ])->assertRedirect(route('ekskul.profil.edit'))->assertSessionHasNoErrors();

        $ekskul->refresh();
        $this->assertStringStartsWith('uploads/ekskul/', $ekskul->gambar);
        $this->assertTrue($ekskul->logo_gelap);

        $this->get(route('ekskul.show', $ekskul->slug))
            ->assertOk()
            ->assertSee('jurusan-hero-logo jurusan-hero-logo-dark', false);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('ekskul-icon ekskul-icon-dark', false);

        $pathLama = $ekskul->gambar;
        @unlink(public_path($pathLama));

        $this->actingAs($user)->put(route('ekskul.profil.update'), [
            ...$payload,
            'gambar_file' => $this->logoUpload('paskibra-putih.jpg', 255, 255, 255),
        ])->assertRedirect(route('ekskul.profil.edit'))->assertSessionHasNoErrors();

        $ekskul->refresh();
        $this->assertStringStartsWith('uploads/ekskul/', $ekskul->gambar);
        $this->assertNotSame($pathLama, $ekskul->gambar);
        $this->assertFalse($ekskul->logo_gelap);

        $this->get(route('ekskul.show', $ekskul->slug))
            ->assertOk()
            ->assertDontSee('jurusan-hero-logo-dark', false);

        @unlink(public_path($ekskul->gambar));
    }

    private function logoUpload(string $name, int $red, int $green, int $blue): UploadedFile
    {
        $path = tempnam(sys_get_temp_dir(), 'logo').'.jpg';
        $image = imagecreatetruecolor(200, 200);
        $background = imagecolorallocate($image, $red, $green, $blue);
        imagefilledrectangle($image, 0, 0, 199, 199, $background);
        $foreground = $red > 128
            ? imagecolorallocate($image, 30, 58, 138)
            : imagecolorallocate($image, 249, 115, 22);
        imagefilledellipse($image, 100, 100, 120, 120, $foreground);
        imagejpeg($image, $path, 90);
        imagedestroy($image);

        return new UploadedFile($path, $name, 'image/jpeg', null, true);
    }

    private function user(string $role, string $email, ?int $ekskulId = null): User
    {
        return User::query()->create([
            'nama' => ucfirst($role).' Test',
            'email' => $email,
            'password' => 'password',
            'role' => $role,
            'ekskul_id' => $ekskulId,
            'status' => 'aktif',
        ]);
    }
}
