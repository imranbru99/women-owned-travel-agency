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
                'phone' => '(206) 555-4603',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@vellora.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(206) 555-4603',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'trips@vellora.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(206) 555-4603',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Vellora Voyage Atelier',
            'company_phone' => '(206) 555-4603',
            'company_email' => 'hello@vellora.example',
            'whatsapp' => '12065554603',
            'service_area' => 'Seattle, Puget Sound & U.S. women-owned travel agency corridors',
            'tax_rate' => '10.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Intake Brief', 'sku' => 'VL-BRIEF', 'category' => 'service', 'unit_cost' => 20, 'unit_price' => 450, 'stock_qty' => 999],
            ['name' => 'Advisor Match Desk', 'sku' => 'VL-ADV', 'category' => 'service', 'unit_cost' => 15, 'unit_price' => 890, 'stock_qty' => 999],
            ['name' => 'Itinerary Stack', 'sku' => 'VL-ITIN', 'category' => 'service', 'unit_cost' => 24, 'unit_price' => 340, 'stock_qty' => 999],
            ['name' => 'Travel Packet Routing', 'sku' => 'VL-PACK', 'category' => 'service', 'unit_cost' => 32, 'unit_price' => 160, 'stock_qty' => 999],
            ['name' => 'Lodging Desk', 'sku' => 'VL-LODGE', 'category' => 'service', 'unit_cost' => 18, 'unit_price' => 260, 'stock_qty' => 999],
            ['name' => 'Traveler Care Pack', 'sku' => 'VL-CARE', 'category' => 'supplies', 'unit_cost' => 55, 'unit_price' => 0, 'stock_qty' => 35],
            ['name' => 'Private Advisor Add-On', 'sku' => 'VL-PRIV', 'category' => 'service', 'unit_cost' => 10, 'unit_price' => 410, 'stock_qty' => 999],
            ['name' => 'Travel-Week Support Day', 'sku' => 'VL-SUP', 'category' => 'service', 'unit_cost' => 12, 'unit_price' => 180, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Nora Hale', 'email' => 'nora@example.com', 'phone' => '(206) 555-4703', 'company' => null, 'city' => 'Seattle', 'state' => 'WA', 'zip' => '98101', 'address' => '1201 2nd Ave'],
            ['name' => 'Evan Brooks', 'email' => 'evan@pikeplace.example', 'phone' => '(206) 555-4712', 'company' => 'Pike Place Collective', 'city' => 'Seattle', 'state' => 'WA', 'zip' => '98101', 'address' => '100 Pike St'],
            ['name' => 'Maya Quinn', 'email' => 'ops@bellevueserve.example', 'phone' => '(206) 555-4797', 'company' => 'Bellevue Serve Collective', 'city' => 'Bellevue', 'state' => 'WA', 'zip' => '98004', 'address' => '200 Bellevue Way'],
            ['name' => 'Theo Park', 'email' => 'theo.park@example.com', 'phone' => '(206) 555-4686', 'company' => null, 'city' => 'Tacoma', 'state' => 'WA', 'zip' => '98402', 'address' => '222 Pacific Ave'],
            ['name' => 'Avery Ng', 'email' => 'avery@velloranet.example', 'phone' => '(206) 555-4675', 'company' => 'Vellora Network', 'city' => 'Seattle', 'state' => 'WA', 'zip' => '98109', 'address' => '300 Mercer St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Brief - Hale', 'service_type' => 'brief', 'status' => 'scheduled', 'sq_ft' => 5, 'quoted_amount' => 450],
            ['customer' => 1, 'title' => 'Advisor - Pike Place', 'service_type' => 'advisor', 'status' => 'in_progress', 'sq_ft' => 8, 'quoted_amount' => 890],
            ['customer' => 2, 'title' => 'Itinerary - Bellevue Serve', 'service_type' => 'itinerary', 'status' => 'quoted', 'sq_ft' => 4, 'quoted_amount' => 340],
            ['customer' => 3, 'title' => 'Packet - Park', 'service_type' => 'packet', 'status' => 'completed', 'sq_ft' => 2, 'quoted_amount' => 160, 'final_amount' => 160],
            ['customer' => 4, 'title' => 'Lodging - Vellora Net', 'service_type' => 'lodging', 'status' => 'invoiced', 'sq_ft' => 3, 'quoted_amount' => 260, 'final_amount' => 260],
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
                    'notes' => 'Seeded demo job for Vellora ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (10.25/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+10.25/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+10.25/100), 2) : 0,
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
            ['title' => 'Advisor - Pike Place'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'advisor',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Intake Briefs Need Advisor Windows on Day One',
                'excerpt' => 'A vague advisor list creates remakes.',
                'cover' => 'https://images.unsplash.com/photo-1497366811353-6870744d04b2?auto=format&fit=crop&w=1200&q=80',
                'body' => "Vellora keeps arrival holds and kit counts on one Seattle board.",
            ],
            [
                'title' => 'Itinerary Stacks Fail Without Schedule Backups',
                'excerpt' => 'A pin alone is not a women-owned travel plan.',
                'cover' => 'https://images.unsplash.com/photo-1517048676732-d65fc01fced5?auto=format&fit=crop&w=1200&q=80',
                'body' => "Itinerary jobs attach connection notes before tickets lock.",
            ],
            [
                'title' => 'Travel Packets Need Inventory Credits',
                'excerpt' => 'Group chats lose doc counts.',
                'cover' => 'https://images.unsplash.com/photo-1530789253388-582c481c54b0?auto=format&fit=crop&w=1200&q=80',
                'body' => "Packet jobs publish credits per voyage.",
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
            ['category' => 'issues', 'title' => 'Advisor cancelled after trip days locked', 'body' => "Open the advisor desk, hold trip days, then update the voyage with alternate advisors."],
            ['category' => 'issues', 'title' => 'Travel packet short mid-voyage', 'body' => "Pull the packet board, reissue packet notes, then confirm with the lodge desk."],
            ['category' => 'guides', 'title' => 'First women-owned travel intake checklist', 'body' => "1. List destinations and pace.
2. Note advisor preferences.
3. Share arrival windows.
4. Flag packet budget band."],
            ['category' => 'guides', 'title' => 'From intake to last arrival close', 'body' => "Intake.
Advisor match.
Itinerary stack.
Travel packet.
Lodging desk.
Travel-week support.
Invoice close."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add travelers.
2. Create voyage ateliers.
3. Schedule intakes.
4. Track care packs.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: trips, inventory, invoices, scheduling.
Staff: booking status and guest updates."],
            ['category' => 'troubleshoot', 'title' => 'Kit inventory shows zero mid-trip', 'body' => "Reconcile issued packs against open trips, restock, and pause add-ons until counts match."],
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
