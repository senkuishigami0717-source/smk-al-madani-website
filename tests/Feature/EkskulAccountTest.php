<?php

namespace Tests\Feature;

use App\Models\Ekskul;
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
            ->assertSee('Profil Ekskul');

        $this->actingAs($user)->get(route('ekskul.profil.edit'))
            ->assertOk()
            ->assertSee('Profil Ekstrakurikuler')
            ->assertSee('Ganti Foto / Logo Ekskul');

        $response = $this->actingAs($user)->put(route('ekskul.profil.update'), [
            'nama' => 'Robotik Al-Madani',
            'kategori' => 'Akademik',
            'deskripsi' => 'Belajar membuat robot.',
            'gambar_file' => UploadedFile::fake()->image('robotik.png', 400, 400),
        ]);

        $response->assertRedirect(route('ekskul.profil.edit'));
        $response->assertSessionHasNoErrors();

        $ekskul->refresh();
        $other->refresh();

        $this->assertSame('Robotik Al-Madani', $ekskul->nama);
        $this->assertSame('Belajar membuat robot.', $ekskul->deskripsi);
        $this->assertStringStartsWith('uploads/ekskul/', $ekskul->gambar);
        $this->assertFileExists(public_path($ekskul->gambar));
        $this->assertSame('Futsal', $other->nama);
        $this->assertTrue($ekskul->profil_lengkap);

        $this->get(route('ekskul.show', $ekskul->slug))
            ->assertOk()
            ->assertSee('Robotik Al-Madani')
            ->assertSee(asset($ekskul->gambar), false);

        @unlink(public_path($ekskul->gambar));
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
