<?php

namespace Tests\Feature\Tenancy;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TenantMiddlewareTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_cannot_access_another_tenants_url(): void
    {
        [$alice] = $this->createTenantWithOwner('acme', 'Alice', 'alice@acme.test');
        $this->createTenantWithOwner('globex', 'Bob', 'bob@globex.test');

        // Alice is logged in. Visiting Globex's dashboard URL should 404.
        $response = $this->actingAs($alice)->get('/globex/dashboard');
        $response->assertStatus(404);

        // Visiting her own tenant's dashboard works.
        $ownResponse = $this->actingAs($alice)->get('/acme/dashboard');
        $ownResponse->assertStatus(200);
    }

    public function test_unknown_tenant_slug_returns_404(): void
    {
        [$alice] = $this->createTenantWithOwner('acme', 'Alice', 'alice@acme.test');

        $response = $this->actingAs($alice)->get('/nonexistent/dashboard');
        $response->assertStatus(404);
    }
}