<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\User;
use Illuminate\Database\Seeder;

class AnnouncementSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->where('role', User::ROLE_ADMIN)->firstOrFail();

        $announcements = [
            [
                'title' => 'Jadwal Sunmori Dago – Ciater',
                'body' => 'Minggu, 14 Des 2026 pukul 06:00 WIB. Tikum di Garasi 350 Cisangkuy.',
                'is_pinned' => true,
                'published_at' => now()->subHours(2),
            ],
            [
                'title' => 'Jambore Nasional Royal Recruite 2027',
                'body' => 'Registrasi awal untuk chapter Jawa, Bali, dan Sulawesi dibuka minggu depan.',
                'is_pinned' => false,
                'published_at' => now()->subDays(1),
            ],
            [
                'title' => 'Pembukaan Rider Pass Periode 2026–2027',
                'body' => 'Perpanjangan kartu member dan patch tahunan kini dapat dikonfirmasi langsung melalui menu Rider Pass.',
                'is_pinned' => false,
                'published_at' => now()->subDays(3),
            ],
        ];

        foreach ($announcements as $announcement) {
            Announcement::create($announcement + ['user_id' => $admin->id]);
        }
    }
}
