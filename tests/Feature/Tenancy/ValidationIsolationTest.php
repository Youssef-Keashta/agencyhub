<?php

namespace Tests\Feature\Tenancy;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ValidationIsolationTest extends TestCase
{
    use RefreshDatabase;

    public function test_same_contact_email_is_allowed_in_different_tenants(): void
    {
        [$alice] = $this->createTenantWithOwner('acme', 'Alice', 'alice@acme.test');
        [$bob]   = $this->createTenantWithOwner('globex', 'Bob', 'bob@globex.test');

        $payload = [
            'name' => 'Shared Client',
            'contact_email' => 'shared@example.test',
        ];

        // Alice creates a client with email X.
        $this->actingAs($alice)->post('/acme/clients', $payload)
            ->assertRedirect()
            ->assertSessionHasNoErrors();

        // Bob creates a client with the SAME email X under his tenant.
        $this->actingAs($bob)->post('/globex/clients', $payload)
            ->assertRedirect()
            ->assertSessionHasNoErrors();
    }

    public function test_same_contact_email_is_blocked_within_the_same_tenant(): void
    {
        [$alice] = $this->createTenantWithOwner('acme', 'Alice', 'alice@acme.test');

        $payload = [
            'name' => 'First Client',
            'contact_email' => 'dup@example.test',
        ];

        // First creation succeeds.
        $this->actingAs($alice)->post('/acme/clients', $payload)
            ->assertSessionHasNoErrors();

        // Second creation under the same tenant fails validation.
        $this->actingAs($alice)->post('/acme/clients', [
            'name' => 'Second Client',
            'contact_email' => 'dup@example.test',
        ])->assertSessionHasErrors('contact_email');
    }
}