<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('New Campaign') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    @if ($clients->isEmpty())
                        <div class="p-4 bg-yellow-100 dark:bg-yellow-900 text-yellow-800 dark:text-yellow-100 rounded mb-4">
                            You need to
                            <a href="{{ route('tenant.clients.create', ['tenant' => auth()->user()->tenant->slug]) }}" class="underline">create a client</a>
                            before you can create a campaign.
                        </div>
                    @endif

                    <form method="POST"
                          action="{{ route('tenant.campaigns.store', ['tenant' => auth()->user()->tenant->slug]) }}">
                        @csrf

                        @include('campaigns._form', ['campaign' => null])

                        <div class="flex items-center justify-end mt-6 gap-4">
                            <a href="{{ route('tenant.campaigns.index', ['tenant' => auth()->user()->tenant->slug]) }}"
                               class="text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-200">
                                {{ __('Cancel') }}
                            </a>
                            <x-primary-button>{{ __('Create Campaign') }}</x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>