<?php

namespace Database\Seeders;

use App\Models\Chapter;
use App\Models\ForumComment;
use App\Models\ForumPost;
use App\Models\User;
use App\Models\Vote;
use Illuminate\Database\Seeder;

class ForumSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::query()->where('role', User::ROLE_MEMBER)->get()->keyBy(fn (User $u) => str($u->name)->before(' ')->lower()->toString());
        $chapters = Chapter::query()->get()->keyBy('name');

        // faq-1 — Technical category. Solved.
        $post1 = ForumPost::create([
            'user_id' => $users['raka']->id,
            'chapter_id' => $chapters['Bandung']->id,
            'category' => 'teknis',
            'title' => 'Berapa interval servis & ganti oli mesin berkala 350cc?',
            'body' => 'Penggantian oli rutin disarankan setiap 3.000–5.000 km menggunakan spesifikasi 15W-50 JASO MA2 (kapasitas 1,7L tanpa filter). Cek celah klep setiap 10.000 km agar suara mesin tetap halus saat turing jauh.',
            'upvotes' => 18,
            'is_solved' => true,
            'views' => 342,
        ]);

        $comment1 = $this->comment($post1, $users['bima'], 'Setuju, saya pribadi ganti tiap 3.500 km kalau sering kena macet dalam kota. Filter oli sekalian ganti tiap 2x ganti oli.', 14);
        $this->comment($post1, $users['aditya'], 'Jangan lupa cek gasket baut tap oli juga ya om, biasanya mulai getas di km 15.000.', 6, $comment1);

        // faq-2 — Membership category. Solved with an official reply.
        $post2 = ForumPost::create([
            'user_id' => $users['dimas']->id,
            'chapter_id' => $chapters['Jakarta']->id,
            'category' => 'keanggotaan',
            'title' => 'Apa saja syarat registrasi chapter lokal Royal Recruite?',
            'body' => 'Cukup memiliki unit Royal Enfield tipe apa saja, mengisi formulir Gabung Chapter di portal ini, dan mengikuti minimal 1 kali kopdar atau Sunmori bersama chapter domisili.',
            'upvotes' => 12,
            'is_solved' => true,
            'official_reply' => 'Dikonfirmasi pengurus: syarat keanggotaan sesuai ketentuan chapter dan RIDER PASS diterbitkan setelah akun diverifikasi admin. — Royal Recruite HQ',
            'views' => 511,
        ]);

        $this->comment($post2, $users['nadia'], 'Kalau domisili masih pindah-pindah antara Jakarta dan Bandung, bisa gabung salah satu dulu lalu tetap ikut Sunmori lintas chapter.', 5);

        // faq-3 — Touring category. Not solved.
        $post3 = ForumPost::create([
            'user_id' => $users['putu']->id,
            'chapter_id' => $chapters['Bali']->id,
            'category' => 'touring',
            'title' => 'Rekomendasi ban touring untuk jalur lintas selatan Jawa?',
            'body' => 'Untuk aspal basah dan sedikit makadam, kombinasi ban sport-touring atau dual-purpose ringan cukup stabil. Jaga tekanan di 30 PSI depan dan 32 PSI belakang.',
            'upvotes' => 24,
            'is_solved' => false,
            'views' => 289,
        ]);

        $this->comment($post3, $users['bagas'], 'Minggu lalu lewat Pacitan–Gunungkidul pakai 80/20 aman banget, apalagi pas masuk tikungan basah sore hari.', 9);

        // faq-4 — Touring category. Solved.
        ForumPost::create([
            'user_id' => $users['gede']->id,
            'chapter_id' => $chapters['Bali']->id,
            'category' => 'touring',
            'title' => 'Bagaimana cara ikut jadwal Sunmori akhir pekan?',
            'body' => 'Cek pengumuman di ikon lonceng kanan atas setiap hari Kamis. Tidak perlu daftar rumit—cukup hadir di titik kumpul dengan helm SNI/ECE dan sepatu tertutup.',
            'upvotes' => 9,
            'is_solved' => true,
            'views' => 176,
        ]);

        // Sample vote rows. The score shows through the upvotes cache column.
        Vote::create(['user_id' => $users['bima']->id, 'votable_id' => $post1->id, 'votable_type' => 'post', 'value' => 1]);
        Vote::create(['user_id' => $users['dimas']->id, 'votable_id' => $post1->id, 'votable_type' => 'post', 'value' => 1]);
        Vote::create(['user_id' => $users['raka']->id, 'votable_id' => $post3->id, 'votable_type' => 'post', 'value' => 1]);
        Vote::create(['user_id' => $users['nadia']->id, 'votable_id' => $comment1->id, 'votable_type' => 'comment', 'value' => 1]);
    }

    private function comment(ForumPost $post, User $user, string $body, int $upvotes, ?ForumComment $parent = null): ForumComment
    {
        return ForumComment::create([
            'forum_post_id' => $post->id,
            'user_id' => $user->id,
            'parent_id' => $parent?->id,
            'body' => $body,
            'upvotes' => $upvotes,
        ]);
    }
}
