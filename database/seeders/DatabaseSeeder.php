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
                'phone' => '(541) 555-7503',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@gatherfold.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(541) 555-7503',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'stays@gatherfold.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(541) 555-7503',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Gatherfold Kin Lodge',
            'company_phone' => '(541) 555-7503',
            'company_email' => 'hello@gatherfold.example',
            'whatsapp' => '15415557503',
            'service_area' => 'Bend, Central Oregon & U.S. multi-generational family retreat corridors',
            'tax_rate' => '0.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Intake Brief', 'sku' => 'GF-BRIEF', 'category' => 'service', 'unit_cost' => 22, 'unit_price' => 410, 'stock_qty' => 999],
            ['name' => 'Kin Match Desk', 'sku' => 'GF-KIN', 'category' => 'service', 'unit_cost' => 17, 'unit_price' => 880, 'stock_qty' => 999],
            ['name' => 'Family Itinerary', 'sku' => 'GF-FAM', 'category' => 'service', 'unit_cost' => 26, 'unit_price' => 325, 'stock_qty' => 999],
            ['name' => 'Cabin Lodging Desk', 'sku' => 'GF-CAB', 'category' => 'service', 'unit_cost' => 18, 'unit_price' => 275, 'stock_qty' => 999],
            ['name' => 'Circle Packet Routing', 'sku' => 'GF-CIR', 'category' => 'service', 'unit_cost' => 30, 'unit_price' => 175, 'stock_qty' => 999],
            ['name' => 'Guest Care Pack', 'sku' => 'GF-CARE', 'category' => 'supplies', 'unit_cost' => 50, 'unit_price' => 0, 'stock_qty' => 38],
            ['name' => 'Private Concierge Add-On', 'sku' => 'GF-PRIV', 'category' => 'service', 'unit_cost' => 11, 'unit_price' => 375, 'stock_qty' => 999],
            ['name' => 'Retreat-Week Support Day', 'sku' => 'GF-SUP', 'category' => 'service', 'unit_cost' => 14, 'unit_price' => 190, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Nora Hale', 'email' => 'nora@example.com', 'phone' => '(541) 555-7801', 'company' => null, 'city' => 'Bend', 'state' => 'OR', 'zip' => '97703', 'address' => '920 NW Bond St'],
            ['name' => 'Evan Brooks', 'email' => 'evan@deschutescircuit.example', 'phone' => '(541) 555-7802', 'company' => 'Deschutes Circuit', 'city' => 'Bend', 'state' => 'OR', 'zip' => '97701', 'address' => '100 NW Oregon Ave'],
            ['name' => 'Maya Quinn', 'email' => 'ops@sistersserve.example', 'phone' => '(541) 555-7803', 'company' => 'Sisters Serve', 'city' => 'Sisters', 'state' => 'OR', 'zip' => '97759', 'address' => '200 Cascade Ave'],
            ['name' => 'Theo Park', 'email' => 'theo.park@example.com', 'phone' => '(541) 555-7804', 'company' => null, 'city' => 'Redmond', 'state' => 'OR', 'zip' => '97756', 'address' => '222 SW Evergreen Ave'],
            ['name' => 'Avery Ng', 'email' => 'avery@gatherfoldnet.example', 'phone' => '(541) 555-7805', 'company' => 'Gatherfold Network', 'city' => 'Bend', 'state' => 'OR', 'zip' => '97702', 'address' => '300 SW Century Dr'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Brief - Hale', 'service_type' => 'brief', 'status' => 'scheduled', 'sq_ft' => 5, 'quoted_amount' => 410],
            ['customer' => 1, 'title' => 'Kin - Deschutes Circuit', 'service_type' => 'kin', 'status' => 'in_progress', 'sq_ft' => 8, 'quoted_amount' => 880],
            ['customer' => 2, 'title' => 'Family - Sisters Serve', 'service_type' => 'family', 'status' => 'quoted', 'sq_ft' => 4, 'quoted_amount' => 325],
            ['customer' => 3, 'title' => 'Cabin - Park', 'service_type' => 'cabin', 'status' => 'completed', 'sq_ft' => 2, 'quoted_amount' => 275, 'final_amount' => 275],
            ['customer' => 4, 'title' => 'Circle - Gatherfold Net', 'service_type' => 'circle', 'status' => 'invoiced', 'sq_ft' => 3, 'quoted_amount' => 175, 'final_amount' => 175],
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
                    'notes' => 'Seeded demo job for Gatherfold ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (0.00/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+0.00/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+0.00/100), 2) : 0,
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
            ['title' => 'Brief - Hale'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'brief',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Kin - Deschutes Circuit'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'kin',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Intake Briefs Need Kin Windows on Day One',
                'excerpt' => 'A vague kin list creates remakes.',
                'cover' => 'https://images.unsplash.com/photo-1507676184812-d8277238a8f4?auto=format&fit=crop&w=1200&q=80',
                'body' => "Gatherfold keeps cabin holds and kit counts on one Bend board.",
            ],
            [
                'title' => 'Family Itineraries Fail Without Schedule Backups',
                'excerpt' => 'A pin alone is not a multi-gen family plan.',
                'cover' => 'https://images.unsplash.com/photo-1509042239860-f550ce710b93?auto=format&fit=crop&w=1200&q=80',
                'body' => "Family jobs attach protocol notes before deposits lock.",
            ],
            [
                'title' => 'Circle Packets Need Inventory Credits',
                'excerpt' => 'Group chats lose kit counts.',
                'cover' => 'https://images.unsplash.com/photo-1469474968028-56623f02e42e?auto=format&fit=crop&w=1200&q=80',
                'body' => "Packet jobs publish credits per stay.",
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
            ['category' => 'issues', 'title' => 'Kin cancelled after retreat nights locked', 'body' => "Open the kin desk, hold retreat nights, then update the match with alternate cabin suites."],
            ['category' => 'issues', 'title' => 'Circle packet short mid-stay', 'body' => "Pull the packet board, reissue notes, then confirm with the cabin desk."],
            ['category' => 'guides', 'title' => 'First multi-gen family retreat intake checklist', 'body' => "1. List kin and cabin needs.
2. Note age-band preferences.
3. Share suite windows.
4. Flag packet budget band."],
            ['category' => 'guides', 'title' => 'From intake to last checkout close', 'body' => "Intake.
Kin match.
Family itinerary.
Cabin lodging.
Circle packet.
Retreat-week support.
Invoice close."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add guests.
2. Create multi-gen family retreat matches.
3. Schedule intakes.
4. Track care packs.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: stays, inventory, invoices, scheduling.
Staff: booking status and guest updates."],
            ['category' => 'troubleshoot', 'title' => 'Kit inventory shows zero mid-stay', 'body' => "Reconcile issued packs against open stays, restock, and pause add-ons until counts match."],
            ['category' => 'troubleshoot', 'title' => 'Chatbot giving demo answers only', 'body' => "Demo mode is expected without API keys. Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache."],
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
    }
}
