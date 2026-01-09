<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $services = [
            [
                'name' => 'TikTok Likes - Basic',
                'type' => 'likes',
                'description' => 'High-quality TikTok likes from real accounts. Delivery: 0-1 hour.',
                'price_per_unit' => 0.0050, // $0.005 per like
                'min_quantity' => 100,
                'max_quantity' => 10000,
                'is_active' => true,
            ],
            [
                'name' => 'TikTok Likes - Premium',
                'type' => 'likes',
                'description' => 'Premium TikTok likes from active users. Delivery: Instant.',
                'price_per_unit' => 0.0080,
                'min_quantity' => 100,
                'max_quantity' => 50000,
                'is_active' => true,
            ],
            [
                'name' => 'TikTok Views - Standard',
                'type' => 'views',
                'description' => 'Boost your video views. Delivery: 0-6 hours.',
                'price_per_unit' => 0.0030,
                'min_quantity' => 1000,
                'max_quantity' => 100000,
                'is_active' => true,
            ],
            [
                'name' => 'TikTok Followers - Basic',
                'type' => 'followers',
                'description' => 'Gain real TikTok followers. Delivery: 1-24 hours.',
                'price_per_unit' => 0.0200,
                'min_quantity' => 50,
                'max_quantity' => 5000,
                'is_active' => true,
            ],
            [
                'name' => 'TikTok Comments - Custom',
                'type' => 'comments',
                'description' => 'Genuine comments from real users. Delivery: 1-12 hours.',
                'price_per_unit' => 0.1500,
                'min_quantity' => 5,
                'max_quantity' => 100,
                'is_active' => true,
            ],
        ];

        foreach ($services as $service) {
            \App\Models\Service::create($service);
        }
    }
}
