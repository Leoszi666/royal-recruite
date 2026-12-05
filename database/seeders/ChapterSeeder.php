<?php

namespace Database\Seeders;

use App\Models\Chapter;
use Illuminate\Database\Seeder;

class ChapterSeeder extends Seeder
{
    public function run(): void
    {
        $chapters = [
            ['code' => 'BDG', 'name' => 'Bandung', 'city' => 'Bandung', 'region' => 'Jawa Barat', 'basecamp' => 'Garasi 350 Cisangkuy'],
            ['code' => 'JKT', 'name' => 'Jakarta', 'city' => 'Jakarta', 'region' => 'DKI Jakarta', 'basecamp' => 'Kemang Timur Pitstop'],
            ['code' => 'YGY', 'name' => 'Yogyakarta', 'city' => 'Yogyakarta', 'region' => 'DI Yogyakarta', 'basecamp' => 'Kopi Sawah Palagan'],
            ['code' => 'SBY', 'name' => 'Surabaya', 'city' => 'Surabaya', 'region' => 'Jawa Timur', 'basecamp' => 'Warung Besi Tua Gubeng'],
            ['code' => 'BAL', 'name' => 'Bali', 'city' => 'Denpasar', 'region' => 'Bali', 'basecamp' => 'Sanur Pitstop Bypass'],
            ['code' => 'MKS', 'name' => 'Makassar', 'city' => 'Makassar', 'region' => 'Sulawesi Selatan', 'basecamp' => 'Warkop Daeng Tanjung Bunga'],
        ];

        foreach ($chapters as $chapter) {
            Chapter::firstOrCreate(['code' => $chapter['code']], $chapter);
        }
    }
}
