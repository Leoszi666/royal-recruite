<?php

namespace Database\Seeders;

use App\Models\Chapter;
use App\Models\Event;
use Illuminate\Database\Seeder;

class EventSeeder extends Seeder
{
    public function run(): void
    {
        $chapters = Chapter::query()->get()->keyBy('code');

        $events = [
            [
                'code' => 'BDG',
                'title' => 'Sunmori Dago – Ciater',
                'vol_number' => 7,
                'event_date' => '2026-12-14',
                'meeting_point' => 'Garasi 350 Cisangkuy',
                'location' => 'Dago – Ciater, Bandung',
                'image_path' => 'assets/classic-chrome-d.jpg',
                'description' => 'Sunmori santai menembus kendingan Dago sampai perkebunan Ciater.',
            ],
            [
                'code' => 'JKT',
                'title' => 'Sunmori Serpong – Puncak',
                'vol_number' => 1,
                'event_date' => '2027-01-10',
                'meeting_point' => 'Kemang Timur Pitstop',
                'location' => 'Serpong – Puncak, Jabodetabek',
                'image_path' => 'assets/tours-new.webp',
                'description' => 'Konvoi pagi menyusuri jalur menanjak menuju Puncak.',
            ],
            [
                'code' => 'SBY',
                'title' => 'Lautan Pasir Bromo',
                'vol_number' => 2,
                'event_date' => '2027-01-17',
                'meeting_point' => 'Warung Besi Tua Gubeng',
                'location' => 'Bromo, Probolinggo',
                'image_path' => 'assets/himalayan.jpg',
                'description' => 'Ekspedisi sunrise lautan pasir Bromo — cold start sebelum subuh.',
            ],
            [
                'code' => 'YGY',
                'title' => 'Turing Lintas Selatan',
                'vol_number' => 5,
                'event_date' => '2026-11-22',
                'meeting_point' => 'Kopi Sawah Palagan',
                'location' => 'Jalur Lintas Selatan, Yogyakarta',
                'image_path' => 'assets/moto-himalayan-2020.jpg',
                'description' => 'Turing dua hari jalur selatan: Pacitan – Gunungkidul.',
            ],
            [
                'code' => 'BAL',
                'title' => 'Morning Ride Kintamani',
                'vol_number' => 3,
                'event_date' => '2026-11-08',
                'meeting_point' => 'Sanur Pitstop Bypass',
                'location' => 'Kintamani, Bali',
                'image_path' => 'assets/hero_sliding_banner_enhanced_16_9.jpeg',
                'description' => 'Morning ride ke danau & kaldera Kintamani.',
            ],
            [
                'code' => 'SBY',
                'title' => 'Gowes Malang – Bromo',
                'vol_number' => 3,
                'event_date' => '2027-02-07',
                'meeting_point' => 'Warung Besi Tua Gubeng',
                'location' => 'Malang – Bromo, Jawa Timur',
                'image_path' => 'assets/adventure-thumbnail.jpg',
                'description' => 'Touring ringan Malang – Bromo untuk member baru.',
            ],
        ];

        foreach ($events as $event) {
            Event::create([
                'chapter_id' => $chapters[$event['code']]->id,
                'title' => $event['title'],
                'subtitle' => 'CHAPTER '.strtoupper($chapters[$event['code']]->name),
                'vol_number' => $event['vol_number'],
                'event_date' => $event['event_date'],
                'meeting_point' => $event['meeting_point'],
                'location' => $event['location'],
                'maps_url' => 'https://www.google.com/maps/search/?api=1&query='.rawurlencode($event['location']),
                'image_path' => $event['image_path'],
                'description' => $event['description'],
                'is_published' => true,
            ]);
        }
    }
}
