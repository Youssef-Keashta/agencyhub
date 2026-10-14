<?php

namespace Tests\Feature\Tenancy;

use App\Enums\Role;
use App\Models\Campaign;
use App\Models\Client;
use App\Models\User;
use App\Support\CurrentTenant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_member_cannot_delete_clients(): void
    {
        [$alice, $tenant] = $this->createTenantWithOwner('acme', 'Alice', 'alice@acme.test');
        $member = User::factory()->create([
            'tenant_id' => $tenant->id,
            'email' => 'charlie@acme.test',
        ]);

        app(CurrentTenant::class)->set($tenant);
        $client = Client::factory()->create();

        $response = $this->actingAs($member)->delete("/acme/clients/{$client->id}");

        $response->assertStatus(403);
        $this->assertDatabaseHas('clients', ['id' => $client->id]);
    }

    public function test_member_cannot_delete_campaigns(): void
    {
        [, $tenant] = $this->createTenantWithOwner('acme', 'Alice', 'alice@acme.test');
        $member = User::factory()->create([
            'tenant_id' => $tenant->id,
            'email' => 'charlie@acme.test',
        ]);

        app(CurrentTenant::class)->set($tenant);
        $client = Client::factory()->create();
        $campaign = Campaign::factory()->for($client)->create();

        $response = $this->actingAs($member)->delete("/acme/campaigns/{$campaign->id}");

        $response->assertStatus(403);
        $this->assertDatabaseHas('campaigns', ['id' => $campaign->id]);
    }

    public function test_owner_can_delete_clients(): void
    {
        [$alice, $tenant] = $this->createTenantWithOwner('acme', 'Alice', 'alice@acme.test');

        app(CurrentTenant::class)->set($tenant);
        $client = Client::factory()->create();

        $response = $this->actingAs($alice)->delete("/acme/clients/{$client->id}");

        $response->assertRedirect();
        $this->assertDatabaseMissing('clients', ['id' => $client->id]);
    }

    public function test_member_cannot_access_members_index(): void
    {
        [, $tenant] = $this->createTenantWithOwner('acme', 'Alice', 'alice@acme.test');
        $member = User::factory()->create([
            'tenant_id' => $tenant->id,
            'email' => 'charlie@acme.test',
        ]);

        $response = $this->actingAs($member)->get('/acme/members');

        $response->assertStatus(403);
    }

    public function test_owner_can_add_member(): void
    {
        [$alice, $tenant] = $this->createTenantWithOwner('acme', 'Alice', 'alice@acme.test');

        $response = $this->actingAs($alice)->post('/acme/members', [
            'name' => 'Charlie',
            'email' => 'charlie@acme.test',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect();

        $member = User::where('email', 'charlie@acme.test')->first();
        $this->assertNotNull($member);
        $this->assertSame($tenant->id, $member->tenant_id);
        $this->assertSame(Role::Member, $member->role);
    }

    public function test_owner_cannot_remove_another_owner(): void
    {
        [$alice, $tenant] = $this->createTenantWithOwner('acme', 'Alice', 'alice@acme.test');

        $otherOwner = User::factory()->owner()->create([
            'tenant_id' => $tenant->id,
            'email' => 'other.owner@acme.test',
        ]);

        $response = $this->actingAs($alice)->delete("/acme/members/{$otherOwner->id}");

        $response->assertRedirect();
        $this->assertDatabaseHas('users', ['id' => $otherOwner->id]);
    }

    public function test_owner_can_remove_member(): void
    {
        [$alice, $tenant] = $this->createTenantWithOwner('acme', 'Alice', 'alice@acme.test');

        $member = User::factory()->create([
            'tenant_id' => $tenant->id,
            'email' => 'charlie@acme.test',
        ]);

        $response = $this->actingAs($alice)->delete("/acme/members/{$member->id}");

        $response->assertRedirect();
        $this->assertDatabaseMissing('users', ['id' => $member->id]);
    }
}