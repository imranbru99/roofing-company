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
                'phone' => '(719) 555-0188',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@peaklatchroofing.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(719) 555-0188',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'dispatch@peaklatchroofing.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(719) 555-0188',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Peaklatch Roofing',
            'company_phone' => '(719) 555-0188',
            'company_email' => 'hello@peaklatchroofing.example',
            'whatsapp' => '17195550188',
            'service_area' => 'Colorado Springs, Monument, Fountain, Pueblo West & southern Front Range',
            'tax_rate' => '8.20',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Roof Inspection Visit', 'sku' => 'RF-INSP', 'category' => 'service', 'unit_cost' => 75, 'unit_price' => 185, 'stock_qty' => 999],
            ['name' => 'Tear-Off Day Crew', 'sku' => 'RF-TEAR', 'category' => 'service', 'unit_cost' => 520, 'unit_price' => 2400, 'stock_qty' => 999],
            ['name' => 'Shingle Bundle (architectural)', 'sku' => 'SUP-SHG', 'category' => 'supplies', 'unit_cost' => 28, 'unit_price' => 0, 'stock_qty' => 180],
            ['name' => 'Ice & Water Membrane Roll', 'sku' => 'SUP-ICE', 'category' => 'supplies', 'unit_cost' => 42, 'unit_price' => 0, 'stock_qty' => 60],
            ['name' => 'Ridge Vent Stick', 'sku' => 'SUP-RV', 'category' => 'supplies', 'unit_cost' => 12, 'unit_price' => 0, 'stock_qty' => 90],
            ['name' => 'Metal Panel Lot Credit', 'sku' => 'SUP-MTL', 'category' => 'supplies', 'unit_cost' => 180, 'unit_price' => 0, 'stock_qty' => 25],
            ['name' => 'Roof Safety Kit (day)', 'sku' => 'EQ-SAFE', 'category' => 'equipment', 'unit_cost' => 35, 'unit_price' => 95, 'stock_qty' => 14],
            ['name' => 'Storm Repair Half-Day', 'sku' => 'RF-STRM', 'category' => 'service', 'unit_cost' => 280, 'unit_price' => 980, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Grace Holt', 'email' => 'grace@example.com', 'phone' => '(719) 555-3301', 'company' => null, 'city' => 'Colorado Springs', 'state' => 'CO', 'zip' => '80903', 'address' => '100 N Tejon St'],
            ['name' => 'Marcus Vail', 'email' => 'marcus@frontpeakbuilds.com', 'phone' => '(719) 555-3310', 'company' => 'Front Peak Builds', 'city' => 'Monument', 'state' => 'CO', 'zip' => '80132', 'address' => '400 Highway 105'],
            ['name' => 'Sofia Reyes', 'email' => 'ops@pikespeakpm.com', 'phone' => '(719) 555-3399', 'company' => 'Pikes Peak PM', 'city' => 'Colorado Springs', 'state' => 'CO', 'zip' => '80920', 'address' => '5805 Mark Dabling'],
            ['name' => 'Jonah Pike', 'email' => 'jonah.pike@example.com', 'phone' => '(719) 555-3188', 'company' => null, 'city' => 'Fountain', 'state' => 'CO', 'zip' => '80817', 'address' => '200 S Main St'],
            ['name' => 'Lena Orth', 'email' => 'lena@oakandpine.org', 'phone' => '(719) 555-3177', 'company' => 'Oak & Pine Realty', 'city' => 'Colorado Springs', 'state' => 'CO', 'zip' => '80906', 'address' => '1605 S Cascade'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Asphalt reroof — Holt residence', 'service_type' => 'asphalt', 'status' => 'scheduled', 'sq_ft' => 2200, 'quoted_amount' => 16800],
            ['customer' => 1, 'title' => 'Hail repair — north slopes', 'service_type' => 'storm', 'status' => 'in_progress', 'sq_ft' => 900, 'quoted_amount' => 4200],
            ['customer' => 2, 'title' => 'Standing seam — Monument cabin', 'service_type' => 'metal', 'status' => 'quoted', 'sq_ft' => 1600, 'quoted_amount' => 28600],
            ['customer' => 3, 'title' => 'Ventilation + ridge upgrade', 'service_type' => 'vent', 'status' => 'completed', 'sq_ft' => 0, 'quoted_amount' => 2100, 'final_amount' => 2050],
            ['customer' => 4, 'title' => 'Inspection + gutter coord', 'service_type' => 'inspect', 'status' => 'invoiced', 'sq_ft' => 1800, 'quoted_amount' => 185, 'final_amount' => 180],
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
                    'notes' => 'Seeded demo job for Peaklatch ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.20/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.20/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.20/100), 2) : 0,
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
            ['title' => 'Inspection — Holt hail'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'inspect',
                'starts_at' => now()->addDays(1)->setTime(8, 0),
                'ends_at' => now()->addDays(1)->setTime(10, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Material drop — Front Peak Builds'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'delivery',
                'starts_at' => now()->addDays(2)->setTime(13, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Hail Season on the Front Range: Inspect Before You Patch',
                'excerpt' => 'Photos beat guesses when adjusters call.',
                'cover' => 'https://images.unsplash.com/photo-1632778149955-e80f8ceca2e8?auto=format&fit=crop&w=1200&q=80',
                'body' => "Peaklatch documents granule loss and bruise marks so repair vs replace is evidence-based.",
            ],
            [
                'title' => 'Ice Dams Are a Detail Problem, Not Just a Shovel Problem',
                'excerpt' => 'Membranes and ventilation matter.',
                'cover' => 'https://images.unsplash.com/photo-1600585154526-990dced4db0d?auto=format&fit=crop&w=1200&q=80',
                'body' => "We plan ice-dam edges and attic airflow so new roofs do not leak at the eaves after the first freeze.",
            ],
            [
                'title' => 'When Metal Makes Sense on Steep Slopes',
                'excerpt' => 'Snow, longevity, and walk paths.',
                'cover' => 'https://images.unsplash.com/photo-1600047509807-ba8f99d2cdde?auto=format&fit=crop&w=1200&q=80',
                'body' => "Standing seam shines when you want longevity and planned snow retention — Peaklatch designs both.",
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
            ['category' => 'issues', 'title' => 'Leak after wind event', 'body' => "1. Temporary tarp if safe.
2. Schedule inspection with photos.
3. Check flashings and ridge.
4. Quote storm repair or slope replace."],
            ['category' => 'issues', 'title' => 'Attic frost after new shingles', 'body' => "Verify intake/exhaust balance and baffles. Schedule a ventilation assessment before blaming the shingles alone."],
            ['category' => 'guides', 'title' => 'Homeowner prep for reroof day', 'body' => "1. Move cars and patio items.
2. Note attic access.
3. Confirm pets secured.
4. Share gate codes."],
            ['category' => 'guides', 'title' => 'From inspection to final drip edge', 'body' => "Inspect.
Scope.
Materials.
Tear-off.
Install.
Cleanup.
Warranty notes."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add customers.
2. Create a roof job.
3. Schedule inspections.
4. Track bundles and membranes.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: roofs, inventory, invoices, scheduling.
Staff: field-facing records and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Shingle bundles show zero mid-job', 'body' => "Confirm deliveries received. Adjust stock after drop. Link SKUs to open roof jobs."],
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
