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
                'phone' => '(704) 555-0813',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@stitchpress.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(704) 555-0813',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'production@stitchpress.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(704) 555-0813',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Stitchpress Studio',
            'company_phone' => '(704) 555-0813',
            'company_email' => 'hello@stitchpress.example',
            'whatsapp' => '17045550813',
            'service_area' => 'Charlotte, Concord, Gastonia, Rock Hill SC & metro Carolinas',
            'tax_rate' => '7.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Digitizing Setup', 'sku' => 'ES-DIG', 'category' => 'service', 'unit_cost' => 45, 'unit_price' => 95, 'stock_qty' => 999],
            ['name' => 'Embroidery Left Chest', 'sku' => 'ES-EMB', 'category' => 'service', 'unit_cost' => 4.5, 'unit_price' => 12, 'stock_qty' => 999],
            ['name' => 'Screen Print 1-Color', 'sku' => 'ES-SCR', 'category' => 'service', 'unit_cost' => 2.8, 'unit_price' => 7.5, 'stock_qty' => 999],
            ['name' => 'Hat Embroidery Unit', 'sku' => 'ES-HAT', 'category' => 'service', 'unit_cost' => 6, 'unit_price' => 16, 'stock_qty' => 999],
            ['name' => 'Blank Polo Assorted', 'sku' => 'SUP-POLO', 'category' => 'supplies', 'unit_cost' => 8, 'unit_price' => 0, 'stock_qty' => 200],
            ['name' => 'Thread Cone Credit', 'sku' => 'SUP-THR', 'category' => 'supplies', 'unit_cost' => 6.5, 'unit_price' => 0, 'stock_qty' => 80],
            ['name' => 'Screen Frame Slot', 'sku' => 'EQ-SCR', 'category' => 'equipment', 'unit_cost' => 25, 'unit_price' => 45, 'stock_qty' => 6],
            ['name' => 'Sample Stitch Fee', 'sku' => 'ES-SAMP', 'category' => 'service', 'unit_cost' => 25, 'unit_price' => 55, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Alicia Grant', 'email' => 'alicia@example.com', 'phone' => '(704) 555-8801', 'company' => null, 'city' => 'Charlotte', 'state' => 'NC', 'zip' => '28203', 'address' => '2100 South Blvd'],
            ['name' => 'Ben Torres', 'email' => 'ben@queencityhr.example', 'phone' => '(704) 555-8810', 'company' => 'Queen City HR', 'city' => 'Charlotte', 'state' => 'NC', 'zip' => '28202', 'address' => '100 N Tryon'],
            ['name' => 'Sofia Nguyen', 'email' => 'ops@concordteams.org', 'phone' => '(704) 555-8899', 'company' => 'Concord Team Club', 'city' => 'Concord', 'state' => 'NC', 'zip' => '28025', 'address' => '50 Union St'],
            ['name' => 'Ryan Cole', 'email' => 'ryan.cole@example.com', 'phone' => '(704) 555-8888', 'company' => null, 'city' => 'Gastonia', 'state' => 'NC', 'zip' => '28052', 'address' => '200 W Main'],
            ['name' => 'Mia Brooks', 'email' => 'mia@rockhillsports.example', 'phone' => '(803) 555-8877', 'company' => 'Rock Hill Sports', 'city' => 'Rock Hill', 'state' => 'SC', 'zip' => '29730', 'address' => '140 E Main'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Embroidery — Grant polos', 'service_type' => 'embroider', 'status' => 'scheduled', 'sq_ft' => 48, 'quoted_amount' => 576],
            ['customer' => 1, 'title' => 'Screen print — Queen City HR', 'service_type' => 'screen', 'status' => 'in_progress', 'sq_ft' => 120, 'quoted_amount' => 900],
            ['customer' => 2, 'title' => 'Digitizing — Concord Team', 'service_type' => 'digitize', 'status' => 'quoted', 'sq_ft' => 1, 'quoted_amount' => 95],
            ['customer' => 3, 'title' => 'Hat run — Cole shop', 'service_type' => 'hat', 'status' => 'completed', 'sq_ft' => 36, 'quoted_amount' => 576, 'final_amount' => 576],
            ['customer' => 4, 'title' => 'Team reorder — Rock Hill Sports', 'service_type' => 'reorder', 'status' => 'invoiced', 'sq_ft' => 60, 'quoted_amount' => 720, 'final_amount' => 720],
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
                    'notes' => 'Seeded demo job for Stitchpress ERP.',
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
            ['title' => 'Art intake — Alicia Grant'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'intake',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(10, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Sample stitch — Queen City'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'sample',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Digitizing Files Belong on the Order',
                'excerpt' => 'Flash drives get lost.',
                'cover' => 'https://images.unsplash.com/photo-1558171813-4c088753af8f?auto=format&fit=crop&w=1200&q=80',
                'body' => "Stitchpress attaches stitch files so reorders match without re-fees.",
            ],
            [
                'title' => 'Blank Stock Drives Delivery Dates',
                'excerpt' => 'Guessing sizes stalls teams.',
                'cover' => 'https://images.unsplash.com/photo-1489987707025-afc232f7ea0f?auto=format&fit=crop&w=1200&q=80',
                'body' => "We track blank inventory before hoop slots open.",
            ],
            [
                'title' => 'Screen Cure Temps Are Job Notes',
                'excerpt' => 'Underbase fails without logs.',
                'cover' => 'https://images.unsplash.com/photo-1523381210434-271e8be1f52b?auto=format&fit=crop&w=1200&q=80',
                'body' => "Screen tickets record mesh and cure before press.",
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
            ['category' => 'issues', 'title' => 'Thread color drift on reorder', 'body' => "1. Hold the run.
2. Match archived thread map.
3. Restock cones.
4. Stitch a sample before bulk."],
            ['category' => 'issues', 'title' => 'Wrong blank size pulled', 'body' => "Quarantine garments, match ticket SKUs, and reissue blanks before hoop."],
            ['category' => 'guides', 'title' => 'Prep art for embroidery quote', 'body' => "1. Share vector logo.
2. Note placement.
3. Pick blank.
4. Confirm quantity."],
            ['category' => 'guides', 'title' => 'From digitizing to delivery', 'body' => "Digitize.
Sample.
Approve.
Hoop.
QC.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add customers.
2. Create decorate orders.
3. Schedule hoop/press slots.
4. Track blanks and thread.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: orders, inventory, invoices, scheduling.
Staff: production updates and appointment status."],
            ['category' => 'troubleshoot', 'title' => 'Blank polos show zero mid-order', 'body' => "Check open jobs holding sizes. Release unused stock. Reorder under min."],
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
