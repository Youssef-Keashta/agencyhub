<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;
use App\Models\Tenant;
use App\Enums\Role;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Tenant>
 */
class TenantFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->company(),
            'slug' => fake()->unique()->slug(2),
        ];
    }

    public function configure(): static
    {
        return $this->afterCreating(function (Tenant $tenant) {
            $hasOwner = User::where('tenant_id', $tenant->id)
                ->where('role', Role::Owner)
                ->exists();

            if (! $hasOwner) {
                User::factory()->create([
                    'tenant_id' => $tenant->id,
                    'role'      => Role::Owner,
                ]);
            }
        });
    }
}