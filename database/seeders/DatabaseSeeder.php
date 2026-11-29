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
                'phone' => '(919) 555-0136',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@focusgrovecoach.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(919) 555-0136',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'coaches@focusgrovecoach.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(919) 555-0136',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Focusgrove Coaching',
            'company_phone' => '(919) 555-0136',
            'company_email' => 'hello@focusgrovecoach.example',
            'whatsapp' => '19195550136',
            'service_area' => 'Raleigh, Durham, Chapel Hill, Cary & Research Triangle',
            'tax_rate' => '7.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Coaching Session (50m)', 'sku' => 'AD-SESS', 'category' => 'service', 'unit_cost' => 50, 'unit_price' => 120, 'stock_qty' => 999],
            ['name' => 'Body-Doubling Lab (90m)', 'sku' => 'AD-BODY', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 85, 'stock_qty' => 999],
            ['name' => 'Intake Mapping Consult', 'sku' => 'AD-INTAKE', 'category' => 'service', 'unit_cost' => 70, 'unit_price' => 160, 'stock_qty' => 999],
            ['name' => 'Focus Timer Kit', 'sku' => 'SUP-TIMER', 'category' => 'supplies', 'unit_cost' => 15, 'unit_price' => 38, 'stock_qty' => 50],
            ['name' => 'Weekly Planner Pack', 'sku' => 'SUP-WEEK', 'category' => 'supplies', 'unit_cost' => 8, 'unit_price' => 22, 'stock_qty' => 90],
            ['name' => 'Noise Control Loaner', 'sku' => 'EQ-NOISE', 'category' => 'equipment', 'unit_cost' => 25, 'unit_price' => 0, 'stock_qty' => 18],
            ['name' => 'Accountability Card Set', 'sku' => 'DOC-ACC', 'category' => 'supplies', 'unit_cost' => 4, 'unit_price' => 0, 'stock_qty' => 200],
            ['name' => 'Desk Reset Bundle', 'sku' => 'SUP-DESK', 'category' => 'supplies', 'unit_cost' => 18, 'unit_price' => 45, 'stock_qty' => 35],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Lena Ortiz', 'email' => 'lena@example.com', 'phone' => '(919) 555-3301', 'company' => null, 'city' => 'Raleigh', 'state' => 'NC', 'zip' => '27601', 'address' => '200 Fayetteville St'],
            ['name' => 'Chris Han', 'email' => 'chris@durhamtech.example', 'phone' => '(919) 555-3310', 'company' => 'Durham Tech Pathways', 'city' => 'Durham', 'state' => 'NC', 'zip' => '27701', 'address' => '500 Main St'],
            ['name' => 'Maya Brooks', 'email' => 'ops@chapelhillparents.org', 'phone' => '(919) 555-3399', 'company' => 'Chapel Hill Parents Hub', 'city' => 'Chapel Hill', 'state' => 'NC', 'zip' => '27514', 'address' => '100 East Franklin St'],
            ['name' => 'Sam Rivera', 'email' => 'sam.rivera@example.com', 'phone' => '(919) 555-3188', 'company' => null, 'city' => 'Cary', 'state' => 'NC', 'zip' => '27513', 'address' => '300 Kildaire Farm Rd'],
            ['name' => 'Jordan Lee', 'email' => 'jordan@trianglecareers.org', 'phone' => '(919) 555-3177', 'company' => 'Triangle Career Allies', 'city' => 'Raleigh', 'state' => 'NC', 'zip' => '27609', 'address' => '4200 Six Forks Rd'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Intake — Ortiz systems map', 'service_type' => 'intake', 'status' => 'scheduled', 'sq_ft' => 1, 'quoted_amount' => 160],
            ['customer' => 1, 'title' => 'Weekly planning — Durham Tech', 'service_type' => 'planning', 'status' => 'in_progress', 'sq_ft' => 8, 'quoted_amount' => 960],
            ['customer' => 2, 'title' => 'Teen systems — Chapel Hill', 'service_type' => 'teen', 'status' => 'quoted', 'sq_ft' => 10, 'quoted_amount' => 1200],
            ['customer' => 3, 'title' => 'Workplace plan — Rivera', 'service_type' => 'work', 'status' => 'completed', 'sq_ft' => 6, 'quoted_amount' => 720, 'final_amount' => 700],
            ['customer' => 4, 'title' => 'Body-double pack — Lee', 'service_type' => 'body', 'status' => 'invoiced', 'sq_ft' => 4, 'quoted_amount' => 340, 'final_amount' => 340],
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
                    'notes' => 'Seeded demo job for Focusgrove ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (7.25/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+7.25/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+7.25/100), 2) : 0,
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
            ['title' => 'Intake — Lena Ortiz'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'intake',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Body-double lab — Triangle careers'],
            [
                'customer_id' => $customers[4]->id,
                'project_id' => $projectModels[4]->id,
                'type' => 'lab',
                'starts_at' => now()->addDays(2)->setTime(16, 0),
                'ends_at' => now()->addDays(2)->setTime(17, 0),
                'status' => 'confirmed',
                'location' => $customers[4]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Body-Doubling Is Not Babysitting',
                'excerpt' => 'Presence lowers initiation cost.',
                'cover' => 'https://images.unsplash.com/photo-1434030216411-0b793f4b4173?auto=format&fit=crop&w=1200&q=80',
                'body' => "Focusgrove labs give parallel work structure so starting stops feeling like a cliff.",
            ],
            [
                'title' => 'Weekly Plans That Expect Bad Days',
                'excerpt' => 'Buffers are part of the system.',
                'cover' => 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=1200&q=80',
                'body' => "We design resets so one missed block does not trash the whole week.",
            ],
            [
                'title' => 'Teen ADHD Coaching Without Micromanaging',
                'excerpt' => 'Autonomy plus clear roles.',
                'cover' => 'https://images.unsplash.com/photo-1486312338219-ce68d2c6f44d?auto=format&fit=crop&w=1200&q=80',
                'body' => "Parents get scripts; teens get systems they can own.",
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
            ['category' => 'issues', 'title' => 'Plan collapses by Wednesday', 'body' => "1. Open the midweek check-in card.
2. Cut the remaining list to three musts.
3. Book a short accountability reset.
4. Rebuild Friday with buffers."],
            ['category' => 'issues', 'title' => 'Body-doubling feels awkward', 'body' => "Arrive with one defined task. Use headphones. Stay for the first 20 minutes before deciding it is not for you."],
            ['category' => 'guides', 'title' => 'Prep for ADHD intake mapping', 'body' => "1. List top three friction zones.
2. Note tools already tried.
3. Bring calendar screenshots if helpful.
4. Skip perfection — honesty beats polish."],
            ['category' => 'guides', 'title' => 'From intake to steady coaching', 'body' => "Intake.
First system.
Weekly planning.
Labs or check-ins.
Review.
Maintenance cadence."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add clients.
2. Create a coaching plan.
3. Schedule sessions and labs.
4. Track toolkits.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: plans, inventory, invoices, scheduling.
Staff: session notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Noise loaner still checked out', 'body' => "Return gear on completed plans. Adjust stock. Close open equipment holds."],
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
