<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\KnowledgeArticle;
use App\Models\Payment;
use App\Models\Post;
use App\Models\Product;
use App\Models\Project;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'manager', 'staff'] as $role) {
            Role::findOrCreate($role);
        }

        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '(612) 555-0183',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@oakledgeradvisors.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(612) 555-0183',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'planning@oakledgeradvisors.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(612) 555-0183',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Oakledger Advisors',
            'company_phone' => '(612) 555-0183',
            'company_email' => 'hello@oakledgeradvisors.example',
            'whatsapp' => '16125550183',
            'service_area' => 'Minneapolis, St. Paul, Bloomington, Edina & Twin Cities metro',
            'tax_rate' => '8.03',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Planning Intro Session', 'sku' => 'ADV-INTRO', 'category' => 'service', 'unit_cost' => 0, 'unit_price' => 0, 'stock_qty' => 999],
            ['name' => 'Comprehensive Plan Package', 'sku' => 'ADV-PLAN', 'category' => 'service', 'unit_cost' => 1200, 'unit_price' => 4200, 'stock_qty' => 999],
            ['name' => 'IPS Review Block', 'sku' => 'ADV-IPS', 'category' => 'service', 'unit_cost' => 400, 'unit_price' => 1200, 'stock_qty' => 999],
            ['name' => 'Retirement Map Package', 'sku' => 'ADV-RET', 'category' => 'service', 'unit_cost' => 650, 'unit_price' => 2100, 'stock_qty' => 999],
            ['name' => 'Owner Planning Day', 'sku' => 'ADV-OWN', 'category' => 'service', 'unit_cost' => 900, 'unit_price' => 2800, 'stock_qty' => 999],
            ['name' => 'Education Strategy Session', 'sku' => 'ADV-EDU', 'category' => 'service', 'unit_cost' => 250, 'unit_price' => 680, 'stock_qty' => 999],
            ['name' => 'Plan Binder Print Set', 'sku' => 'SUP-BIND', 'category' => 'supplies', 'unit_cost' => 18, 'unit_price' => 45, 'stock_qty' => 50],
            ['name' => 'Cash Flow Worksheet Pack', 'sku' => 'DOC-CF', 'category' => 'supplies', 'unit_cost' => 6, 'unit_price' => 0, 'stock_qty' => 200],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Natalie Berg', 'email' => 'natalie@example.com', 'phone' => '(612) 555-3301', 'company' => null, 'city' => 'Minneapolis', 'state' => 'MN', 'zip' => '55402', 'address' => '800 Nicollet Mall'],
            ['name' => 'Chris Novak', 'email' => 'chris@twinsoft.example', 'phone' => '(612) 555-3310', 'company' => 'Twinsoft LLC', 'city' => 'St. Paul', 'state' => 'MN', 'zip' => '55102', 'address' => '200 W 7th St'],
            ['name' => 'Aisha Patel', 'email' => 'ops@edinaclinic.example', 'phone' => '(952) 555-3399', 'company' => 'Edina Clinic Group', 'city' => 'Edina', 'state' => 'MN', 'zip' => '55424', 'address' => '3601 Park Center Blvd'],
            ['name' => 'Ben Larson', 'email' => 'ben.larson@example.com', 'phone' => '(612) 555-3188', 'company' => null, 'city' => 'Bloomington', 'state' => 'MN', 'zip' => '55425', 'address' => '7900 International Dr'],
            ['name' => 'Mia Jensen', 'email' => 'mia@northloopmakers.example', 'phone' => '(612) 555-3177', 'company' => 'North Loop Makers', 'city' => 'Minneapolis', 'state' => 'MN', 'zip' => '55401', 'address' => '100 N 1st St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Comprehensive plan — Berg household', 'service_type' => 'plan', 'status' => 'scheduled', 'sq_ft' => 12, 'quoted_amount' => 4200],
            ['customer' => 1, 'title' => 'IPS review — Twinsoft owners', 'service_type' => 'ips', 'status' => 'in_progress', 'sq_ft' => 6, 'quoted_amount' => 1800],
            ['customer' => 2, 'title' => 'Retirement map — Edina Clinic partners', 'service_type' => 'retirement', 'status' => 'quoted', 'sq_ft' => 10, 'quoted_amount' => 3200],
            ['customer' => 3, 'title' => 'Education strategy — Larson kids', 'service_type' => 'education', 'status' => 'completed', 'sq_ft' => 3, 'quoted_amount' => 680, 'final_amount' => 650],
            ['customer' => 4, 'title' => 'Owner planning — North Loop Makers', 'service_type' => 'owner', 'status' => 'invoiced', 'sq_ft' => 8, 'quoted_amount' => 2800, 'final_amount' => 2750],
        ];

        $projectModels = [];
        foreach ($projects as $i => $p) {
            $customer = $customers[$p['customer']];
            $projectModels[] = Project::query()->updateOrCreate(
                ['job_number' => 'JOB-26'.str_pad((string) ($i + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'customer_id' => $customer->id,
                    'title' => $p['title'],
                    'service_type' => $p['service_type'],
                    'status' => $p['status'],
                    'sq_ft' => $p['sq_ft'],
                    'quoted_amount' => $p['quoted_amount'],
                    'final_amount' => $p['final_amount'] ?? null,
                    'start_date' => now()->subDays(10 - $i)->toDateString(),
                    'site_address' => trim(($customer->address ?? '').', '.$customer->city.', '.$customer->state),
                    'notes' => 'Seeded demo job for Oakledger ERP.',
                ]
            );
        }

        foreach ([0, 1, 3, 4] as $idx) {
            $project = $projectModels[$idx];
            $invoice = Invoice::query()->updateOrCreate(
                ['invoice_number' => 'INV-26'.str_pad((string) ($idx + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'customer_id' => $project->customer_id,
                    'project_id' => $project->id,
                    'issue_date' => now()->subDays(8 - $idx)->toDateString(),
                    'due_date' => now()->addDays(14)->toDateString(),
                    'subtotal' => $project->final_amount ?? $project->quoted_amount,
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.03/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.03/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.03/100), 2) : 0,
                    'status' => in_array($project->status, ['completed', 'invoiced'], true) ? 'paid' : 'sent',
                ]
            );

            if ($invoice->status === 'paid') {
                Payment::query()->updateOrCreate(
                    ['reference' => 'PMT-'.$invoice->invoice_number],
                    [
                        'invoice_id' => $invoice->id,
                        'amount' => $invoice->total,
                        'paid_at' => now()->subDays(3)->toDateString(),
                        'method' => 'card',
                        'notes' => 'Demo payment',
                    ]
                );
            }
        }

        Appointment::query()->updateOrCreate(
            ['title' => 'Intro — Natalie Berg'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'consult',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(10, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'IPS workshop — Twinsoft'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'workshop',
                'starts_at' => now()->addDays(2)->setTime(15, 0),
                'ends_at' => now()->addDays(2)->setTime(17, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Write the Goals Before You Pick Funds',
                'excerpt' => 'Allocation is a consequence.',
                'cover' => 'https://images.unsplash.com/photo-1554224154-26032ffc0d07?auto=format&fit=crop&w=1200&q=80',
                'body' => "Oakledger starts with what money must fund — college, retirement, reserves — then builds the portfolio.",
            ],
            [
                'title' => 'Retirement Income Maps Without Magic Numbers',
                'excerpt' => 'Assumptions belong on the page.',
                'cover' => 'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=1200&q=80',
                'body' => "We sequence withdrawals with documented rates and tax notes so debates stay grounded.",
            ],
            [
                'title' => 'Business Owners Need Personal Plans Too',
                'excerpt' => 'The company is not your rainy-day fund forever.',
                'cover' => 'https://images.unsplash.com/photo-1579621970795-87facc2f976d?auto=format&fit=crop&w=1200&q=80',
                'body' => "Owner planning connects compensation, reserves, and exit readiness.",
            ],
        ];
        foreach ($posts as $post) {
            Post::query()->updateOrCreate(
                ['slug' => Str::slug($post['title'])],
                [
                    'title' => $post['title'],
                    'excerpt' => $post['excerpt'],
                    'body' => $post['body'],
                    'cover_image' => $post['cover'],
                    'is_published' => true,
                    'published_at' => now()->subDays(random_int(2, 20)),
                ]
            );
        }

        $articles = [
            ['category' => 'issues', 'title' => 'Plan stalled after data gathering', 'body' => "1. Complete the cash-flow worksheet.
2. Schedule a prioritization session.
3. Lock three goals for the first draft.
4. Book the plan delivery meeting."],
            ['category' => 'issues', 'title' => 'Portfolio drift after a market swing', 'body' => "Review IPS bands. Rebalance per policy. Document why changes were or were not made."],
            ['category' => 'guides', 'title' => 'Prep for an Oakledger planning intro', 'body' => "1. List top money goals.
2. Gather recent statements.
3. Note debts and employer benefits.
4. Bring questions about fees and process."],
            ['category' => 'guides', 'title' => 'From intro to annual review', 'body' => "Intro.
Data.
Plan draft.
Implementation.
Annual progress review."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add households.
2. Create a planning engagement.
3. Schedule meetings.
4. Track materials.
5. Invoice packages.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: plans, inventory, invoices, scheduling.
Staff: prep notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Plan binders out of stock', 'body' => "Reorder print sets. Return unused binders. Update inventory thresholds."],
            ['category' => 'troubleshoot', 'title' => 'Chatbot giving demo answers only', 'body' => "Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache."],
        ];
        foreach ($articles as $article) {
            KnowledgeArticle::query()->updateOrCreate(
                ['slug' => Str::slug($article['title'])],
                [
                    'title' => $article['title'],
                    'category' => $article['category'],
                    'body' => $article['body'],
                    'is_published' => true,
                ]
            );
        }

        $this->call(BusinessOpsSeeder::class);
    }
}
