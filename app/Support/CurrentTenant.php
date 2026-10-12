<?php

namespace App\Support;

use App\Models\Tenant;
use App\Exceptions\NoTenantContextException;

class CurrentTenant
{
    private ?Tenant $tenant = null;

    public function set(Tenant $tenant): void
    {
        $this->tenant = $tenant;
    }

    public function get(): ?Tenant
    {
        return $this->tenant;
    }

    public function has(): bool
    {
        return $this->tenant !== null;
    }

    public function id(): int
    {
        if (! $this->has()) {
            throw new NoTenantContextException();
        }
        return $this->tenant->id;
    }

    public function forget(): void
    {
        $this->tenant = null;
    }
}
