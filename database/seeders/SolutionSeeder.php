<?php

namespace Database\Seeders;

use App\Models\Solution;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class SolutionSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'title' => 'Customer Relationship Management',
                'icon_class' => 'Users',
                'excerpt' => 'Manage leads, customers, and sales pipelines from a single platform.',
                'description' => 'A complete CRM solution designed to manage customer relationships, sales opportunities, communications, and business growth.',
            ],
        ];

        foreach ($items as $index => $item) {

            Solution::create([
                'uid' => (string) Str::ulid(),

                'icon' => 'solutions/icon_' . $index . '.png',
                'title' => $item['title'],
                'slug' => Str::slug($item['title']),
                'version' => '1.0.0',
                'icon_class' => $item['icon_class'],
                'excerpt' => $item['excerpt'],
                'description' => $item['description'],

                'website_url' => null,
                'documentation_url' => null,
                'support_url' => null,

                'linkedin_url' => null,
                'facebook_url' => null,
                'twitter_url' => null,
                'instagram_url' => null,
                'youtube_url' => null,
                'tiktok_url' => null,

                'sort_order' => $index,
                'active' => 1,

                'created_by' => 1,
                'updated_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
