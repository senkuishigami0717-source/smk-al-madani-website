<?php

namespace Tests\Feature;

use App\Models\Tentang;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class TentangTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_uses_default_principal_photo_when_empty(): void
    {
        Tentang::current()->update(['foto_kepsek' => null]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee(asset('images/kepala-sekolah.jpg'), false);
    }

    public function test_admin_can_upload_principal_photo(): void
    {
        $admin = User::query()->create([
            'nama' => 'Admin Test',
            'email' => 'admin@example.test',
            'password' => 'password',
            'role' => 'admin',
            'status' => 'aktif',
        ]);

        $response = $this->actingAs($admin)->put(route('admin.tentang.update'), [
            'judul' => 'Tentang SMK AL-MADANI',
            'paragraf' => 'Paragraf tentang sekolah.',
            'visi' => 'Visi sekolah.',
            'misi' => "Misi pertama\nMisi kedua",
            'foto_kepsek_file' => UploadedFile::fake()->image('kepala-baru.jpg', 600, 800),
        ]);

        $response->assertRedirect(route('admin.tentang.edit'));
        $response->assertSessionHasNoErrors();

        $tentang = Tentang::current();
        $this->assertNotNull($tentang->foto_kepsek);
        $this->assertStringStartsWith('uploads/kepala-sekolah/', $tentang->foto_kepsek);
        $this->assertFileExists(public_path($tentang->foto_kepsek));

        $this->get(route('home'))
            ->assertOk()
            ->assertSee(asset($tentang->foto_kepsek), false);

        @unlink(public_path($tentang->foto_kepsek));
    }

    public function test_teacher_cannot_update_tentang(): void
    {
        $guru = User::query()->create([
            'nama' => 'Guru Test',
            'email' => 'guru@example.test',
            'password' => 'password',
            'role' => 'guru',
            'status' => 'aktif',
        ]);

        $this->actingAs($guru)
            ->put(route('admin.tentang.update'), [
                'judul' => 'X',
                'paragraf' => 'X',
                'visi' => 'X',
            ])
            ->assertForbidden();
    }
}
