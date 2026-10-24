<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\Admin;
use App\Models\Campaign;
use App\Models\Client;
use App\Models\Tenant;
use App\Models\User;
use App\Support\CurrentTenant;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $acme = Tenant::updateOrCreate(
            ['slug' => 'acme'],
            ['name' => 'Acme Marketing']
        );
        $this->createOwner($acme, 'Alice', 'alice@acme.test');
        $this->createMember($acme, 'Charlie', 'charlie@acme.test');
        $this->seedTenantDemoData($acme, [
            ['name' => 'Soylent Corp',   'email' => 'hello@soylent.test',   'industry' => 'Food & Beverage'],
            ['name' => 'Initech',        'email' => 'contact@initech.test', 'industry' => 'Software'],
            ['name' => 'Umbrella Group', 'email' => 'info@umbrella.test',   'industry' => 'Healthcare'],
        ]);

        $globex = Tenant::updateOrCreate(
            ['slug' => 'globex'],
            ['name' => 'Globex Media']
        );
        $this->createOwner($globex, 'Bob', 'bob@globex.test');
        $this->createMember($globex, 'Dave', 'dave@globex.test');
        $this->seedTenantDemoData($globex, [
            ['name' => 'Vandelay Industries', 'email' => 'hi@vandelay.test', 'industry' => 'Import/Export'],
            ['name' => 'Stark Enterprises',   'email' => 'info@stark.test',  'industry' => 'Technology'],
        ]);

        $this->createAdmin('Admin', 'admin@agencyhub.test');

        $this->command->info('Seeded 2 tenants with demo clients and campaigns + seeded 1 Admin');
        $this->command->info('Logins (password: password123):');
        $this->command->info('  acme   → alice@acme.test (owner), charlie@acme.test (member)');
        $this->command->info('  globex → bob@globex.test (owner), dave@globex.test (member)');
        $this->command->info('  admin → admin@agencyhub.test');
    }

    private function createOwner(Tenant $tenant, string $name, string $email): void
    {
        $user = User::firstOrNew(['email' => $email]);
        $user->tenant_id = $tenant->id;
        $user->name = $name;
        $user->password = 'password123';
        $user->role = Role::Owner;
        $user->save();
    }

    private function createMember(Tenant $tenant, string $name, string $email): void
    {
        $user = User::firstOrNew(['email' => $email]);
        $user->tenant_id = $tenant->id;
        $user->name = $name;
        $user->password = 'password123';
        $user->role = Role::Member;
        $user->save();
    }

    private function createAdmin(string $name, string $email):void 
    {
        $admin = Admin::firstOrNew(['email' => $email]);
        $admin->name = $name;
        $admin->password = 'password123';
        $admin->save();
    }

    /**
     * Seed demo clients + campaigns for one tenant. Sets the tenant context
     * explicitly because seeders run without an HTTP request.
     *
     * @param  array<int, array{name: string, email: string, industry: string}>  $clients
     */
    private function seedTenantDemoData(Tenant $tenant, array $clients): void
    {
        // Seeders have no HTTP request, so no middleware to set the current tenant.
        app(CurrentTenant::class)->set($tenant);

        foreach ($clients as $data) {
            $client = Client::firstOrCreate(
                ['tenant_id' => $tenant->id, 'contact_email' => $data['email']],
                ['name' => $data['name'], 'industry' => $data['industry']]
            );

            // Skip campaigns if this tenant already has some for this client.
            if ($client->campaigns()->exists()) {
                continue;
            }

            $this->seedCampaignsForClient($client);
        }
    }

    private function seedCampaignsForClient(Client $client): void
    {
        // Two campaigns per client so the index page has visible data.
        $samples = [
            ['name' => 'Q1 Brand Awareness',  'channel' => 'social', 'budget' => 5000, 'status' => 'active'],
            ['name' => 'Q1 Search Retarget',  'channel' => 'search', 'budget' => 3500, 'status' => 'draft'],
        ];

        foreach ($samples as $i => $sample) {
            Campaign::create([
                'client_id'  => $client->id,
                'name'       => $sample['name'] . ' — ' . $client->name,
                'channel'    => $sample['channel'],
                'budget'     => $sample['budget'],
                'start_date' => now()->addDays($i * 7)->toDateString(),
                'end_date'   => now()->addMonths(2)->addDays($i * 7)->toDateString(),
                'status'     => $sample['status'],
                'notes'      => 'Demo campaign created by the seeder.',
            ]);
        }
    }
}