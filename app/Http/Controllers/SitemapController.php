<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\Ekskul;
use App\Models\Jurusan;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;

class SitemapController extends Controller
{
    /**
     * Peta situs untuk Google/Bing. Di-cache 1 jam supaya tidak membebani
     * hosting setiap kali crawler datang.
     */
    public function index(): Response
    {
        $xml = Cache::remember('sitemap', 3600, function (): string {
            $urls = collect([
                $this->url(route('home'), now(), '1.0', 'daily'),
                $this->url(route('tentang'), now(), '0.7', 'monthly'),
                $this->url(route('berita.index'), now(), '0.9', 'daily'),
                $this->url(route('galeri'), now(), '0.6', 'weekly'),
                $this->url(route('ekskul.index'), now(), '0.6', 'monthly'),
                $this->url(route('kontak'), now(), '0.5', 'yearly'),
            ]);

            Berita::query()
                ->published()
                ->orderByDesc('tanggal')
                ->get(['slug', 'updated_at'])
                ->each(function (Berita $berita) use ($urls): void {
                    $urls->push($this->url(
                        route('berita.show', $berita->slug),
                        $berita->updated_at,
                        '0.8',
                        'monthly',
                    ));
                });

            Ekskul::query()
                ->orderBy('nama')
                ->get(['slug', 'updated_at'])
                ->each(function (Ekskul $ekskul) use ($urls): void {
                    $urls->push($this->url(
                        route('ekskul.show', $ekskul->slug),
                        $ekskul->updated_at,
                        '0.6',
                        'monthly',
                    ));
                });

            Jurusan::query()
                ->orderBy('urutan')
                ->get(['slug', 'updated_at'])
                ->each(function (Jurusan $jurusan) use ($urls): void {
                    $urls->push($this->url(
                        route('jurusan.show', $jurusan->slug),
                        $jurusan->updated_at,
                        '0.7',
                        'monthly',
                    ));
                });

            return '<?xml version="1.0" encoding="UTF-8"?>'
                ."\n".'<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'
                ."\n".$urls->implode("\n")
                ."\n".'</urlset>';
        });

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }

    private function url(string $loc, ?\DateTimeInterface $lastmod, string $priority, string $changefreq): string
    {
        $lastmod = $lastmod?->format('Y-m-d') ?? now()->format('Y-m-d');

        return '  <url>'
            .'<loc>'.e($loc).'</loc>'
            .'<lastmod>'.$lastmod.'</lastmod>'
            .'<changefreq>'.$changefreq.'</changefreq>'
            .'<priority>'.$priority.'</priority>'
            .'</url>';
    }

    /**
     * robots.txt dinamis supaya alamat sitemap selalu mengikuti APP_URL
     * (tidak perlu diedit manual saat pindah domain).
     */
    public function robots(): Response
    {
        $lines = [
            'User-agent: *',
            'Allow: /',
            'Disallow: /admin',
            'Disallow: /guru',
            'Disallow: /kepsek',
            'Disallow: /profil',
            'Disallow: /login',
            'Disallow: /dashboard',
            'Disallow: /up',
            '',
            'Sitemap: '.url('/sitemap.xml'),
            '',
        ];

        return response(implode("\n", $lines), 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }
}
