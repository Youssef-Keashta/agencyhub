<?php

namespace App\Models\Scopes;

use Illuminate\Database\Eloquent\Scope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use App\Support\CurrentTenant;
use App\Exceptions\NoTenantContextException;

class TenantScope implements Scope
{
    public function apply(Builder $builder, Model $model): void
    {
        if (! app(CurrentTenant::class)->has()) {
            throw NoTenantContextException::forQuery($model::class);
        }

        $builder->where(
            $model->getTable() . '.tenant_id',
            app(CurrentTenant::class)->id()
        );
    }
}