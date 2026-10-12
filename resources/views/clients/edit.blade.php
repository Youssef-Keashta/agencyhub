<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Edit Client') }}: {{ $client->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <form method="POST"
                          action="{{ route('tenant.clients.update', ['tenant' => auth()->user()->tenant->slug, 'client' => $client]) }}">
                        @csrf
                        @method('PUT')

                        @include('clients._form', ['client' => $client])

                        <div class="flex items-center justify-end mt-6 gap-4">
                            <a href="{{ route('tenant.clients.index', ['tenant' => auth()->user()->tenant->slug]) }}"
                               class="text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-200">
                                {{ __('Cancel') }}
                            </a>
                            <x-primary-button>{{ __('Update Client') }}</x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>