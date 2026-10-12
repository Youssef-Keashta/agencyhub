<?php

namespace Tests;

use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        error_reporting(E_ALL & ~E_DEPRECATED & ~E_USER_DEPRECATED);
        parent::setUp();
    }

    /**
     * Create a tenant with one owner user and return both.
     *
     * @return array{0: User, 1: Tenant}
     */
    protected function createTenantWithOwner(
        string $slug,
        string $ownerName = 'Owner',
        ?string $ownerEmail = null,
    ): array {
        $tenant = Tenant::factory()->create([
            'slug' => $slug,
            'name' => ucfirst($slug) . ' Agency',
        ]);

        $user = User::factory()->owner()->create([
            'tenant_id' => $tenant->id,
            'name' => $ownerName,
            'email' => $ownerEmail ?? "owner@{$slug}.test",
        ]);

        return [$user, $tenant];
    }
}