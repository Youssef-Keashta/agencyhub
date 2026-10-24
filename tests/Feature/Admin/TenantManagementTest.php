<?php

namespace Tests\Feature\Admin;

use App\Models\Admin;
use App\Models\Campaign;
use App\Models\Client;
use App\Models\Tenant;
use App\Models\User;
use App\Support\CurrentTenant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TenantManagementTest extends TestCase
{
    use RefreshDatabase;

    private const GUARD = 'admin';

    public function test_guest_is_redirected_from_all_tenant_crud_routes(): void
    {
        $tenant = Tenant::factory()->create();

        $login = route('admin.login');

        $this->get(route('admin.tenants.index'))->assertRedirect($login);
        $this->get(route('admin.tenants.create'))->assertRedirect($login);
        $this->get(route('admin.tenants.show', $tenant))->assertRedirect($login);
        $this->get(route('admin.tenants.edit', $tenant))->assertRedirect($login);

        $this->post(route('admin.tenants.store'), [
            'agency_name' => 'X', 'slug' => 'x', 'name' => 'X',
            'email' => 'x@x.test', 'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ])->assertRedirect($login);

        $this->put(route('admin.tenants.update', $tenant), [
            'agency_name' => 'X', 'slug' => 'x',
        ])->assertRedirect($login);

        $this->delete(route('admin.tenants.destroy', $tenant))->assertRedirect($login);

        $this->assertGuest(self::GUARD);
    }

    public function test_admin_can_view_tenant_index(): void
    {
        $admin   = Admin::factory()->create();
        $tenants = Tenant::factory()->count(3)->create();

        $response = $this->actingAs($admin, self::GUARD)
            ->get(route('admin.tenants.index'));

        $response->assertOk();

        foreach ($tenants as $tenant) {
            $response->assertSee($tenant->name);
            $response->assertSee($tenant->slug);
            if ($tenant->owner) {
                $response->assertSee($tenant->owner->name);
            }
        }
    }

    public function test_admin_can_create_tenant(): void
    {
        $admin = Admin::factory()->create();

        $payload = [
            'agency_name'           => 'Acme Agency',
            'slug'                  => 'acme',
            'name'                  => 'Jane Owner',
            'email'                 => 'jane@acme.test',
            'password'              => 'Password123!',
            'password_confirmation' => 'Password123!',
        ];

        $response = $this->actingAs($admin, self::GUARD)
            ->post(route('admin.tenants.store'), $payload);

        $response->assertRedirect(route('admin.tenants.index'));
        $response->assertSessionHasNoErrors();

        $this->assertDatabaseHas('tenants', [
            'name' => 'Acme Agency',
            'slug' => 'acme',
        ]);

        $tenant = Tenant::where('slug', 'acme')->firstOrFail();

        $this->assertDatabaseHas('users', [
            'email'     => 'jane@acme.test',
            'tenant_id' => $tenant->id,
        ]);

        $this->assertNotNull($tenant->owner);
        $this->assertSame('jane@acme.test', $tenant->owner->email);
    }

    public function test_store_requires_all_fields(): void
    {
        $admin = Admin::factory()->create();

        $response = $this->actingAs($admin, self::GUARD)
            ->post(route('admin.tenants.store'), []);

        $response->assertSessionHasErrors([
            'agency_name', 'slug', 'name', 'email', 'password',
        ]);
        $this->assertDatabaseCount('tenants', 0);
    }

    public function test_store_rejects_duplicate_slug(): void
    {
        $admin = Admin::factory()->create();
        Tenant::factory()->create(['slug' => 'taken']);

        $response = $this->actingAs($admin, self::GUARD)
            ->post(route('admin.tenants.store'), [
                'agency_name'           => 'Other Agency',
                'slug'                  => 'taken',
                'name'                  => 'Other Owner',
                'email'                 => 'other@test.test',
                'password'              => 'Password123!',
                'password_confirmation' => 'Password123!',
            ]);

        $response->assertSessionHasErrors('slug');
    }

    public function test_store_rejects_duplicate_owner_email(): void
    {
        $admin  = Admin::factory()->create();
        $tenant = Tenant::factory()->create();
        User::factory()->create([
            'email'     => 'already@taken.test',
            'tenant_id' => $tenant->id,
        ]);

        $response = $this->actingAs($admin, self::GUARD)
            ->post(route('admin.tenants.store'), [
                'agency_name'           => 'Fresh Agency',
                'slug'                  => 'fresh-slug',
                'name'                  => 'Fresh Owner',
                'email'                 => 'already@taken.test',
                'password'              => 'Password123!',
                'password_confirmation' => 'Password123!',
            ]);

        $response->assertSessionHasErrors('email');
    }

    public function test_store_rejects_invalid_slug_format(): void
    {
        $admin = Admin::factory()->create();

        $response = $this->actingAs($admin, self::GUARD)
            ->post(route('admin.tenants.store'), [
                'agency_name'           => 'Agency',
                'slug'                  => 'Not_A_Valid_Slug',
                'name'                  => 'Owner',
                'email'                 => 'o@a.test',
                'password'              => 'Password123!',
                'password_confirmation' => 'Password123!',
            ]);

        $response->assertSessionHasErrors('slug');
    }

    public function test_store_rejects_reserved_slug(): void
    {
        $admin = Admin::factory()->create();

        $response = $this->actingAs($admin, self::GUARD)
            ->post(route('admin.tenants.store'), [
                'agency_name'           => 'Admin Agency',
                'slug'                  => 'admin',
                'name'                  => 'Owner',
                'email'                 => 'o@a.test',
                'password'              => 'Password123!',
                'password_confirmation' => 'Password123!',
            ]);

        $response->assertSessionHasErrors('slug');
    }

    public function test_store_rejects_mismatched_password_confirmation(): void
    {
        $admin = Admin::factory()->create();

        $response = $this->actingAs($admin, self::GUARD)
            ->post(route('admin.tenants.store'), [
                'agency_name'           => 'Agency',
                'slug'                  => 'a-ok',
                'name'                  => 'Owner',
                'email'                 => 'o@a.test',
                'password'              => 'Password123!',
                'password_confirmation' => 'Different!',
            ]);

        $response->assertSessionHasErrors('password');
    }

    public function test_admin_can_update_tenant(): void
    {
        $admin  = Admin::factory()->create();
        $tenant = Tenant::factory()->create([
            'name' => 'Old Name',
            'slug' => 'old-slug',
        ]);

        $owner = $tenant->owner;
        $this->assertNotNull($owner, 'Tenant factory must create an owner user');

        $response = $this->actingAs($admin, self::GUARD)
            ->put(route('admin.tenants.update', $tenant), [
                'agency_name' => 'New Name',
                'slug'        => 'new-slug',
            ]);

        $response->assertRedirect(route('admin.tenants.index'));
        $response->assertSessionHasNoErrors();

        $tenant->refresh();
        $this->assertSame('New Name', $tenant->name);
        $this->assertSame('new-slug', $tenant->slug);

        $this->assertDatabaseHas('users', [
            'id'        => $owner->id,
            'tenant_id' => $tenant->id,
        ]);
    }

    public function test_update_allows_keeping_own_slug(): void
    {
        $admin  = Admin::factory()->create();
        $tenant = Tenant::factory()->create(['slug' => 'self-slug']);

        $response = $this->actingAs($admin, self::GUARD)
            ->put(route('admin.tenants.update', $tenant), [
                'agency_name' => $tenant->name,
                'slug'        => 'self-slug', // unchanged
            ]);

        $response->assertSessionHasNoErrors();
        $this->assertSame('self-slug', $tenant->fresh()->slug);
    }

    public function test_update_rejects_another_tenants_slug(): void
    {
        $admin       = Admin::factory()->create();
        $tenant      = Tenant::factory()->create(['slug' => 'mine']);
        $otherTenant = Tenant::factory()->create(['slug' => 'theirs']);

        $response = $this->actingAs($admin, self::GUARD)
            ->put(route('admin.tenants.update', $tenant), [
                'agency_name' => $tenant->name,
                'slug'        => 'theirs',
            ]);

        $response->assertSessionHasErrors('slug');
        $this->assertSame('mine', $tenant->fresh()->slug);
    }

    public function test_admin_can_delete_empty_tenant_and_cascade_removes_users(): void
    {
        $admin  = Admin::factory()->create();
        $tenant = Tenant::factory()->create();

        $owner = $tenant->owner;
        $this->assertNotNull($owner, 'Tenant factory must create an owner user');

        $extraUsers = User::factory()->count(2)->create(['tenant_id' => $tenant->id]);

        $response = $this->actingAs($admin, self::GUARD)
            ->delete(route('admin.tenants.destroy', $tenant));

        $response->assertRedirect(route('admin.tenants.index'));
        $response->assertSessionHasNoErrors();

        $this->assertDatabaseMissing('tenants', ['id' => $tenant->id]);

        // Cascade: owner + every additional user with this tenant_id is gone
        $this->assertDatabaseMissing('users', ['id' => $owner->id]);
        foreach ($extraUsers as $user) {
            $this->assertDatabaseMissing('users', ['id' => $user->id]);
        }
        $this->assertSame(0, User::where('tenant_id', $tenant->id)->count());
    }

    public function test_admin_cannot_delete_tenant_with_clients(): void
    {
        $admin  = Admin::factory()->create();
        $tenant = Tenant::factory()->create();
        app(CurrentTenant::class)->set($tenant);
        Client::factory()->create(['tenant_id' => $tenant->id]);

        $response = $this->actingAs($admin, self::GUARD)
            ->delete(route('admin.tenants.destroy', $tenant));

        $response->assertSessionHas('error');

        $this->assertDatabaseHas('tenants', ['id' => $tenant->id]);
        $this->assertDatabaseHas('clients', ['tenant_id' => $tenant->id]);
    }

    public function test_admin_cannot_delete_tenant_with_campaigns(): void
    {
        $admin  = Admin::factory()->create();
        $tenant = Tenant::factory()->create();
        app(CurrentTenant::class)->set($tenant);
        $client = Client::factory()->create(['tenant_id' => $tenant->id]);

        Campaign::factory()->create([
            'tenant_id' => $tenant->id,
            'client_id' => $client->id,
        ]);

        $response = $this->actingAs($admin, self::GUARD)
            ->delete(route('admin.tenants.destroy', $tenant));

        $response->assertSessionHas('error');

        $this->assertDatabaseHas('tenants', ['id' => $tenant->id]);
        $this->assertDatabaseHas('campaigns', ['tenant_id' => $tenant->id]);
    }
}