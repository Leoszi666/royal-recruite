<?php

namespace Tests\Feature;

use App\Models\Chapter;
use App\Models\Event;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LandingTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_melihat_semua_section_landing(): void
    {
        $this->seed();

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('PURE RIDING NUSANTARA');
        $response->assertSee('Rides & upcoming events');
        $response->assertSee('Chapters & Riders');
        $response->assertSee('Rider Pass');
        $response->assertSee('Rider Forum');
        $response->assertSee('Raka Pratama');
        $response->assertSee('Dapatkan Membership');
        $response->assertSee('klik untuk detail lokasi');
    }

    public function test_landing_menampilkan_event_masa_depan_dan_forum(): void
    {
        $this->seed();

        $chapter = Chapter::query()->where('code', 'BDG')->firstOrFail();

        Event::create([
            'chapter_id' => $chapter->id,
            'title' => 'Uji Konvoi Landing',
            'subtitle' => 'CHAPTER BANDUNG',
            'vol_number' => 99,
            'event_date' => now()->addDays(14),
            'location' => 'Lembang, Bandung',
            'maps_url' => 'https://maps.google.com/?q=Lembang',
            'image_path' => 'assets/tours-new.webp',
            'description' => 'Event uji render landing page.',
            'is_published' => true,
        ]);

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Uji Konvoi Landing');
        $response->assertSee('Lembang, Bandung');
        $response->assertSee('Berapa interval servis', false);
        $response->assertSee('ganti oli mesin berkala 350cc?', false);
    }

    public function test_member_login_melihat_status_membership_pada_landing(): void
    {
        $this->seed();

        $user = User::query()->where('email', 'raka@royalrecruite.id')->firstOrFail();

        $response = $this->actingAs($user)->get('/');

        $response->assertOk();
        $response->assertSee('RR-BDG-001');
        $response->assertSee('Perpanjang Membership');
    }
}
