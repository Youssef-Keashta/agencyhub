<?php

namespace Tests\Feature\Tenancy;

use App\Exceptions\NoTenantContextException;
use App\Models\Campaign;
use App\Models\Client;
use App\Support\CurrentTenant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CampaignIsolationTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_lists_only_campaigns_from_their_own_tenant(): void
    {
        [$alice, $tenantA] = $this->createTenantWithOwner('acme', 'Alice', 'alice@acme.test');
        [$bob, $tenantB]   = $this->createTenantWithOwner('globex', 'Bob', 'bob@globex.test');

        app(CurrentTenant::class)->set($tenantA);
        $clientA = Client::factory()->create(['name' => 'Acme Client']);
        Campaign::factory()->for($clientA)->create(['name' => 'Acme Campaign']);

        app(CurrentTenant::class)->set($tenantB);
        $clientB = Client::factory()->create(['name' => 'Globex Client']);
        Campaign::factory()->for($clientB)->create(['name' => 'Globex Campaign']);

        $response = $this->actingAs($alice)->get('/acme/campaigns');

        $response->assertStatus(200);
        $response->assertSee('Acme Campaign');
        $response->assertDontSee('Globex Campaign');
    }

    public function test_requesting_another_tenants_campaign_returns_404(): void
    {
        [$alice, $tenantA] = $this->createTenantWithOwner('acme', 'Alice', 'alice@acme.test');
        [, $tenantB]       = $this->createTenantWithOwner('globex', 'Bob', 'bob@globex.test');

        app(CurrentTenant::class)->set($tenantB);
        $clientB = Client::factory()->create();
        $bobCampaign = Campaign::factory()->for($clientB)->create();

        $response = $this->actingAs($alice)->get("/acme/campaigns/{$bobCampaign->id}");

        $response->assertStatus(404);
    }

    public function test_campaign_cannot_reference_client_from_another_tenant(): void
    {
        [$alice] = $this->createTenantWithOwner('acme', 'Alice', 'alice@acme.test');
        [, $tenantB] = $this->createTenantWithOwner('globex', 'Bob', 'bob@globex.test');

        // Bob has a client. Alice will try to attach a campaign to it.
        app(CurrentTenant::class)->set($tenantB);
        $bobClient = Client::factory()->create(['name' => 'Bob Client']);

        // Alice submits a campaign referencing Bob's client ID.
        $response = $this->actingAs($alice)->post('/acme/campaigns', [
            'client_id' => $bobClient->id,
            'name' => 'Sneaky Campaign',
            'channel' => 'social',
            'budget' => 1000,
            'start_date' => '2026-01-01',
            'end_date' => '2026-02-01',
            'status' => 'draft',
        ]);

        $response->assertSessionHasErrors('client_id');
        $this->assertDatabaseMissing('campaigns', ['name' => 'Sneaky Campaign']);
    }

    public function test_forged_tenant_id_on_campaign_create_is_ignored(): void
    {
        [$alice, $tenantA] = $this->createTenantWithOwner('acme', 'Alice', 'alice@acme.test');

        app(CurrentTenant::class)->set($tenantA);
        $aliceClient = Client::factory()->create();

        $response = $this->actingAs($alice)->post('/acme/campaigns', [
            'client_id' => $aliceClient->id,
            'name' => 'Legit Campaign',
            'channel' => 'search',
            'budget' => 2500,
            'start_date' => '2026-03-01',
            'end_date' => '2026-04-01',
            'status' => 'active',
            'tenant_id' => 999,
        ]);

        $response->assertRedirect();

        $created = Campaign::withoutGlobalScopes()
            ->where('name', 'Legit Campaign')
            ->first();

        $this->assertNotNull($created);
        $this->assertSame($tenantA->id, $created->tenant_id);
        $this->assertNotSame(999, $created->tenant_id);
    }

    public function test_querying_campaigns_without_tenant_context_throws(): void
    {
        $this->expectException(NoTenantContextException::class);

        Campaign::all();
    }
}