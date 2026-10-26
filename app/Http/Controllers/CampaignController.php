<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCampaignRequest;
use App\Http\Requests\UpdateCampaignRequest;
use App\Models\Campaign;
use App\Models\Client;
use App\Models\Tenant;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CampaignController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim($request->input('search', ''));
        $search = strtolower($search);

        $campaigns = Campaign::query()
            ->with('client')
            ->when($search !== '', fn ($q) => $q->whereRaw('LOWER(name) like ?', ["%{$search}%"]))
            ->orderByDesc('created_at')
            ->paginate(15)
            ->withQueryString();

        return view('campaigns.index', [
            'campaigns' => $campaigns,
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        return view('campaigns.create', [
            'clients' => Client::orderBy('name')->get(),
        ]);
    }

    public function store(StoreCampaignRequest $request, Tenant $tenant): RedirectResponse
    {
        Campaign::create($request->validated());

        return redirect()
            ->route('tenant.campaigns.index', ['tenant' => auth()->user()->tenant->slug])
            ->with('status', 'Campaign created.');
    }

    public function show(Tenant $tenant, string $campaign): View
    {
        $campaign = Campaign::with('client')->findOrFail($campaign);

        return view('campaigns.show', compact('campaign'));
    }

    public function edit(Tenant $tenant, string $campaign): View
    {
        $campaign = Campaign::findOrFail($campaign);

        return view('campaigns.edit', [
            'campaign' => $campaign,
            'clients' => Client::orderBy('name')->get(),
        ]);
    }

    public function update(UpdateCampaignRequest $request, Tenant $tenant, string $campaign): RedirectResponse
    {
        $campaign = Campaign::findOrFail($campaign);
        $campaign->update($request->validated());

        return redirect()
            ->route('tenant.campaigns.index', ['tenant' => auth()->user()->tenant->slug])
            ->with('status', 'Campaign updated.');
    }

    public function destroy(Tenant $tenant, string $campaign): RedirectResponse
    {
        $campaign = Campaign::findOrFail($campaign);

        $this->authorize('delete', $campaign); 

        $campaign->delete();

        return redirect()
            ->route('tenant.campaigns.index', ['tenant' => auth()->user()->tenant->slug])
            ->with('status', 'Campaign deleted.');
    }
}