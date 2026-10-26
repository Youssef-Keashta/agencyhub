<?php

namespace Tests\Feature\Admin;

use App\Models\Admin;
use App\Models\User;
use App\Models\Tenant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    private const GUARD = 'admin';

    public function test_login_screen_can_be_rendered(): void
    {
        $this->get(route('admin.login'))->assertOk();
    }

    public function test_admin_can_authenticate_using_the_login_screen(): void
    {
        $admin = Admin::factory()->create();

        $response = $this->post(route('admin.login'), [
            'email' => $admin->email,
            'password' => 'password',
        ]);

        $this->assertAuthenticatedAs($admin, self::GUARD);
        $response->assertRedirect(route('admin.dashboard'));
    }

    public function test_admin_cannot_authenticate_with_invalid_password(): void
    {
        $admin = Admin::factory()->create();

        $response = $this->post(route('admin.login'), [
            'email' => $admin->email,
            'password' => 'wrong-password',
        ]);

        $this->assertGuest(self::GUARD);
        $response->assertSessionHasErrors('email');
    }

    public function test_admin_can_logout(): void
    {
        $admin = Admin::factory()->create();

        $response = $this->actingAs($admin, self::GUARD)->post(route('admin.logout'));

        $this->assertGuest(self::GUARD);
        $response->assertRedirect('/');
    }

    public function test_guest_is_redirected_to_admin_login_from_admin_dashboard(): void
    {
        $response = $this->get(route('admin.dashboard'));

        $response->assertRedirect(route('admin.login'));
        $this->assertGuest('admin');
    }

    public function test_web_user_cannot_access_admin_dashboard(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user, 'web')->get(route('admin.dashboard'));

        $response->assertRedirect(route('admin.login'));
        $this->assertGuest('admin');
        $this->assertAuthenticatedAs($user, 'web');
    }

    public function test_admin_cannot_access_tenant_dashboard(): void
    {
        $admin  = Admin::factory()->create();
        $tenant = Tenant::factory()->create();

        $this->post(route('admin.login'), [
            'email'    => $admin->email,
            'password' => 'password',
        ]);

        $response = $this->get(route('tenant.dashboard', ['tenant' => $tenant->slug]));

        $response->assertRedirect(route('login'));
        $this->assertGuest('web');
        $this->assertAuthenticatedAs($admin, 'admin');
    }
}
