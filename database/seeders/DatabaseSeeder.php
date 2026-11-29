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
                'phone' => '(512) 555-0841',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@cohortwaytours.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(512) 555-0841',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'dispatch@cohortwaytours.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(512) 555-0841',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Cohortway Group Tours',
            'company_phone' => '(512) 555-0841',
            'company_email' => 'hello@cohortwaytours.example',
            'whatsapp' => '15125550841',
            'service_area' => 'Austin departures & multi-state escorted group tour routes',
            'tax_rate' => '8.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'National Park Loop — Twin Share', 'sku' => 'CW-PARK', 'category' => 'service', 'unit_cost' => 890, 'unit_price' => 2490, 'stock_qty' => 999],
            ['name' => 'City Highlights — 4 Night', 'sku' => 'CW-CITY', 'category' => 'service', 'unit_cost' => 420, 'unit_price' => 1290, 'stock_qty' => 999],
            ['name' => 'Student Group Package', 'sku' => 'CW-STUD', 'category' => 'service', 'unit_cost' => 380, 'unit_price' => 980, 'stock_qty' => 999],
            ['name' => 'Faith-Friendly Escorted', 'sku' => 'CW-FAITH', 'category' => 'service', 'unit_cost' => 510, 'unit_price' => 1680, 'stock_qty' => 999],
            ['name' => 'Name Badge Kit — Group', 'sku' => 'CW-BADGE', 'category' => 'equipment', 'unit_cost' => 2, 'unit_price' => 8, 'stock_qty' => 200],
            ['name' => 'Radio Set — Tour Director', 'sku' => 'CW-RADIO', 'category' => 'equipment', 'unit_cost' => 12, 'unit_price' => 0, 'stock_qty' => 18],
            ['name' => 'Single Supplement', 'sku' => 'CW-SING', 'category' => 'service', 'unit_cost' => 180, 'unit_price' => 420, 'stock_qty' => 999],
            ['name' => 'Private Charter Day', 'sku' => 'CW-CHAR', 'category' => 'service', 'unit_cost' => 650, 'unit_price' => 1850, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Elena Vargas', 'email' => 'elena@example.com', 'phone' => '(512) 555-4101', 'company' => null, 'city' => 'Austin', 'state' => 'TX', 'zip' => '78701', 'address' => '200 Congress Ave'],
            ['name' => 'Marcus Hale', 'email' => 'marcus@riverbendtech.example', 'phone' => '(512) 555-4110', 'company' => 'Riverbend Tech', 'city' => 'Round Rock', 'state' => 'TX', 'zip' => '78664', 'address' => '100 E Old Settlers Blvd'],
            ['name' => 'Priya Desai', 'email' => 'ops@hillcountryalumni.org', 'phone' => '(512) 555-4199', 'company' => 'Hill Country Alumni', 'city' => 'Austin', 'state' => 'TX', 'zip' => '78704', 'address' => '1400 S Congress Ave'],
            ['name' => 'Jonah Blake', 'email' => 'jonah.blake@example.com', 'phone' => '(512) 555-4188', 'company' => null, 'city' => 'Cedar Park', 'state' => 'TX', 'zip' => '78613', 'address' => '400 E Whitestone Blvd'],
            ['name' => 'Sofia Nguyen', 'email' => 'sofia@lakesidehr.example', 'phone' => '(512) 555-4177', 'company' => 'Lakeside HR Co', 'city' => 'Austin', 'state' => 'TX', 'zip' => '78759', 'address' => '9600 Great Hills Trl'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Yellowstone loop — Vargas party of 6', 'service_type' => 'parks', 'status' => 'scheduled', 'sq_ft' => 6, 'quoted_amount' => 14940],
            ['customer' => 1, 'title' => 'Incentive Vegas — Riverbend Tech', 'service_type' => 'incentive', 'status' => 'in_progress', 'sq_ft' => 18, 'quoted_amount' => 32400],
            ['customer' => 2, 'title' => 'Alumni Nashville — Hill Country', 'service_type' => 'student', 'status' => 'quoted', 'sq_ft' => 22, 'quoted_amount' => 21560],
            ['customer' => 3, 'title' => 'City Chicago — Blake family', 'service_type' => 'city', 'status' => 'completed', 'sq_ft' => 4, 'quoted_amount' => 5160, 'final_amount' => 5160],
            ['customer' => 4, 'title' => 'Faith DC escorted — Lakeside HR', 'service_type' => 'faith', 'status' => 'invoiced', 'sq_ft' => 12, 'quoted_amount' => 20160, 'final_amount' => 20160],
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
                    'notes' => 'Seeded demo job for Cohortway ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.25/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.25/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.25/100), 2) : 0,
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
            ['title' => 'Pre-departure brief — Vargas parks'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'consult',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(10, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Roster lock — Riverbend incentive'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'dispatch',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'How We Build Rooming Lists',
                'excerpt' => 'Twin-share chaos ends with documented pairings.',
                'cover' => 'https://images.unsplash.com/photo-1527631746610-bca00a0539c4?auto=format&fit=crop&w=1200&q=80',
                'body' => "Cohortway attaches rooming preferences to the group job before hotel blocks go firm.",
            ],
            [
                'title' => 'Coach Seat Maps That Stick',
                'excerpt' => 'Nobody should discover their seat at the curb.',
                'cover' => 'https://images.unsplash.com/photo-1517760444937-f6397edcbbcd?auto=format&fit=crop&w=1200&q=80',
                'body' => "We lock seat maps and accessibility notes on the departure record.",
            ],
            [
                'title' => 'Dietary Flags Without Spreadsheet Drift',
                'excerpt' => 'Allergies belong on the tour board.',
                'cover' => 'https://images.unsplash.com/photo-1504151944562-bf48072f619f?auto=format&fit=crop&w=1200&q=80',
                'body' => "Tour directors see meal flags the same place they see headcount.",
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
            ['category' => 'issues', 'title' => 'Guest misses coach departure window', 'body' => "1. Call listed mobile.
2. Document late-join plan.
3. Update WhatsApp from the departure board.
4. Note fee if rejoin requires taxi."],
            ['category' => 'issues', 'title' => 'Hotel block short by two rooms', 'body' => "Check waitlist, offer nearby overflow with transport, and log change on the group job before guests arrive."],
            ['category' => 'guides', 'title' => 'First-time escorted traveler checklist', 'body' => "1. Confirm passport/ID.
2. Pack layers for coach days.
3. Review daily pacing notes.
4. Arrive 30 minutes early."],
            ['category' => 'guides', 'title' => 'From deposit to departure day', 'body' => "Deposit.
Roster lock.
Rooming list.
Coach assign.
Director brief.
Invoice close."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add guests.
2. Create group jobs.
3. Schedule consults and dispatch.
4. Track radios and badges.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: groups, inventory, invoices, scheduling.
Staff: departure-facing status updates."],
            ['category' => 'troubleshoot', 'title' => 'Radio stock shows zero but kits are in the closet', 'body' => "Check open tours still holding sets. Return gear on completed jobs. Adjust after physical count."],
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
