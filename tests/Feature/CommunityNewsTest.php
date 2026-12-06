<?php

namespace Tests\Feature;

use App\Models\Chapter;
use App\Models\ForumPost;
use App\Models\Member;
use App\Models\RenewalRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class CommunityNewsTest extends TestCase
{
    use RefreshDatabase;

    private Chapter $chapter;

    protected function setUp(): void
    {
        parent::setUp();

        $this->chapter = Chapter::firstOrCreate(
            ['code' => 'BDG'],
            [
                'name' => 'Bandung',
                'city' => 'Bandung',
                'region' => 'Jawa Barat',
                'basecamp' => 'Garasi 350, Cisangkuy',
                'is_active' => true,
            ]
        );
    }

    public function test_tamu_tidak_melihat_kabar_komunitas(): void
    {
        $this->get('/')->assertOk()
            ->assertDontSee('Kabar Komunitas')
            ->assertDontSee('Buka Kabar Komunitas');
    }

    public function test_member_melihat_kabar_komunitas(): void
    {
        $this->seed();

        $raka = User::query()->where('email', 'raka@royalrecruite.id')->firstOrFail();

        $this->actingAs($raka)->get('/')->assertOk()
            ->assertSee('Kabar Komunitas');
    }

    public function test_member_menerima_kabar_perpanjangan_disetujui(): void
    {
        Carbon::setTestNow(Carbon::create(2026, 12, 5));

        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $user = User::factory()->create(['role' => User::ROLE_MEMBER]);
        $member = Member::create([
            'user_id' => $user->id,
            'chapter_id' => $this->chapter->id,
            'name' => 'Andi Saputra',
            'phone' => '0812-3456-7890',
            'bike' => 'Classic 350',
            'member_code' => 'RR-BDG-001',
            'joined_at' => '2026-01-10',
        ]);
        $member->cards()->create([
            'card_number' => 'RR-BDG-001',
            'issued_at' => '2026-01-10',
            'expired_at' => '2027-01-10',
            'status' => 'active',
        ]);
        $renewal = RenewalRequest::create([
            'member_id' => $member->id,
            'proof_path' => 'renewals/contoh.png',
            'status' => RenewalRequest::STATUS_PENDING,
        ]);

        $this->actingAs($admin)->post("/admin/renewals/{$renewal->id}/approve")->assertRedirect();

        $this->actingAs($user)->get('/')->assertOk()
            ->assertSee('Perpanjangan Disetujui')
            ->assertSee('diperpanjang hingga 10 January 2028');
    }

    public function test_member_menerima_kabar_perpanjangan_ditolak(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $user = User::factory()->create(['role' => User::ROLE_MEMBER]);
        $member = Member::create([
            'user_id' => $user->id,
            'chapter_id' => $this->chapter->id,
            'name' => 'Andi Saputra',
            'phone' => '0812-3456-7890',
            'bike' => 'Classic 350',
            'member_code' => 'RR-BDG-001',
            'joined_at' => '2026-01-10',
        ]);
        $member->cards()->create([
            'card_number' => 'RR-BDG-001',
            'issued_at' => '2026-01-10',
            'expired_at' => '2027-01-10',
            'status' => 'active',
        ]);
        $renewal = RenewalRequest::create([
            'member_id' => $member->id,
            'proof_path' => 'renewals/contoh.png',
            'status' => RenewalRequest::STATUS_PENDING,
        ]);

        $this->actingAs($admin)
            ->post("/admin/renewals/{$renewal->id}/reject", ['note' => 'Bukti tidak jelas'])
            ->assertRedirect();

        $this->actingAs($user)->get('/')->assertOk()
            ->assertSee('Perpanjangan Ditolak')
            ->assertSee('Alasan: Bukti tidak jelas');
    }

    public function test_member_menerima_kabar_post_forum_dihapus(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $author = User::factory()->create(['role' => User::ROLE_MEMBER]);
        $post = ForumPost::create([
            'user_id' => $author->id,
            'category' => 'teknis',
            'title' => 'Cara setel ulang rantai',
            'body' => 'Bagaimana langkah yang benar?',
        ]);

        $this->actingAs($admin)->delete("/admin/forum/{$post->id}")->assertRedirect();

        $this->assertSoftDeleted('forum_posts', ['id' => $post->id]);
        $this->actingAs($author)->get('/')->assertOk()
            ->assertSee('Post Forum Dihapus')
            ->assertSee('Cara setel ulang rantai');
    }

    public function test_hapus_post_sendiri_tidak_membuat_kabar(): void
    {
        $author = User::factory()->create(['role' => User::ROLE_MEMBER]);
        $post = ForumPost::create([
            'user_id' => $author->id,
            'category' => 'teknis',
            'title' => 'Catatan perjalanan',
            'body' => 'Cerita sunmori.',
        ]);

        $this->actingAs($author)->delete("/forum/{$post->id}")->assertRedirect();

        $this->assertSoftDeleted('forum_posts', ['id' => $post->id]);
        $this->assertDatabaseCount('member_notices', 0);
    }
}
