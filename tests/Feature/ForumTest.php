<?php

namespace Tests\Feature;

use App\Models\ForumComment;
use App\Models\ForumPost;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ForumTest extends TestCase
{
    use RefreshDatabase;

    private function post1(): ForumPost
    {
        return ForumPost::query()->where('title', 'like', 'Berapa interval servis%')->firstOrFail();
    }

    public function test_guest_diarahkan_ke_login_saat_membuat_post(): void
    {
        $this->seed();

        $response = $this->post('/forum', [
            'category' => 'teknis',
            'title' => 'Judul uji',
            'body' => 'Isi uji.',
        ]);

        $response->assertRedirect(route('login', absolute: false));
        $this->assertDatabaseMissing('forum_posts', ['title' => 'Judul uji']);
    }

    public function test_guest_diarahkan_ke_login_saat_vote(): void
    {
        $this->seed();

        $response = $this->postJson('/forum/'.$this->post1()->id.'/vote', ['value' => 1]);

        $response->assertStatus(401);
    }

    public function test_member_dapat_membuat_postingan(): void
    {
        $this->seed();
        $raka = User::query()->where('email', 'raka@royalrecruite.id')->firstOrFail();

        $response = $this->actingAs($raka)->post('/forum', [
            'category' => 'touring',
            'title' => 'Rute touring uji coba F4',
            'body' => 'Isi diskusi rute touring uji coba.',
        ]);

        $response->assertRedirect(route('home').'#faq');
        $response->assertSessionHas('status');

        $this->assertDatabaseHas('forum_posts', [
            'title' => 'Rute touring uji coba F4',
            'user_id' => $raka->id,
            'category' => 'touring',
        ]);
    }

    public function test_validasi_post_menolak_kategori_tidak_valid(): void
    {
        $this->seed();
        $raka = User::query()->where('email', 'raka@royalrecruite.id')->firstOrFail();

        $response = $this->actingAs($raka)->post('/forum', [
            'category' => 'oplosan',
            'title' => 'Judul uji',
            'body' => 'Isi uji.',
        ]);

        $response->assertSessionHasErrors('category');
    }

    public function test_owner_dapat_mengedit_postingan_sendiri(): void
    {
        $this->seed();
        $raka = User::query()->where('email', 'raka@royalrecruite.id')->firstOrFail();
        $post = $this->post1(); // post owned by Raka

        $response = $this->actingAs($raka)->patch('/forum/'.$post->id, [
            'category' => 'teknis',
            'title' => 'Berapa interval servis berkala 350cc versi revisi?',
            'body' => $post->body,
        ]);

        $response->assertRedirect(route('home').'#faq');
        $this->assertDatabaseHas('forum_posts', [
            'id' => $post->id,
            'title' => 'Berapa interval servis berkala 350cc versi revisi?',
        ]);
    }

    public function test_member_lain_ditolak_mengedit_postingan(): void
    {
        $this->seed();
        $bima = User::query()->where('email', 'bima@royalrecruite.id')->firstOrFail();
        $post = $this->post1(); // owned by Raka

        $response = $this->actingAs($bima)->patch('/forum/'.$post->id, [
            'category' => 'teknis',
            'title' => 'Percobaan edit orang lain',
            'body' => $post->body,
        ]);

        $response->assertForbidden();
        $this->assertDatabaseMissing('forum_posts', ['title' => 'Percobaan edit orang lain']);
    }

    public function test_admin_dapat_menghapus_postingan_siapa_pun(): void
    {
        $this->seed();
        $admin = User::query()->where('email', 'admin@royalrecruite.id')->firstOrFail();
        $post = $this->post1(); // owned by Raka

        $response = $this->actingAs($admin)->delete('/forum/'.$post->id);

        $response->assertRedirect(route('home').'#faq');
        $this->assertSoftDeleted('forum_posts', ['id' => $post->id]);
    }

    public function test_member_dapat_komentar_dan_membalas(): void
    {
        $this->seed();
        $raka = User::query()->where('email', 'raka@royalrecruite.id')->firstOrFail();
        $post = $this->post1();

        $response = $this->actingAs($raka)->post('/forum/'.$post->id.'/comments', [
            'body' => 'Komentar pertama uji coba F4.',
        ]);
        $response->assertRedirect(route('home').'#faq');

        $comment = ForumComment::query()->where('body', 'Komentar pertama uji coba F4.')->firstOrFail();

        $response = $this->actingAs($raka)->post('/forum/'.$post->id.'/comments', [
            'body' => 'Balasan uji coba F4.',
            'parent_id' => $comment->id,
        ]);
        $response->assertRedirect(route('home').'#faq');

        $this->assertDatabaseHas('forum_comments', [
            'body' => 'Balasan uji coba F4.',
            'parent_id' => $comment->id,
        ]);
    }

    public function test_member_hanya_bisa_mengedit_komentar_sendiri(): void
    {
        $this->seed();
        $raka = User::query()->where('email', 'raka@royalrecruite.id')->firstOrFail();
        $bima = User::query()->where('email', 'bima@royalrecruite.id')->firstOrFail();
        $comment = ForumComment::query()->where('user_id', $bima->id)->firstOrFail();

        $response = $this->actingAs($raka)->patch('/comments/'.$comment->id, [
            'body' => 'Percobaan ubah komentar orang lain.',
        ]);
        $response->assertForbidden();

        $response = $this->actingAs($bima)->patch('/comments/'.$comment->id, [
            'body' => 'Komentar dirawat ulang oleh pemiliknya.',
        ]);
        $response->assertRedirect(route('home').'#faq');
        $this->assertDatabaseHas('forum_comments', [
            'id' => $comment->id,
            'body' => 'Komentar dirawat ulang oleh pemiliknya.',
            'is_edited' => true,
        ]);
    }

    public function test_vote_toggle_naik_turun_dan_berpindah_arah(): void
    {
        $this->seed();
        $raka = User::query()->where('email', 'raka@royalrecruite.id')->firstOrFail();
        $post = $this->post1(); // baseline upvotes 18. Raka made no vote on this post.
        $this->assertSame(18, (int) $post->upvotes);

        // First upvote: 18 -> 19
        $this->actingAs($raka)
            ->postJson('/forum/'.$post->id.'/vote', ['value' => 1])
            ->assertOk()
            ->assertJson(['upvotes' => 19, 'myVote' => 1]);

        // Toggle off: 19 -> 18
        $this->actingAs($raka)
            ->postJson('/forum/'.$post->id.'/vote', ['value' => 1])
            ->assertOk()
            ->assertJson(['upvotes' => 18, 'myVote' => null]);

        // Downvote: 18 -> 17
        $this->actingAs($raka)
            ->postJson('/forum/'.$post->id.'/vote', ['value' => -1])
            ->assertOk()
            ->assertJson(['upvotes' => 17, 'myVote' => -1]);

        $this->assertDatabaseHas('votes', [
            'user_id' => $raka->id,
            'votable_id' => $post->id,
            'votable_type' => 'post',
            'value' => -1,
        ]);
    }
}
