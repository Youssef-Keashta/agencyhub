<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ $tenant->name }} — Dashboard
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Stat cards --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-sm text-gray-500 dark:text-gray-400 uppercase tracking-wider">Clients</div>
                    <div class="mt-2 text-3xl font-semibold text-gray-900 dark:text-gray-100">
                        {{ $clientCount }}
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-sm text-gray-500 dark:text-gray-400 uppercase tracking-wider">Active Campaigns</div>
                    <div class="mt-2 text-3xl font-semibold text-gray-900 dark:text-gray-100">
                        {{ $activeCampaignCount }}
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-sm text-gray-500 dark:text-gray-400 uppercase tracking-wider">Active Budget</div>
                    <div class="mt-2 text-3xl font-semibold text-gray-900 dark:text-gray-100">
                        {{ number_format((float) $activeBudget, 2) }}
                    </div>
                </div>
            </div>

            {{-- Tenant info card --}}
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <p>Tenant: <strong>{{ $tenant->name }}</strong></p>
                    <p>Slug: <code>{{ $tenant->slug }}</code></p>
                    <p>Role: {{ auth()->user()->role->label() }}</p>
                    <p class="mt-4 space-x-4">
                        <a href="{{ route('tenant.clients.index', ['tenant' => $tenant->slug]) }}"
                           class="text-blue-600 dark:text-blue-400 hover:underline">
                            Manage Clients →
                        </a>
                        <a href="{{ route('tenant.campaigns.index', ['tenant' => $tenant->slug]) }}"
                           class="text-blue-600 dark:text-blue-400 hover:underline">
                            Manage Campaigns →
                        </a>
                    </p>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>