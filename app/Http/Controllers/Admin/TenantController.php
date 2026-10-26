<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Tenant;
use App\Models\User;
use App\Models\Client;
use App\Models\Campaign;
use App\Models\Scopes\TenantScope;
use App\Enums\Role;
use App\Http\Requests\Admin\StoreTenantRequest;
use App\Http\Requests\Admin\UpdateTenantRequest;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Database\QueryException;
use Illuminate\View\View;

class TenantController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $search = trim($request->input('search', ''));
        $search = strtolower($search);

        $tenants = Tenant::query()
            ->with('owner')
            ->withCount('users')
            ->when($search !== '', fn ($q) => $q->whereRaw('LOWER(name) like ?', ["%{$search}%"]))
            ->orderByDesc('created_at')
            ->paginate(15)
            ->withQueryString();

        return view('admin.tenants.index', [
            'tenants' => $tenants,
            'search' => $search
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('admin.tenants.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTenantRequest $request): RedirectResponse
    {
        ['user' => $user, 'tenant' => $tenant] = DB::transaction(function () use ($request) {
            $data = $request->validated();

            $tenant = Tenant::create([
                'name' => $data['agency_name'],
                'slug' => $data['slug']
            ]);
            $user = new User();
            $user->name = $data['name'];
            $user->email = $data['email'];
            $user->password = $data['password'];  // cast hashes
            $user->role = Role::Owner;
            $user->tenant_id = $tenant->id;
            $user->save();

            return ['user' => $user, 'tenant' => $tenant];
        });
        event(new Registered($user));

        return redirect()->route('admin.tenants.index')
            ->with('status', 'Tenant Created Sucessfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(Tenant $tenant):View
    {
        $owner = $tenant->owner()->first();

        $users = $tenant->users()
            ->orderBy('role')
            ->orderBy('name')
            ->get();
        
        $clients = Client::withoutGlobalScope(TenantScope::class)
            ->where('tenant_id', $tenant->id)
            ->orderByDesc('created_at')
            ->take(10)
            ->get();
        
        $clientTotal = Client::withoutGlobalScope(TenantScope::class)
            ->where('tenant_id', $tenant->id)
            ->count();
        

        $rows = Campaign::withoutGlobalScope(TenantScope::class)
            ->where('tenant_id', $tenant->id)
            ->select(
                'status',
                DB::raw('count(*) as count'),
                DB::raw('coalesce(sum(budget), 0) as budget')
            )
            ->groupBy('status')
            ->get();
        
        $campaignTotal = (int) $rows->sum('count');

        $campaignBreakdown = $rows->map(fn ($r) => [
            'status' => $r->status,
            'count'  => (int) $r->count,
            'budget' => (float) $r->budget,
        ])->values()->all();

        return view('admin.tenants.show', [
            'tenant' => $tenant,
            'owner' => $owner,
            'users' => $users,
            'clients' => $clients,
            'clientTotal' => $clientTotal,
            'campaignTotal' => $campaignTotal,
            'campaignBreakdown' => $campaignBreakdown
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Tenant $tenant):View
    {
        return view('admin.tenants.edit', compact('tenant'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTenantRequest $request, Tenant $tenant):RedirectResponse
    {
        $data = $request->validated();
        $tenant->update([
            'name' => $data['agency_name'],
            'slug' => $data['slug'],
        ]);
        
        return redirect()
            ->route('admin.tenants.index')
            ->with('status', 'Tenant Updated Successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Tenant $tenant):RedirectResponse
    {
        try {
            DB::transaction(fn () => $tenant->delete());
        } 
        catch (QueryException $e) {
            return redirect()
                ->route('admin.tenants.index')
                ->with('error', 'Cannot delete this tenant — they have clients / campaigns attached.');
        }

        return redirect()
            ->route('admin.tenants.index')
            ->with('status', 'Tenant (and users of this tenant) Deleted Successfully');
    }
    
}
