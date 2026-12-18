<?php

namespace Tests\Feature;

use App\Models\Ekskul;
use App\Models\EkskulFoto;
use App\Models\Galeri;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomeHeroTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_hero_falls_back_to_default_images_when_no_photos_uploaded(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee("background-image: url('".asset('images/hero-1.jpg')."')", false)
            ->assertSee('data-bg="'.asset('images/hero-1.jpg').'"', false)
            ->assertSee('data-bg="'.asset('images/hero-2.jpg').'"', false)
            ->assertSee('data-bg="'.asset('images/hero-3.jpg').'"', false)
            ->assertSee('class="dot active"', false);
    }

    public function test_homepage_hero_rotates_through_uploaded_gallery_and_ekskul_photos(): void
    {
        // Isi cache dulu dengan gambar bawaan untuk memastikan unggahan baru ikut membersihkan cache hero.
        $this->get(route('home'))->assertOk()->assertSee('images/hero-1.jpg', false);

        $lama = Galeri::query()->create([
            'judul' => 'Kegiatan Lama',
            'kategori' => 'kegiatan',
            'gambar' => 'uploads/galeri/lama.jpg',
        ]);
        $baru = Galeri::query()->create([
            'judul' => 'Upacara Bendera',
            'kategori' => 'upacara',
            'gambar' => 'uploads/galeri/baru.jpg',
        ]);

        $ekskul = Ekskul::query()->create([
            'nama' => 'Pramuka',
            'kategori' => 'Organisasi',
            'deskripsi' => 'Belajar kepemimpinan.',
        ]);
        $foto = EkskulFoto::query()->create([
            'ekskul_id' => $ekskul->id,
            'gambar' => 'uploads/ekskul/galeri/latihan.jpg',
            'keterangan' => 'Latihan Rutin',
            'urutan' => 1,
        ]);

        $response = $this->get(route('home'))->assertOk();

        $response
            ->assertSee("background-image: url('".asset($baru->gambar)."')", false)
            ->assertSee('data-bg="'.asset($baru->gambar).'"', false)
            ->assertSee('data-bg="'.asset($lama->gambar).'"', false)
            ->assertSee('data-bg="'.asset($foto->gambar).'"', false)
            ->assertSee('Tampilkan foto 1: Upacara Bendera', false)
            ->assertSee('Tampilkan foto 3: Latihan Rutin', false)
            ->assertSee('<link rel="preload" as="image" href="'.asset($baru->gambar).'"', false)
            ->assertDontSee(asset('images/hero-1.jpg'), false);

        $html = (string) $response->getContent();
        $this->assertSame(3, substr_count($html, 'data-bg="'));
        $this->assertLessThan(strpos($html, asset($lama->gambar)), strpos($html, asset($baru->gambar)));
    }
}
