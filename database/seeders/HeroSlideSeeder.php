<?php

namespace Database\Seeders;

use App\Models\HeroSlide;
use Illuminate\Database\Seeder;

class HeroSlideSeeder extends Seeder
{
    public function run(): void
    {
        $slides = [
            [
                'image_path' => 'assets/moto-himalayan-batch1-and-2.jpg',
                'title' => 'PURE RIDING NUSANTARA',
                'description' => 'Wadah kebersamaan pengendara Royal Enfield lintas kota di Indonesia. Berbagi rute touring, merawat persaudaraan, dan berkendara tanpa sekat dari barat hingga timur Nusantara.',
                'sort_order' => 1,
            ],
            [
                'image_path' => 'assets/hero_sliding_banner_enhanced_16_9.jpeg',
                'title' => 'RIDE THE LONG WAY',
                'description' => 'Rute touring panjang lintas pulau — komunitas siap mengawal, dari Sabang sampai Papua.',
                'sort_order' => 2,
            ],
            [
                'image_path' => 'assets/adventure-thumbnail.jpg',
                'title' => 'BROTHERHOOD ON TWO WHEELS',
                'description' => 'Persaudaraan di atas dua roda — kopdar, sunmori, dan touring bersama se-Indonesia.',
                'sort_order' => 3,
            ],
        ];

        foreach ($slides as $slide) {
            HeroSlide::create($slide);
        }
    }
}
