<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Tenant;
use App\Http\Requests\StoreClientRequest;
use App\Http\Requests\UpdateClientRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ClientController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $search = trim($request->input('search', ''));
        $search = strtolower($search);

        $clients = Client::query()
            ->when($search !== '', fn ($q) => $q->whereRaw('LOWER(name) like ?', ["%{$search}%"]))
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('clients.index', [
            'clients' => $clients,
            'search' => $search,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('clients.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreClientRequest $request)
    {
        Client::create($request->validated());
        return redirect()
            ->route('tenant.clients.index', ['tenant' => auth()->user()->tenant->slug])
            ->with('status', 'Client created.');    
    }

    /**
     * Display the specified resource.
     */
    public function show(Tenant $tenant, string $client)
    {   
        $client = Client::findOrFail($client);
        return view('clients.show', compact('client'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Tenant $tenant, string $client)
    {
        $client = Client::findOrFail($client);
        return view('clients.edit', compact('client'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateClientRequest $request, Tenant $tenant, string $client)
    {
        $client = Client::findOrFail($client);
        $client->update($request->validated());
        return redirect()
            ->route('tenant.clients.index', ['tenant' => auth()->user()->tenant->slug])
            ->with('status', 'Client updated.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Tenant $tenant, string $client): RedirectResponse
    {
        $client = Client::findOrFail($client);

        $this->authorize('delete', $client);

        try {
            $client->delete();
        } catch (QueryException $e) {
            return redirect()
                ->route('tenant.clients.index', ['tenant' => auth()->user()->tenant->slug])
                ->with('error', 'Cannot delete this client — they have campaigns attached.');
        }

        return redirect()
            ->route('tenant.clients.index', ['tenant' => auth()->user()->tenant->slug])
            ->with('status', 'Client deleted.');
    }
}
