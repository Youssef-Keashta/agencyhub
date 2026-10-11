<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Tenant;
use App\Enums\Role;
use App\Http\Requests\RegisterTenantRequest;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(RegisterTenantRequest $request): RedirectResponse
    {
        ['user' => $user, 'tenant' => $tenant] = DB::transaction(function () use ($request) {
            $validatedData = $request->validated();

            $tenant = Tenant::create([
                'name' => $validatedData['agency_name'],
                'slug' => $validatedData['slug']
            ]);

            $user = new User();
            $user->name = $validatedData['name'];
            $user->email = $validatedData['email'];
            $user->password = $validatedData['password'];  // cast hashes
            $user->role = Role::Owner;
            $user->tenant_id = $tenant->id;
            $user->save();

            return ['user' => $user, 'tenant' => $tenant];
        });

        event(new Registered($user));

        Auth::login($user);

        return redirect()->route('tenant.dashboard', ['tenant' => $tenant->slug]);
    }
}
