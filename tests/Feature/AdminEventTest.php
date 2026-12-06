<?php

namespace Tests\Feature;

use App\Models\Chapter;
use App\Models\Event;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminEventTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::query()->where('email', 'admin@royalrecruite.id')->firstOrFail();
    }

    private function validPayload(): array
    {
        $chapter = Chapter::query()->where('code', 'BDG')->firstOrFail();

        return [
            'title' => 'Sunmori Uji F5',
            'chapter_id' => $chapter->id,
            'subtitle' => 'CHAPTER BANDUNG',
            'vol_number' => 9,
            'event_date' => '2027-03-01',
            'meeting_point' => 'Tikum Uji F5',
            'location' => 'Lembang, Bandung',
            'maps_url' => null,
            'description' => 'Deskripsi uji coba F5.',
            'is_published' => true,
        ];
    }

    public function test_guest_diarahkan_ke_login_saat_akses_admin_events(): void
    {
        $this->seed();

        $this->get('/admin/events')->assertRedirect(route('login', absolute: false));
    }

    public function test_non_admin_mendapat_403(): void
    {
        $this->seed();
        $raka = User::query()->where('email', 'raka@royalrecruite.id')->firstOrFail();

        $this->actingAs($raka)->get('/admin/events')->assertStatus(403);
        $this->actingAs($raka)->post('/admin/events', $this->validPayload())->assertStatus(403);
    }

    public function test_admin_dapat_melihat_daftar_event(): void
    {
        $this->seed();

        $response = $this->actingAs($this->admin())->get('/admin/events');

        $response->assertOk();
        $response->assertSee('Sunmori Dago – Ciater');
        $response->assertSee('Rides & Events');

        // The edit button payload must be attribute-safe JSON.parse('...') —
        // raw JSON braces inside the @click attribute break the Alpine binding.
        preg_match_all('/@click="([^"]*)"/', $response->getContent(), $matches);
        $editClicks = array_filter($matches[1], fn (string $click) => str_contains($click, 'openEdit('));
        $this->assertNotEmpty($editClicks);
        foreach ($editClicks as $click) {
            $this->assertStringContainsString('JSON.parse(', $click);
            $this->assertStringNotContainsString('{"', $click);
        }
    }

    public function test_admin_dapat_membuat_event_baru(): void
    {
        $this->seed();

        $response = $this->actingAs($this->admin())->post('/admin/events', $this->validPayload());

        $response->assertRedirect('/admin/events');
        $response->assertSessionHas('status');
        $this->assertDatabaseHas('events', [
            'title' => 'Sunmori Uji F5',
            'vol_number' => 9,
            'is_published' => true,
        ]);
    }

    public function test_admin_dapat_mengubah_event(): void
    {
        $this->seed();
        $event = Event::query()->where('title', 'Sunmori Dago – Ciater')->firstOrFail();
        $payload = $this->validPayload();
        $payload['title'] = 'Sunmori Dago – Ciater (Edit)';
        $payload['vol_number'] = 12;

        $response = $this->actingAs($this->admin())->patch('/admin/events/'.$event->id, $payload);

        $response->assertRedirect('/admin/events');
        $this->assertDatabaseHas('events', [
            'id' => $event->id,
            'title' => 'Sunmori Dago – Ciater (Edit)',
            'vol_number' => 12,
        ]);
        // The admin form no longer sends image_path. An edit keeps the current photo.
        $this->assertSame('assets/classic-chrome-d.jpg', $event->fresh()->image_path);
    }

    public function test_admin_dapat_menghapus_event(): void
    {
        $this->seed();
        $event = Event::query()->where('title', 'Sunmori Dago – Ciater')->firstOrFail();

        $response = $this->actingAs($this->admin())->delete('/admin/events/'.$event->id);

        $response->assertRedirect('/admin/events');
        $this->assertDatabaseMissing('events', ['id' => $event->id]);
    }

    public function test_admin_dapat_mengubah_status_terbit_event(): void
    {
        $this->seed();
        $event = Event::query()->where('title', 'Sunmori Dago – Ciater')->firstOrFail();
        $this->assertTrue($event->is_published);

        $this->actingAs($this->admin())
            ->post('/admin/events/'.$event->id.'/toggle-publish')
            ->assertRedirect('/admin/events');

        $this->assertFalse($event->fresh()->is_published);
    }

    public function test_validasi_gagal_tanpa_judul(): void
    {
        $this->seed();
        $payload = $this->validPayload();
        $payload['title'] = '';

        $this->actingAs($this->admin())
            ->post('/admin/events', $payload)
            ->assertSessionHasErrors('title');

        $this->assertDatabaseMissing('events', ['location' => 'Lembang, Bandung']);
    }
}
