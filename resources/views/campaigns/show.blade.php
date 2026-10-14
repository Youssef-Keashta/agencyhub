<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ $campaign->name }}
            </h2>
            <div class="space-x-2">
                <a href="{{ route('tenant.campaigns.edit', ['tenant' => auth()->user()->tenant->slug, 'campaign' => $campaign]) }}"
                   class="inline-flex items-center px-4 py-2 bg-gray-800 dark:bg-gray-200 rounded-md font-semibold text-xs text-white dark:text-gray-800 uppercase tracking-widest hover:bg-gray-700 dark:hover:bg-white">
                    {{ __('Edit') }}
                </a>
                <a href="{{ route('tenant.campaigns.index', ['tenant' => auth()->user()->tenant->slug]) }}"
                   class="inline-flex items-center px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-md font-semibold text-xs uppercase tracking-widest text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700">
                    {{ __('Back to List') }}
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100 space-y-4">
                    <div>
                        <span class="text-sm text-gray-500 dark:text-gray-400">Client</span>
                        <p class="text-lg">
                            <a href="{{ route('tenant.clients.show', ['tenant' => auth()->user()->tenant->slug, 'client' => $campaign->client]) }}"
                               class="text-blue-600 dark:text-blue-400 hover:underline">
                                {{ $campaign->client->name }}
                            </a>
                        </p>
                    </div>
                    <div>
                        <span class="text-sm text-gray-500 dark:text-gray-400">Channel</span>
                        <p class="text-lg">{{ $campaign->channel->label() }}</p>
                    </div>
                    <div>
                        <span class="text-sm text-gray-500 dark:text-gray-400">Budget</span>
                        <p class="text-lg">{{ $campaign->budget }}</p>
                    </div>
                    <div>
                        <span class="text-sm text-gray-500 dark:text-gray-400">Dates</span>
                        <p class="text-lg">
                            {{ $campaign->start_date->format('M j, Y') }} —
                            {{ $campaign->end_date->format('M j, Y') }}
                        </p>
                    </div>
                    <div>
                        <span class="text-sm text-gray-500 dark:text-gray-400">Status</span>
                        <p class="text-lg">{{ $campaign->status->label() }}</p>
                    </div>
                    @if ($campaign->notes)
                        <div>
                            <span class="text-sm text-gray-500 dark:text-gray-400">Notes</span>
                            <p class="text-lg whitespace-pre-line">{{ $campaign->notes }}</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>