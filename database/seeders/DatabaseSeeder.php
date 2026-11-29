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
                'phone' => '(480) 555-0411',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@jointmereortho.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(480) 555-0411',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'clinic@jointmereortho.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(480) 555-0411',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Jointmere Orthopedic Hospital',
            'company_phone' => '(480) 555-0411',
            'company_email' => 'hello@jointmereortho.example',
            'whatsapp' => '14805550411',
            'service_area' => 'Scottsdale, Phoenix, Tempe & East Valley AZ',
            'tax_rate' => '0.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Knee Replacement Case', 'sku' => 'ORT-KNEE', 'category' => 'service', 'unit_cost' => 2200, 'unit_price' => 18500, 'stock_qty' => 999],
            ['name' => 'Hip Replacement Case', 'sku' => 'ORT-HIP', 'category' => 'service', 'unit_cost' => 2400, 'unit_price' => 19200, 'stock_qty' => 999],
            ['name' => 'ACL Reconstruction', 'sku' => 'ORT-ACL', 'category' => 'service', 'unit_cost' => 900, 'unit_price' => 9800, 'stock_qty' => 999],
            ['name' => 'Spine Decompression', 'sku' => 'ORT-SPN', 'category' => 'service', 'unit_cost' => 1800, 'unit_price' => 22000, 'stock_qty' => 999],
            ['name' => 'PT Visit — Protocol', 'sku' => 'ORT-PT', 'category' => 'service', 'unit_cost' => 35, 'unit_price' => 145, 'stock_qty' => 999],
            ['name' => 'Knee Implant Tray', 'sku' => 'IMP-KNEE', 'category' => 'inventory', 'unit_cost' => 3200, 'unit_price' => 0, 'stock_qty' => 8],
            ['name' => 'Walking Boot — Tall', 'sku' => 'DME-BOOT', 'category' => 'dme', 'unit_cost' => 48, 'unit_price' => 120, 'stock_qty' => 30],
            ['name' => 'Crutch Pair', 'sku' => 'DME-CRT', 'category' => 'dme', 'unit_cost' => 18, 'unit_price' => 45, 'stock_qty' => 40],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Elena Vargas', 'email' => 'elena@example.com', 'phone' => '(480) 555-4501', 'company' => null, 'city' => 'Scottsdale', 'state' => 'AZ', 'zip' => '85260', 'address' => '8800 E Via Linda'],
            ['name' => 'Marcus Cole', 'email' => 'marcus@valleyrunners.example', 'phone' => '(480) 555-4510', 'company' => 'Valley Runners Club', 'city' => 'Tempe', 'state' => 'AZ', 'zip' => '85281', 'address' => '900 S Mill'],
            ['name' => 'Priya Desai', 'email' => 'ops@phoenixspine.org', 'phone' => '(480) 555-4599', 'company' => 'Phoenix Spine Collective', 'city' => 'Phoenix', 'state' => 'AZ', 'zip' => '85016', 'address' => '2425 E Camelback'],
            ['name' => 'Jonah Hale', 'email' => 'jonah.hale@example.com', 'phone' => '(480) 555-4188', 'company' => null, 'city' => 'Mesa', 'state' => 'AZ', 'zip' => '85201', 'address' => '100 N Center'],
            ['name' => 'Sofia Park', 'email' => 'sofia@eastvalleypt.example', 'phone' => '(480) 555-4177', 'company' => 'East Valley PT Partners', 'city' => 'Chandler', 'state' => 'AZ', 'zip' => '85224', 'address' => '1900 W Chandler'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'TKA left — Vargas prehab to OR', 'service_type' => 'joint_replace', 'status' => 'scheduled', 'sq_ft' => 1, 'quoted_amount' => 18500],
            ['customer' => 1, 'title' => 'ACL reconstruction — Valley Runners', 'service_type' => 'sports', 'status' => 'in_progress', 'sq_ft' => 1, 'quoted_amount' => 9800],
            ['customer' => 2, 'title' => 'Lumbar decompression — Phoenix Spine', 'service_type' => 'spine', 'status' => 'quoted', 'sq_ft' => 1, 'quoted_amount' => 22000],
            ['customer' => 3, 'title' => 'Ankle ORIF — Hale fracture', 'service_type' => 'fracture', 'status' => 'completed', 'sq_ft' => 1, 'quoted_amount' => 7400, 'final_amount' => 7400],
            ['customer' => 4, 'title' => 'Post-op PT block — Park referral', 'service_type' => 'rehab', 'status' => 'invoiced', 'sq_ft' => 12, 'quoted_amount' => 1740, 'final_amount' => 1740],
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
                    'notes' => 'Seeded demo job for Jointmere ERP.',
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
            ['title' => 'Pre-op joint class — Vargas'],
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
            ['title' => 'PT milestone — Valley Runners ACL'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'rehab',
                'starts_at' => now()->addDays(2)->setTime(15, 0),
                'ends_at' => now()->addDays(2)->setTime(16, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Joint Replacement Day Timeline',
                'excerpt' => 'From check-in to first steps with PT.',
                'cover' => 'https://images.unsplash.com/photo-1576091160550-2173dba999ef?auto=format&fit=crop&w=1200&q=80',
                'body' => "Jointmere verifies implant lots, laterality, and preference cards before wheels-in so Scottsdale patients are not delayed for missing trays.",
            ],
            [
                'title' => 'When Sports Injuries Need Hospital OR',
                'excerpt' => 'Clinic scopes vs specialty hospital fixation.',
                'cover' => 'https://images.unsplash.com/photo-1559757175-5700dde675bc?auto=format&fit=crop&w=1200&q=80',
                'body' => "ACL and complex shoulder repairs often need full implant inventory and overnight observation — we keep those on the sports case board.",
            ],
            [
                'title' => 'Rehab Milestones That Stick',
                'excerpt' => 'PT progress updates on the same job as surgery.',
                'cover' => 'https://images.unsplash.com/photo-1571019614242-c5c5dee9f50b?auto=format&fit=crop&w=1200&q=80',
                'body' => "Therapists log milestones on the case so surgeons see return-to-play status without hunting charts.",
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
            ['category' => 'issues', 'title' => 'OR delayed waiting on implant tray', 'body' => "1. Check tray status in inventory.
2. Confirm preference card version.
3. Pull backup lot if sterilized.
4. Notify patient of new wheels-in time."],
            ['category' => 'issues', 'title' => 'PT milestone not updating on case', 'body' => "Open the rehab appointment, attach it to the surgery job, and save milestone notes before closing."],
            ['category' => 'guides', 'title' => 'First week after joint replacement', 'body' => "1. Follow incision care card.
2. Use DME as prescribed.
3. Attend scheduled PT.
4. Message the desk for swelling concerns that are not emergencies."],
            ['category' => 'guides', 'title' => 'From consult imaging to OR booking', 'body' => "Consult.
Imaging.
Implant plan.
Prehab.
OR block.
Rehab schedule."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add patients.
2. Create surgery/rehab cases.
3. Schedule OR and PT.
4. Track implant and DME stock.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: cases, inventory, invoices, scheduling.
Staff: clinic-facing appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Implant stock shows zero before OR', 'body' => "Check open cases still holding trays. Adjust after physical count. Close completed OR blocks."],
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

        $this->call(BusinessOpsSeeder::class);
    }
}
