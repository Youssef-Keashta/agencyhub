<?php

namespace App\Http\Controllers;

use App\Enums\Role;
use App\Models\Tenant;
use App\Http\Requests\StoreMemberRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class MemberController extends Controller
{
    public function index(): View
    {
        return view('members.index', [
            'members' => User::where('tenant_id', auth()->user()->tenant_id)
                ->orderBy('name')
                ->get(),
        ]);
    }

    public function create(): View
    {
        return view('members.create');
    }

    public function store(StoreMemberRequest $request): RedirectResponse
    {
        $user = new User();
        $user->name = $request->validated('name');
        $user->email = $request->validated('email');
        $user->password = $request->validated('password');
        $user->tenant_id = auth()->user()->tenant_id;
        $user->role = Role::Member;
        $user->save();

        return redirect()
            ->route('tenant.members.index', ['tenant' => auth()->user()->tenant->slug])
            ->with('status', 'Member added.');
    }

    public function destroy(Tenant $tenant, string $member): RedirectResponse
    {
        $user = User::where('tenant_id', auth()->user()->tenant_id)
            ->findOrFail($member);

        if ($user->isOwner()) {
            return redirect()
                ->route('tenant.members.index', ['tenant' => auth()->user()->tenant->slug])
                ->with('error', 'Cannot remove an owner.');
        }

        if ($user->id === auth()->user()->id) {
            return redirect()
                ->route('tenant.members.index', ['tenant' => auth()->user()->tenant->slug])
                ->with('error', 'You cannot remove yourself.');
        }

        $user->delete();

        return redirect()
            ->route('tenant.members.index', ['tenant' => auth()->user()->tenant->slug])
            ->with('status', 'Member removed.');
    }
}