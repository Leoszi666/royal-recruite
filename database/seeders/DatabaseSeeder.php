<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            ChapterSeeder::class,
            UserAndMemberSeeder::class,
            EventSeeder::class,
            HeroSlideSeeder::class,
            AnnouncementSeeder::class,
            ForumSeeder::class,
            SiteSettingSeeder::class,
        ]);
    }
}
