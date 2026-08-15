<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

use App\Models\App;

class AppSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $items = [
            [
                'title' => 'Sales App',
                'icon_class' => 'TrendingUp',
                'excerpt' => 'Manage leads, contacts, opportunities, quotations, and sales activities.',
                'description' => 'A comprehensive sales management application for handling the complete sales lifecycle from lead generation to customer conversion and order management.',
            ],
            [
                'title' => 'Marketing App',
                'icon_class' => 'Megaphone',
                'excerpt' => 'Plan, execute, and monitor marketing campaigns and customer engagement.',
                'description' => 'A marketing automation application for campaign management, lead nurturing, email marketing, and customer acquisition activities.',
            ],
            [
                'title' => 'Customer Service App',
                'icon_class' => 'Headphones',
                'excerpt' => 'Manage support tickets, customer requests, and service operations.',
                'description' => 'A customer service platform for handling support tickets, service requests, SLAs, customer feedback, and knowledge management.',
            ],
            [
                'title' => 'Communication App',
                'icon_class' => 'MessagesSquare',
                'excerpt' => 'Centralize email, SMS, WhatsApp, and customer communications.',
                'description' => 'A unified communication application that manages email, SMS, notifications, call logs, and messaging channels.',
            ],
            [
                'title' => 'Analytics App',
                'icon_class' => 'BarChart3',
                'excerpt' => 'Analyze business performance through reports and dashboards.',
                'description' => 'An analytics and reporting application providing dashboards, KPIs, forecasts, and business intelligence insights.',
            ],
            [
                'title' => 'Administration App',
                'icon_class' => 'Settings',
                'excerpt' => 'Configure users, roles, permissions, and system settings.',
                'description' => 'An administration application for managing users, roles, permissions, workflows, configurations, and platform settings.',
            ],
        ];

        foreach ($items as $index => $item) {
            App::updateOrCreate(
                ['slug' => Str::slug($item['title'])],
                [
                    'uid' => (string) Str::ulid(),

                    'icon' => 'apps/icon_' . $index . '.png',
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

                    'sort_order' => $index + 1,
                    'active' => 1,

                    'created_by' => 1,
                    'updated_by' => 1,
                ]
            );
        }
    }
}
