<?php

namespace Database\Seeders;

use App\Models\Industry;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class IndustrySeeder extends Seeder
{
    public function run(): void
    {
        $industries = [
            [
                'title' => 'Accounting & Finance',
                'icon_class' => 'landmark',
            ],
            [
                'title' => 'Agriculture',
                'icon_class' => 'sprout',
            ],
            [
                'title' => 'Automotive',
                'icon_class' => 'car',
            ],
            [
                'title' => 'Construction',
                'icon_class' => 'hard-hat',
            ],
            [
                'title' => 'Education',
                'icon_class' => 'graduation-cap',
            ],
            [
                'title' => 'Energy & Utilities',
                'icon_class' => 'zap',
            ],
            [
                'title' => 'Entertainment & Media',
                'icon_class' => 'film',
            ],
            [
                'title' => 'Healthcare',
                'icon_class' => 'stethoscope',
            ],
            [
                'title' => 'Hospitality & Tourism',
                'icon_class' => 'hotel',
            ],
            [
                'title' => 'Information Technology',
                'icon_class' => 'laptop',
            ],
            [
                'title' => 'Insurance',
                'icon_class' => 'umbrella',
            ],
            [
                'title' => 'Legal Services',
                'icon_class' => 'scale',
            ],
            [
                'title' => 'Logistics & Transportation',
                'icon_class' => 'truck',
            ],
            [
                'title' => 'Manufacturing',
                'icon_class' => 'factory',
            ],
            [
                'title' => 'Marketing & Advertising',
                'icon_class' => 'megaphone',
            ],
            [
                'title' => 'Real Estate',
                'icon_class' => 'building',
            ],
            [
                'title' => 'Retail & E-commerce',
                'icon_class' => 'shopping-bag',
            ],
            [
                'title' => 'Telecommunications',
                'icon_class' => 'phone',
            ],
            [
                'title' => 'Wholesale & Distribution',
                'icon_class' => 'boxes',
            ],
            [
                'title' => 'Professional Services',
                'icon_class' => 'briefcase',
            ],
            [
                'title' => 'Government',
                'icon_class' => 'building-2',
            ],
            [
                'title' => 'Nonprofit & NGO',
                'icon_class' => 'heart',
            ],
            [
                'title' => 'Pharmaceuticals',
                'icon_class' => 'pill',
            ],
            [
                'title' => 'Food & Beverage',
                'icon_class' => 'utensils',
            ],
            [
                'title' => 'Textile & Apparel',
                'icon_class' => 'shirt',
            ],
            [
                'title' => 'Engineering',
                'icon_class' => 'cog',
            ],
            [
                'title' => 'Mining',
                'icon_class' => 'gem',
            ],
            [
                'title' => 'Security Services',
                'icon_class' => 'shield',
            ],
            [
                'title' => 'Beauty & Wellness',
                'icon_class' => 'sparkles',
            ],
            [
                'title' => 'Other',
                'icon_class' => 'ellipsis',
            ],
        ];

        foreach ($industries as $industry) {
            Industry::updateOrCreate(
                [
                    'slug' => Str::slug($industry['title']),
                ],
                [
                    'title' => $industry['title'],
                    'icon_class' => $industry['icon_class'],
                    'active' => true,
                ]
            );
        }
    }
}
