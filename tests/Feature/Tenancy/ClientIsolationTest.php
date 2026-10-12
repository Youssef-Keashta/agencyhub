<?php

namespace Tests\Feature\Tenancy;

use App\Exceptions\NoTenantContextException;
use App\Models\Client;
use App\Support\CurrentTenant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClientIsolationTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_lists_only_clients_from_their_own_tenant(): void
    {
        [$alice, $tenantA] = $this->createTenantWithOwner('acme', 'Alice', 'alice@acme.test');
        [$bob, $tenantB]   = $this->createTenantWithOwner('globex', 'Bob', 'bob@globex.test');

        app(CurrentTenant::class)->set($tenantA);
        Client::factory()->create(['name' => 'Acme Client', 'contact_email' => 'c@acme.test']);

        app(CurrentTenant::class)->set($tenantB);
        Client::factory()->create(['name' => 'Globex Client', 'contact_email' => 'c@globex.test']);

        $response = $this->actingAs($alice)->get('/acme/clients');

        $response->assertStatus(200);
        $response->assertSee('Acme Client');
        $response->assertDontSee('Globex Client');
    }

    public function test_requesting_another_tenants_client_returns_404(): void
    {
        [$alice, $tenantA] = $this->createTenantWithOwner('acme', 'Alice', 'alice@acme.test');
        [, $tenantB]       = $this->createTenantWithOwner('globex', 'Bob', 'bob@globex.test');

        app(CurrentTenant::class)->set($tenantB);
        $bobClient = Client::factory()->create(['name' => 'Globex Client']);

        $response = $this->actingAs($alice)->get("/acme/clients/{$bobClient->id}");

        $response->assertStatus(404);
    }

    public function test_forged_tenant_id_on_create_is_ignored(): void
    {
        [$alice, $tenantA] = $this->createTenantWithOwner('acme', 'Alice', 'alice@acme.test');

        $response = $this->actingAs($alice)->post('/acme/clients', [
            'name' => 'Forged Client',
            'contact_email' => 'forged@acme.test',
            'tenant_id' => 999,
        ]);

        $response->assertRedirect();

        $created = Client::withoutGlobalScopes()
            ->where('contact_email', 'forged@acme.test')
            ->first();

        $this->assertNotNull($created);
        $this->assertSame($tenantA->id, $created->tenant_id);
        $this->assertNotSame(999, $created->tenant_id);
    }

    public function test_querying_clients_without_tenant_context_throws(): void
    {
        $this->expectException(NoTenantContextException::class);

        Client::all();
    }
}