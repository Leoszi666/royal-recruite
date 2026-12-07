<?php

namespace Database\Seeders;

use App\Models\Chapter;
use Illuminate\Database\Seeder;

class ChapterSeeder extends Seeder
{
    public function run(): void
    {
        $chapters = [
            ['code' => 'BDG', 'name' => 'Bandung', 'city' => 'Bandung', 'basecamp' => 'Garasi 350 Cisangkuy'],
            ['code' => 'JKT', 'name' => 'Jakarta', 'city' => 'Jakarta', 'basecamp' => 'Kemang Timur Pitstop'],
            ['code' => 'YGY', 'name' => 'Yogyakarta', 'city' => 'Yogyakarta', 'basecamp' => 'Kopi Sawah Palagan'],
            ['code' => 'SBY', 'name' => 'Surabaya', 'city' => 'Surabaya', 'basecamp' => 'Warung Besi Tua Gubeng'],
            ['code' => 'BAL', 'name' => 'Bali', 'city' => 'Denpasar', 'basecamp' => 'Sanur Pitstop Bypass'],
            ['code' => 'MKS', 'name' => 'Makassar', 'city' => 'Makassar', 'basecamp' => 'Warkop Daeng Tanjung Bunga'],
        ];

        foreach ($chapters as $chapter) {
            Chapter::firstOrCreate(['code' => $chapter['code']], $chapter);
        }
    }
}
