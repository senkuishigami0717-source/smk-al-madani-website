<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactInfoTest extends TestCase
{
    use RefreshDatabase;

    public function test_contact_numbers_are_shown_on_homepage_footer(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('(0262) 5709248')
            ->assertSee('WA: 0821-1481-0277')
            ->assertSee('HP/WA: 0822-1660-8244')
            ->assertSee('tel:02625709248', false)
            ->assertDontSee('0911 311789');
    }

    public function test_footer_shows_school_motto_instead_of_old_tagline(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('NPSN 69888462')
            ->assertSee('BERKARYA, KERJA SAMA DAN RASA MEMILIKI')
            ->assertDontSee('BERKARAKTER, KUAT DAN CERDAS');
    }

    public function test_homepage_and_contact_page_link_to_the_official_tiktok_account(): void
    {
        foreach ([route('home'), route('kontak')] as $url) {
            $this->get($url)
                ->assertOk()
                ->assertSee('https://www.tiktok.com/@madanigrt_', false)
                ->assertSee('@madanigrt_')
                ->assertDontSee('tiktok.com/@smkalmadanigarut', false);
        }
    }

    public function test_contact_page_shows_all_phone_and_whatsapp_numbers(): void
    {
        $this->get(route('kontak'))
            ->assertOk()
            ->assertSee('Telp:')
            ->assertSee('(0262) 5709248')
            ->assertSee('0821-1481-0277')
            ->assertSee('0822-1660-8244')
            ->assertSee('tel:02625709248', false)
            ->assertSee('wa.me/6282114810277', false)
            ->assertSee('wa.me/6282216608244', false)
            ->assertDontSee('0911 311789');
    }
}
