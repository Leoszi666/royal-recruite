<?php

namespace Tests\Feature;

use App\Models\Chapter;
use App\Models\ForumPost;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ForumThrottleTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::query()->where('email', 'admin@royalrecruite.id')->firstOrFail();
    }

    public function test_post_forum_dithrottle_setelah_batas_per_menit(): void
    {
        $this->seed();
        config(['royalrecruite.rate_limits.forum_writes' => 3]);

        $payload = [
            'category' => 'teknis',
            'title' => 'Uji throttle forum',
            'body' => 'Isi uji throttle.',
        ];

        foreach (range(1, 3) as $i) {
            $this->actingAs($this->admin())
                ->post('/forum', [...$payload, 'title' => 'Uji throttle forum '.$i])
                ->assertRedirect(route('home').'#faq');
        }

        // The <x-flash> component in the public layout renders the success flash.
        $this->get('/')
            ->assertOk()
            ->assertSee('Postingan forum berhasil dipublikasikan.');

        $this->actingAs($this->admin())
            ->post('/forum', $payload)
            ->assertStatus(429);
    }

    public function test_vote_dithrottle_setelah_batas_per_menit(): void
    {
        $this->seed();
        config(['royalrecruite.rate_limits.forum_votes' => 2]);

        $post = ForumPost::query()->firstOrFail();

        foreach ([1, -1] as $value) {
            $this->actingAs($this->admin())
                ->postJson("/forum/{$post->id}/vote", ['value' => $value])
                ->assertOk();
        }

        $this->actingAs($this->admin())
            ->postJson("/forum/{$post->id}/vote", ['value' => 1])
            ->assertStatus(429);
    }

    public function test_pengajuan_gabung_dithrottle_per_menit(): void
    {
        $this->seed();
        config(['royalrecruite.rate_limits.join_form' => 2]);

        $chapter = Chapter::query()->where('code', 'BDG')->firstOrFail();

        $payload = [
            'phone' => '081234567890',
            'bike' => 'Classic 350',
            'chapter_id' => $chapter->id,
            'password' => 'password-rahasia',
            'password_confirmation' => 'password-rahasia',
        ];

        foreach (['satu', 'dua'] as $suffix) {
            $this->post('/join-request', [
                ...$payload,
                'name' => 'Rider Uji Throttle '.$suffix,
                'email' => 'throttle-'.$suffix.'@contoh.id',
            ])
                ->assertRedirect(route('home').'#iuran');
        }

        $this->post('/join-request', [
            ...$payload,
            'name' => 'Rider Uji Throttle Tiga',
            'email' => 'throttle-tiga@contoh.id',
        ])->assertStatus(429);
    }
}
