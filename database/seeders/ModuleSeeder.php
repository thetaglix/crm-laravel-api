<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use Illuminate\Support\Str;

use App\Models\Module;

class ModuleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $items = [
            // Sales App
            [
                'title' => 'Leads',
                'icon_class' => 'UserPlus',
                'excerpt' => 'Manage and track potential customers.',
                'description' => 'Capture, qualify, assign, and manage leads throughout the sales process.',
                'price' => 1,
            ],
            [
                'title' => 'Contacts',
                'icon_class' => 'Users',
                'excerpt' => 'Manage customer and prospect contacts.',
                'description' => 'Maintain contact information, communication history, and relationships.',
                'price' => 1,
            ],
            [
                'title' => 'Accounts',
                'icon_class' => 'Building2',
                'excerpt' => 'Manage companies and organizations.',
                'description' => 'Store and manage customer organizations, businesses, and account information.',
                'price' => 1,
            ],
            [
                'title' => 'Opportunities',
                'icon_class' => 'Target',
                'excerpt' => 'Track sales opportunities.',
                'description' => 'Manage potential deals and monitor progress through the sales cycle.',
                'price' => 1,
            ],
            [
                'title' => 'Pipelines',
                'icon_class' => 'GitBranch',
                'excerpt' => 'Visualize and manage sales stages.',
                'description' => 'Configure and track sales pipelines and opportunity stages.',
                'price' => 1,
            ],
            [
                'title' => 'Quotes',
                'icon_class' => 'FileText',
                'excerpt' => 'Generate and manage quotations.',
                'description' => 'Create, send, and track sales quotations and proposals.',
                'price' => 1,
            ],
            [
                'title' => 'Orders',
                'icon_class' => 'ShoppingCart',
                'excerpt' => 'Manage customer orders.',
                'description' => 'Track customer orders from placement through fulfillment.',
                'price' => 1,
            ],
            [
                'title' => 'Activities',
                'icon_class' => 'CalendarCheck',
                'excerpt' => 'Track tasks and interactions.',
                'description' => 'Manage meetings, calls, follow-ups, and customer activities.',
                'price' => 1,
            ],

            // Marketing App
            [
                'title' => 'Campaigns',
                'icon_class' => 'Megaphone',
                'excerpt' => 'Manage marketing campaigns.',
                'description' => 'Plan, execute, and monitor marketing campaigns across channels.',
                'price' => 1,
            ],
            [
                'title' => 'Email Marketing',
                'icon_class' => 'Mail',
                'excerpt' => 'Run email marketing campaigns.',
                'description' => 'Create and track bulk email campaigns and customer engagement.',
                'price' => 1,
            ],
            [
                'title' => 'Landing Pages',
                'icon_class' => 'LayoutTemplate',
                'excerpt' => 'Create campaign landing pages.',
                'description' => 'Design and manage landing pages for lead generation campaigns.',
                'price' => 1,
            ],
            [
                'title' => 'Lead Scoring',
                'icon_class' => 'BadgePercent',
                'excerpt' => 'Score and prioritize leads.',
                'description' => 'Automatically rank leads based on engagement and qualification criteria.',
                'price' => 1,
            ],
            [
                'title' => 'Marketing Automation',
                'icon_class' => 'Bot',
                'excerpt' => 'Automate marketing workflows.',
                'description' => 'Build automated customer journeys and marketing processes.',
                'price' => 1,
            ],

            // Customer Service App
            [
                'title' => 'Tickets',
                'icon_class' => 'Ticket',
                'excerpt' => 'Manage customer support tickets.',
                'description' => 'Track, assign, and resolve customer support requests.',
                'price' => 1,
            ],
            [
                'title' => 'Knowledge Base',
                'icon_class' => 'BookOpen',
                'excerpt' => 'Manage help articles and FAQs.',
                'description' => 'Create and organize self-service support documentation.',
                'price' => 1,
            ],
            [
                'title' => 'SLA Management',
                'icon_class' => 'ShieldCheck',
                'excerpt' => 'Manage service level agreements.',
                'description' => 'Monitor response times and service commitments.',
                'price' => 1,
            ],
            [
                'title' => 'Customer Feedback',
                'icon_class' => 'MessageSquareHeart',
                'excerpt' => 'Collect customer feedback.',
                'description' => 'Gather customer ratings, reviews, and satisfaction surveys.',
                'price' => 1,
            ],

            // Communication App
            [
                'title' => 'Email',
                'icon_class' => 'MailOpen',
                'excerpt' => 'Manage email communications.',
                'description' => 'Send, receive, and track customer email interactions.',
                'price' => 1,
            ],
            [
                'title' => 'SMS',
                'icon_class' => 'MessageSquare',
                'excerpt' => 'Send and receive SMS messages.',
                'description' => 'Manage customer SMS notifications and conversations.',
                'price' => 1,
            ],
            [
                'title' => 'WhatsApp',
                'icon_class' => 'MessageCircle',
                'excerpt' => 'Manage WhatsApp communications.',
                'description' => 'Connect and communicate with customers through WhatsApp.',
                'price' => 1,
            ],
            [
                'title' => 'Notifications',
                'icon_class' => 'Bell',
                'excerpt' => 'Manage alerts and notifications.',
                'description' => 'Send system notifications and customer alerts.',
                'price' => 1,
            ],
            [
                'title' => 'Call Logs',
                'icon_class' => 'Phone',
                'excerpt' => 'Track customer calls.',
                'description' => 'Maintain call records, outcomes, and communication history.',
                'price' => 1,
            ],

            // Analytics App
            [
                'title' => 'Dashboards',
                'icon_class' => 'LayoutDashboard',
                'excerpt' => 'Visualize business data.',
                'description' => 'Monitor KPIs and business metrics through dashboards.',
                'price' => 1,
            ],
            [
                'title' => 'Reports',
                'icon_class' => 'FileBarChart',
                'excerpt' => 'Generate business reports.',
                'description' => 'Create and export operational and analytical reports.',
                'price' => 1,
            ],
            [
                'title' => 'Forecasts',
                'icon_class' => 'TrendingUp',
                'excerpt' => 'Predict future performance.',
                'description' => 'Analyze trends and forecast sales and business growth.',
                'price' => 1,
            ],
            [
                'title' => 'KPIs',
                'icon_class' => 'Gauge',
                'excerpt' => 'Monitor key performance indicators.',
                'description' => 'Track organizational performance metrics and targets.',
                'price' => 1,
            ],

            // Administration App
            [
                'title' => 'Users',
                'icon_class' => 'User',
                'excerpt' => 'Manage system users.',
                'description' => 'Create and manage user accounts and profiles.',
                'price' => 1,
            ],
            [
                'title' => 'Roles',
                'icon_class' => 'UserCog',
                'excerpt' => 'Manage user roles.',
                'description' => 'Define and assign roles across the platform.',
                'price' => 1,
            ],
            [
                'title' => 'Permissions',
                'icon_class' => 'Lock',
                'excerpt' => 'Manage access permissions.',
                'description' => 'Control user access to applications, modules, and features.',
                'price' => 1,
            ],
            [
                'title' => 'Workflows',
                'icon_class' => 'Workflow',
                'excerpt' => 'Automate business processes.',
                'description' => 'Design and manage workflow automation and approvals.',
                'price' => 1,
            ],
            [
                'title' => 'Settings',
                'icon_class' => 'Settings',
                'excerpt' => 'Manage platform settings.',
                'description' => 'Configure system-wide settings and preferences.',
                'price' => 1,
            ],
        ];

        foreach ($items as $index => $item) {

            Module::create([
                'uid' => (string) Str::ulid(),

                'icon' => 'modules/icon_' . $index . '.png',
                'title' => $item['title'],
                'slug' => Str::slug($item['title']),
                'version' => '1.0.0',
                'icon_class' => $item['icon_class'],
                'excerpt' => $item['excerpt'],
                'description' => $item['description'],
                'price' => $item['price'],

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
