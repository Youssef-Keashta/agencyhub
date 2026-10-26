@extends('layouts.admin')

@section('header')
    <div class="flex justify-between items-center">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('New Tenant') }}
        </h2>
        <a href="{{ route('admin.tenants.index') }}"
           class="text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100">
            ← {{ __('Back to tenants') }}
        </a>
    </div>
@endsection

@section('content')
    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            @if ($errors->any())
                <div class="mb-4 p-4 bg-red-100 dark:bg-red-900 text-red-800 dark:text-red-100 rounded">
                    {{ __('Please fix the errors below and try again.') }}
                </div>
            @endif

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <form method="POST" action="{{ route('admin.tenants.store') }}" class="p-6 space-y-6">
                    @csrf

                    {{-- Agency --}}
                    <div>
                        <x-input-label for="agency_name" :value="__('Agency Name')" />
                        <x-text-input id="agency_name" name="agency_name" type="text"
                                      class="block mt-1 w-full"
                                      :value="old('agency_name')"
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
                        <div class="mt-1 flex items-center gap-2">
                            <x-text-input id="slug" name="slug" type="text"
                                          class="block w-full font-mono"
                                          :value="old('slug')"
                                          required
                                          maxlength="60"
                                          pattern="[a-z0-9]+(?:-[a-z0-9]+)*" />
                        </div>
                        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                            {{ __('Used in the tenant URL, e.g. :url', ['url' => url('/') . '/your-slug/dashboard']) }}.
                            {{ __('Lowercase letters, numbers, and single hyphens only.') }}
                        </p>
                        <x-input-error :messages="$errors->get('slug')" class="mt-2" />
                    </div>

                    {{-- Owner name --}}
                    <div>
                        <x-input-label for="name" :value="__('Owner Name')" />
                        <x-text-input id="name" name="name" type="text"
                                      class="block mt-1 w-full"
                                      :value="old('name')"
                                      required
                                      maxlength="255" />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    {{-- Owner email --}}
                    <div>
                        <x-input-label for="email" :value="__('Owner Email')" />
                        <x-text-input id="email" name="email" type="email"
                                      class="block mt-1 w-full"
                                      :value="old('email')"
                                      required
                                      autocomplete="username" />
                        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                            {{ __('The owner will use this address to log in.') }}
                        </p>
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    {{-- Password --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div>
                            <x-input-label for="password" :value="__('Password')" />
                            <x-text-input id="password" name="password" type="password"
                                          class="block mt-1 w-full"
                                          required
                                          autocomplete="new-password" />
                            <x-input-error :messages="$errors->get('password')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
                            <x-text-input id="password_confirmation" name="password_confirmation" type="password"
                                          class="block mt-1 w-full"
                                          required
                                          autocomplete="new-password" />
                            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                        </div>
                    </div>

                    {{-- Actions --}}
                    <div class="flex items-center justify-end gap-3 pt-2">
                        <a href="{{ route('admin.tenants.index') }}"
                           class="text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100">
                            {{ __('Cancel') }}
                        </a>
                        <x-primary-button>
                            {{ __('Create Tenant') }}
                        </x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection