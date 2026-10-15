<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Clients') }}
            </h2>
            <a href="{{ route('tenant.clients.create', ['tenant' => auth()->user()->tenant->slug]) }}"
               class="inline-flex items-center px-4 py-2 bg-gray-800 dark:bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-white dark:text-gray-800 uppercase tracking-widest hover:bg-gray-700 dark:hover:bg-white">
                {{ __('New Client') }}
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if (session('status'))
                <div class="mb-4 p-4 bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-100 rounded">
                    {{ session('status') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-4 p-4 bg-red-100 dark:bg-red-900 text-red-800 dark:text-red-100 rounded">
                    {{ session('error') }}
                </div>
            @endif

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">

                    {{-- Search --}}
                    <form method="GET"
                          action="{{ route('tenant.clients.index', ['tenant' => auth()->user()->tenant->slug]) }}"
                          class="mb-4 flex items-center gap-2">
                        <x-text-input name="search" type="text" class="block w-72"
                                      :value="$search" placeholder="Search by client name…" />
                        <x-primary-button>{{ __('Search') }}</x-primary-button>
                        @if ($search !== '')
                            <a href="{{ route('tenant.clients.index', ['tenant' => auth()->user()->tenant->slug]) }}"
                               class="text-sm text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-200">
                                {{ __('Clear') }}
                            </a>
                        @endif
                    </form>

                    @if ($clients->isNotEmpty())
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                            <thead>
                                <tr>
                                    <th class="px-4 py-2 text-left text-xs font-medium uppercase">Name</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium uppercase">Email</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium uppercase">Phone</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium uppercase">Industry</th>
                                    <th class="px-4 py-2 text-right text-xs font-medium uppercase">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                @foreach ($clients as $client)
                                    <tr>
                                        <td class="px-4 py-3">{{ $client->name }}</td>
                                        <td class="px-4 py-3">{{ $client->contact_email }}</td>
                                        <td class="px-4 py-3">{{ $client->phone ?? '—' }}</td>
                                        <td class="px-4 py-3">{{ $client->industry ?? '—' }}</td>
                                        <td class="px-4 py-3 text-right space-x-2">
                                            <a href="{{ route('tenant.clients.show', ['tenant' => auth()->user()->tenant->slug, 'client' => $client]) }}"
                                               class="text-blue-600 dark:text-blue-400 hover:underline">View</a>
                                            <a href="{{ route('tenant.clients.edit', ['tenant' => auth()->user()->tenant->slug, 'client' => $client]) }}"
                                               class="text-yellow-600 dark:text-yellow-400 hover:underline">Edit</a>
                                            @if (auth()->user()->isOwner())
                                                <form method="POST"
                                                      action="{{ route('tenant.clients.destroy', ['tenant' => auth()->user()->tenant->slug, 'client' => $client]) }}"
                                                      class="inline"
                                                      onsubmit="return confirm('Delete this client?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-red-600 dark:text-red-400 hover:underline">Delete</button>
                                                </form>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        @if ($search !== '')
                            <p class="text-gray-500 dark:text-gray-400">No clients match "{{ $search }}".</p>
                        @else
                            <p class="text-gray-500 dark:text-gray-400">
                                No clients yet.
                                <a href="{{ route('tenant.clients.create', ['tenant' => auth()->user()->tenant->slug]) }}"
                                   class="text-blue-600 dark:text-blue-400 hover:underline">Create your first client</a>.
                            </p>
                        @endif
                    @endif

                    @if ($clients->hasPages())
                        <div class="mt-4">
                            {{ $clients->links() }}
                        </div>
                    @endif

                </div>
            </div>
        </div>
    </div>
</x-app-layout>