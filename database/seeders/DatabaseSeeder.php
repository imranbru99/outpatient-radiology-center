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
                'phone' => '(704) 555-0413',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@beamhavenrad.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(704) 555-0413',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'front@beamhavenrad.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(704) 555-0413',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Beamhaven Radiology',
            'company_phone' => '(704) 555-0413',
            'company_email' => 'hello@beamhavenrad.example',
            'whatsapp' => '17045550413',
            'service_area' => 'Charlotte, Concord, Gastonia & Metro North Carolina',
            'tax_rate' => '7.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Digital X-Ray Exam', 'sku' => 'RAD-XR', 'category' => 'service', 'unit_cost' => 25, 'unit_price' => 120, 'stock_qty' => 999],
            ['name' => 'Ultrasound — Abdomen', 'sku' => 'RAD-US-ABD', 'category' => 'service', 'unit_cost' => 55, 'unit_price' => 280, 'stock_qty' => 999],
            ['name' => 'Fluoroscopy Study', 'sku' => 'RAD-FL', 'category' => 'service', 'unit_cost' => 70, 'unit_price' => 350, 'stock_qty' => 999],
            ['name' => 'DEXA Scan', 'sku' => 'RAD-DEXA', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 195, 'stock_qty' => 999],
            ['name' => 'Ultrasound Gel Case', 'sku' => 'SUP-GEL', 'category' => 'supplies', 'unit_cost' => 18, 'unit_price' => 0, 'stock_qty' => 35],
            ['name' => 'Lead Apron Inspection Kit', 'sku' => 'SUP-LEAD', 'category' => 'supplies', 'unit_cost' => 30, 'unit_price' => 0, 'stock_qty' => 12],
            ['name' => 'Film / Media Pack', 'sku' => 'SUP-MEDIA', 'category' => 'supplies', 'unit_cost' => 12, 'unit_price' => 0, 'stock_qty' => 80],
            ['name' => 'Walk-In X-Ray Lane Slot', 'sku' => 'RAD-WI', 'category' => 'service', 'unit_cost' => 25, 'unit_price' => 120, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Dr. Camille Brooks', 'email' => 'camille@queencityortho.example', 'phone' => '(704) 555-3301', 'company' => 'Queen City Ortho', 'city' => 'Charlotte', 'state' => 'NC', 'zip' => '28203', 'address' => '1200 South Blvd'],
            ['name' => 'Jonah Lee', 'email' => 'jonah@concordfm.example', 'phone' => '(704) 555-3310', 'company' => 'Concord Family Medicine', 'city' => 'Concord', 'state' => 'NC', 'zip' => '28025', 'address' => '920 Church St'],
            ['name' => 'Amira Hassan', 'email' => 'ops@gastonwomen.org', 'phone' => '(704) 555-3399', 'company' => 'Gaston Women\'s Care', 'city' => 'Gastonia', 'state' => 'NC', 'zip' => '28052', 'address' => '660 Summit'],
            ['name' => 'Theo Grant', 'email' => 'theo.grant@example.com', 'phone' => '(704) 555-3188', 'company' => null, 'city' => 'Charlotte', 'state' => 'NC', 'zip' => '28202', 'address' => '200 S College'],
            ['name' => 'Nora Kim', 'email' => 'nora@uptownurgent.example', 'phone' => '(704) 555-3177', 'company' => 'Uptown Urgent Care', 'city' => 'Charlotte', 'state' => 'NC', 'zip' => '28204', 'address' => '1600 Elizabeth'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'XR series — Queen City Ortho', 'service_type' => 'xray', 'status' => 'scheduled', 'sq_ft' => 20, 'quoted_amount' => 240],
            ['customer' => 1, 'title' => 'Abdomen US — Concord FM', 'service_type' => 'ultrasound', 'status' => 'in_progress', 'sq_ft' => 30, 'quoted_amount' => 280],
            ['customer' => 2, 'title' => 'DEXA block — Gaston Women\'s', 'service_type' => 'dexa', 'status' => 'quoted', 'sq_ft' => 45, 'quoted_amount' => 780],
            ['customer' => 3, 'title' => 'Walk-in XR — Theo Grant', 'service_type' => 'walkin', 'status' => 'completed', 'sq_ft' => 15, 'quoted_amount' => 120, 'final_amount' => 120],
            ['customer' => 4, 'title' => 'Portal copies — Uptown Urgent', 'service_type' => 'portal', 'status' => 'invoiced', 'sq_ft' => 3, 'quoted_amount' => 60, 'final_amount' => 60],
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
                    'notes' => 'Seeded demo job for Beamhaven ERP.',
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
            ['title' => 'XR — Queen City Ortho'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'xray',
                'starts_at' => now()->addDays(1)->setTime(8, 0),
                'ends_at' => now()->addDays(1)->setTime(9, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'US — Concord FM'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'ultrasound',
                'starts_at' => now()->addDays(2)->setTime(11, 0),
                'ends_at' => now()->addDays(2)->setTime(12, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Walk-In X-Ray Without Breaking the Schedule',
                'excerpt' => 'Open lanes need guardrails.',
                'cover' => 'https://images.unsplash.com/photo-1551601651-2a8555f1a136?auto=format&fit=crop&w=1200&q=80',
                'body' => "Beamhaven times walk-ins against booked blocks so Charlotte mornings stay predictable.",
            ],
            [
                'title' => 'Ultrasound Prep That Patients Actually Read',
                'excerpt' => 'Fasting instructions fail when buried.',
                'cover' => 'https://images.unsplash.com/photo-1519494026892-80bbd2d6fd0d?auto=format&fit=crop&w=1200&q=80',
                'body' => "We send short prep texts with slot confirmation for abdomen studies.",
            ],
            [
                'title' => 'DEXA Baselines Belong on the Job',
                'excerpt' => 'Comparison visits need last year\'s numbers.',
                'cover' => 'https://images.unsplash.com/photo-1576091160550-2173dba999ef?auto=format&fit=crop&w=1200&q=80',
                'body' => "Prior baselines stay attached to the patient exam record in the ERP.",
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
            ['category' => 'issues', 'title' => 'Ultrasound waitlist overflowing', 'body' => "1. Cap same-day adds.
2. Offer next available.
3. Suggest partner modality if appropriate.
4. Log demand for staffing."],
            ['category' => 'issues', 'title' => 'Gel / media stock low mid-morning', 'body' => "Pause non-urgent media requests, recount, reorder, and update supply qty."],
            ['category' => 'guides', 'title' => 'First outpatient visit at Beamhaven', 'body' => "1. Bring referral and ID.
2. Arrive 15 minutes early.
3. Follow prep.
4. Ask about portal access."],
            ['category' => 'guides', 'title' => 'From referral to results', 'body' => "Referral.
Insurance check.
Slot.
Exam.
Read.
Portal notify."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add patients/clinics.
2. Create exam jobs.
3. Schedule rooms.
4. Track supplies.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: exams, inventory, invoices, scheduling.
Staff: front-desk appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'DEXA room double-booked', 'body' => "Check overlapping fluoro blocks. Move one appointment and update the job notes."],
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
