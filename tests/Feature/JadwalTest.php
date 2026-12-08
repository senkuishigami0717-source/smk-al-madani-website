<?php

namespace Tests\Feature;

use App\Models\Jadwal;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class JadwalTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_a_schedule(): void
    {
        $admin = $this->user('admin', 'admin@example.test');
        $guru = $this->user('guru', 'guru@example.test');

        $this->actingAs($admin)
            ->post(route('admin.jadwal.store'), [
                'guru_email' => $guru->email,
                'hari' => 'Senin',
                'jam_mulai' => '07:00',
                'jam_selesai' => '08:30',
                'kelas' => 'XI PPLG 1',
                'mapel' => 'Informatika',
                'ruang' => 'Lab Komputer',
            ])
            ->assertRedirect(route('admin.jadwal.index'));

        $this->assertDatabaseHas('jadwals', [
            'guru_email' => $guru->email,
            'hari' => 'Senin',
            'kelas' => 'XI PPLG 1',
            'mapel' => 'Informatika',
        ]);
    }

    public function test_overlapping_schedule_for_the_same_teacher_is_rejected(): void
    {
        $admin = $this->user('admin', 'admin@example.test');
        $guru = $this->user('guru', 'guru@example.test');

        Jadwal::query()->create([
            'guru_email' => $guru->email,
            'hari' => 'Senin',
            'jam_mulai' => '07:00',
            'jam_selesai' => '08:30',
            'kelas' => 'XI PPLG 1',
            'mapel' => 'Informatika',
        ]);

        $this->actingAs($admin)
            ->post(route('admin.jadwal.store'), [
                'guru_email' => $guru->email,
                'hari' => 'Senin',
                'jam_mulai' => '08:00',
                'jam_selesai' => '09:00',
                'kelas' => 'XII PPLG 2',
                'mapel' => 'Pemrograman Web',
            ])
            ->assertSessionHasErrors('jam_mulai');

        $this->assertDatabaseCount('jadwals', 1);
    }

    public function test_teacher_only_sees_their_own_schedule(): void
    {
        $guru = $this->user('guru', 'guru@example.test');
        $other = $this->user('guru', 'other@example.test');

        Jadwal::query()->create([
            'guru_email' => $guru->email,
            'hari' => 'Selasa',
            'jam_mulai' => '07:00',
            'jam_selesai' => '08:30',
            'kelas' => 'XI PPLG 1',
            'mapel' => 'Informatika',
        ]);

        Jadwal::query()->create([
            'guru_email' => $other->email,
            'hari' => 'Rabu',
            'jam_mulai' => '09:00',
            'jam_selesai' => '10:30',
            'kelas' => 'XII PPLG 2',
            'mapel' => 'Pemrograman Web',
        ]);

        $this->actingAs($guru)
            ->get(route('guru.jadwal.index'))
            ->assertOk()
            ->assertSee('Informatika')
            ->assertDontSee('Pemrograman Web');
    }

    public function test_teacher_dashboard_counts_only_todays_schedule(): void
    {
        $guru = $this->user('guru', 'guru@example.test');
        $today = Jadwal::hariIni();

        Jadwal::query()->create([
            'guru_email' => $guru->email,
            'hari' => $today,
            'jam_mulai' => '07:00',
            'jam_selesai' => '08:30',
            'kelas' => 'XI PPLG 1',
            'mapel' => 'Informatika',
        ]);

        $this->actingAs($guru)
            ->get(route('guru.dashboard'))
            ->assertOk()
            ->assertSee('Jadwal Mengajar Hari Ini ('.$today.')')
            ->assertSee('Informatika');
    }

    public function test_principal_can_view_all_schedules(): void
    {
        $kepsek = $this->user('kepsek', 'kepsek@example.test');
        $guru = $this->user('guru', 'guru@example.test');

        Jadwal::query()->create([
            'guru_email' => $guru->email,
            'hari' => 'Kamis',
            'jam_mulai' => '07:00',
            'jam_selesai' => '08:30',
            'kelas' => 'XI PPLG 1',
            'mapel' => 'Informatika',
        ]);

        $this->actingAs($kepsek)
            ->get(route('kepsek.jadwal.index'))
            ->assertOk()
            ->assertSee('Informatika')
            ->assertSee($guru->nama);
    }

    public function test_teacher_cannot_manage_schedules(): void
    {
        $guru = $this->user('guru', 'guru@example.test');

        $this->actingAs($guru)
            ->get(route('admin.jadwal.index'))
            ->assertForbidden();
    }

    private function user(string $role, string $email): User
    {
        return User::query()->create([
            'nama' => ucfirst($role).' Test',
            'email' => $email,
            'password' => 'password',
            'role' => $role,
            'status' => 'aktif',
        ]);
    }
}
