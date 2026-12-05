<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\ForumPost;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminForumTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::query()->where('email', 'admin@royalrecruite.id')->firstOrFail();
    }

    private function unpinnedPost(): ForumPost
    {
        return ForumPost::query()->where('is_pinned', false)->firstOrFail();
    }

    public function test_non_admin_mendapat_403_di_forum_dispatch(): void
    {
        $this->seed();
        $raka = User::query()->where('email', 'raka@royalrecruite.id')->firstOrFail();

        $this->actingAs($raka)->get('/admin/forum')->assertStatus(403);
    }

    public function test_admin_dapat_melihat_daftar_post_termasuk_flagged(): void
    {
        $this->seed();

        $response = $this->actingAs($this->admin())->get('/admin/forum');

        $response->assertOk();
        $response->assertSee('Dispatch Forum');
        $response->assertSee('interval servis');
        $this->assertDatabaseCount('forum_posts', 4);
    }

    public function test_admin_dapat_menyematkan_dan_melepas_sematan_post(): void
    {
        $this->seed();
        $post = $this->unpinnedPost();

        $this->actingAs($this->admin())
            ->post('/admin/forum/'.$post->id.'/pin')
            ->assertRedirect('/admin/forum');

        $this->assertTrue($post->fresh()->is_pinned);

        $this->post('/admin/forum/'.$post->id.'/pin');

        $this->assertFalse($post->fresh()->is_pinned);
    }

    public function test_admin_dapat_melaporkan_dan_melepas_tanda_pelanggaran(): void
    {
        $this->seed();
        $post = $this->unpinnedPost();

        $this->actingAs($this->admin())
            ->post('/admin/forum/'.$post->id.'/flag')
            ->assertRedirect('/admin/forum');

        $this->assertTrue($post->fresh()->is_flagged);

        $this->post('/admin/forum/'.$post->id.'/flag');

        $this->assertFalse($post->fresh()->is_flagged);
    }

    public function test_admin_dapat_memberi_jawaban_resmi(): void
    {
        $this->seed();
        $post = $this->unpinnedPost();

        $response = $this->actingAs($this->admin())
            ->post('/admin/forum/'.$post->id.'/reply', [
                'official_reply' => 'SOP konvoi terbaru berlaku mulai minggu depan.',
            ]);

        $response->assertRedirect('/admin/forum');
        $response->assertSessionHas('status');
        $this->assertSame(
            'SOP konvoi terbaru berlaku mulai minggu depan.',
            $post->fresh()->official_reply
        );
    }

    public function test_admin_dapat_menghapus_post_secara_lunak(): void
    {
        $this->seed();
        $post = $this->unpinnedPost();

        $response = $this->actingAs($this->admin())
            ->delete('/admin/forum/'.$post->id);

        $response->assertRedirect('/admin/forum');
        $this->assertSoftDeleted('forum_posts', ['id' => $post->id]);
    }

    public function test_admin_dapat_membuat_pengumuman_tersemat(): void
    {
        $this->seed();
        $admin = $this->admin();

        $response = $this->actingAs($admin)
            ->post('/admin/forum/announcements', [
                'title' => 'Aturan Konvoi Nusantara Ride',
                'body' => 'Wajib full-face, road captain, dan sweeper di tiap formasi.',
            ]);

        $response->assertRedirect('/admin/forum');
        $response->assertSessionHas('status');
        $this->assertDatabaseHas('announcements', [
            'title' => 'Aturan Konvoi Nusantara Ride',
            'user_id' => $admin->id,
            'is_pinned' => true,
        ]);
    }

    public function test_pengumuman_gagal_tanpa_isi(): void
    {
        $this->seed();

        $this->actingAs($this->admin())
            ->post('/admin/forum/announcements', ['title' => '', 'body' => ''])
            ->assertSessionHasErrors(['title', 'body']);

        $this->assertDatabaseCount('announcements', 3);
    }
}
