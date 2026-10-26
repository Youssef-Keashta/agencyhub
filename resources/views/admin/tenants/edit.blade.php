@extends('layouts.admin')

@section('header')
    <div class="flex justify-between items-center">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Edit Tenant') }}
        </h2>
        <a href="{{ route('admin.tenants.index') }}"
           class="text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100">
            ← {{ __('Back to tenants') }}
        </a>
    </div>
@endsection

@section('content')
    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if ($errors->any())
                <div class="mb-4 p-4 bg-red-100 dark:bg-red-900 text-red-800 dark:text-red-100 rounded">
                    {{ __('Please fix the errors below and try again.') }}
                </div>
            @endif

            {{-- Editable form --}}
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <form method="POST" action="{{ route('admin.tenants.update', $tenant) }}" class="p-6 space-y-6">
                    @csrf
                    @method('PUT')

                    {{-- Agency --}}
                    <div>
                        <x-input-label for="agency_name" :value="__('Agency Name')" />
                        <x-text-input id="agency_name" name="agency_name" type="text"
                                      class="block mt-1 w-full"
                                      :value="old('agency_name', $tenant->name)"
                                      required autofocus
                                      maxlength="120" />
                        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                            {{ __('The display name of the tenant organisation.') }}
                        </p>
                        <x-input-error :messages="$errors->get('agency_name')" class="mt-2" />
                    </div>

                    {{-- Slug --}}
                    <div>
                        <x-input-label for="slug" :value="__('Slug')" />
                        <x-text-input id="slug" name="slug" type="text"
                                      class="block mt-1 w-full font-mono"
                                      :value="old('slug', $tenant->slug)"
                                      required
                                      maxlength="60"
                                      pattern="[a-z0-9]+(?:-[a-z0-9]+)*" />
                        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                            {{ __('Used in the tenant URL, e.g. :url', ['url' => url('/') . '/your-slug/dashboard']) }}.
                            {{ __('Lowercase letters, numbers, and single hyphens only. Changing this breaks existing links to the tenant.') }}
                        </p>
                        <x-input-error :messages="$errors->get('slug')" class="mt-2" />
                    </div>

                    {{-- Actions --}}
                    <div class="flex items-center justify-end gap-3 pt-2">
                        <a href="{{ route('admin.tenants.index') }}"
                           class="text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100">
                            {{ __('Cancel') }}
                        </a>
                        <x-primary-button>
                            {{ __('Save Changes') }}
                        </x-primary-button>
                    </div>
                </form>
            </div>

            {{-- Read-only owner info (not submitted) --}}
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                        {{ __('Owner') }}
                    </h3>

                    @if ($tenant->owner)
                        <dl class="mt-3 grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                            <div>
                                <dt class="text-gray-500 dark:text-gray-400">{{ __('Name') }}</dt>
                                <dd class="mt-1 text-gray-900 dark:text-gray-100">{{ $tenant->owner->name }}</dd>
                            </div>
                            <div>
                                <dt class="text-gray-500 dark:text-gray-400">{{ __('Email') }}</dt>
                                <dd class="mt-1 text-gray-900 dark:text-gray-100">{{ $tenant->owner->email }}</dd>
                            </div>
                        </dl>
                        <p class="mt-4 text-xs text-gray-500 dark:text-gray-400">
                            {{ __('Owner credentials cannot be changed from this screen.') }}
                        </p>
                    @else
                        <p class="mt-3 text-sm text-gray-400">{{ __('No owner assigned.') }}</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection