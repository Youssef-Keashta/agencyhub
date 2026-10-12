<?php

namespace Tests\Feature\Auth;

use App\Enums\Role;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_screen_can_be_rendered(): void
    {
        $response = $this->get('/register');
        $response->assertStatus(200);
    }

    public function test_new_tenant_and_owner_can_register(): void
    {
        $response = $this->post('/register', [
            'agency_name' => 'Acme Marketing',
            'slug' => 'acme',
            'name' => 'Alice',
            'email' => 'alice@acme.test',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect(route('tenant.dashboard', ['tenant' => 'acme']));
        $this->assertAuthenticated();

        $tenant = Tenant::where('slug', 'acme')->first();
        $this->assertNotNull($tenant);
        $this->assertSame('Acme Marketing', $tenant->name);

        $user = User::where('email', 'alice@acme.test')->first();
        $this->assertNotNull($user);
        $this->assertSame('Alice', $user->name);
        $this->assertSame($tenant->id, $user->tenant_id);
        $this->assertSame(Role::Owner, $user->role);
    }

    public function test_duplicate_slug_is_rejected(): void
    {
        Tenant::factory()->create(['slug' => 'acme']);

        $response = $this->post('/register', [
            'agency_name' => 'Some Other Agency',
            'slug' => 'acme',
            'name' => 'Bob',
            'email' => 'bob@other.test',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertSessionHasErrors('slug');

        $this->assertDatabaseMissing('users', ['email' => 'bob@other.test']);
    }

    public function test_reserved_slug_is_rejected(): void
    {
        $response = $this->post('/register', [
            'agency_name' => '...',
            'slug' => 'dashboard',
            'name' => 'Charlie',
            'email' => 'charlie@other.test',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertSessionHasErrors('slug');
    }

    public function test_invalid_slug_format_is_rejected(): void
    {
        $response = $this->post('/register', [
            'agency_name' => '...',
            'slug' => 'Acme Inc',
            'name' => 'Mohsen',
            'email' => 'mohsen@other.test',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertSessionHasErrors('slug');
    }

    public function test_duplicate_email_is_rejected(): void
    {
        User::factory()->create(['email' => 'alice@acme.test']);

        $response = $this->post('/register', [
            'agency_name' => 'Some Other Agency',
            'slug' => 'other',
            'name' => 'Bob',
            'email' => 'alice@acme.test',       // collision
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertDatabaseMissing('tenants', ['slug' => 'other']);
    }
}