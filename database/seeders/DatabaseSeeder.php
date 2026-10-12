<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\Tenant;
use App\Models\User;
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

        $globex = Tenant::updateOrCreate(
            ['slug' => 'globex'],
            ['name' => 'Globex Media']
        );

        $this->createOwner($globex, 'Bob', 'bob@globex.test');

        $this->command->info('Seeded 2 tenants (acme, globex) with 1 owner each.');
        $this->command->info('Login: alice@acme.test / password123 or bob@globex.test / password123');
    }

    private function createOwner(Tenant $tenant, string $name, string $email): void
    {
        $user = User::firstOrNew(['email' => $email]);

        $user->tenant_id = $tenant->id;
        $user->name      = $name;
        $user->password  = 'password123';
        $user->role      = Role::Owner;
        $user->save();
    }
}