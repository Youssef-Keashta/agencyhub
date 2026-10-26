@extends('layouts.admin')

@section('header')
    <div class="flex justify-between items-center">
        <div>
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ $tenant->name }}
            </h2>
            <p class="mt-1 font-mono text-sm text-gray-500 dark:text-gray-400">{{ $tenant->slug }}</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('admin.tenants.index') }}"
               class="inline-flex items-center px-4 py-2 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 rounded-md font-semibold text-xs text-gray-700 dark:text-gray-200 uppercase tracking-widest hover:bg-gray-50 dark:hover:bg-gray-700">
                {{ __('Back') }}
            </a>
            <a href="{{ route('admin.tenants.edit', $tenant) }}"
               class="inline-flex items-center px-4 py-2 bg-gray-800 dark:bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-white dark:text-gray-800 uppercase tracking-widest hover:bg-gray-700 dark:hover:bg-white">
                {{ __('Edit') }}
            </a>
        </div>
    </div>
@endsection

@section('content')
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- ========== Overview tiles ========== --}}
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <dl class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-6">
                        <div>
                            <dt class="text-xs uppercase tracking-wide text-gray-500 dark:text-gray-400">Created</dt>
                            <dd class="mt-1 text-sm text-gray-900 dark:text-gray-100">
                                {{ $tenant->created_at->format('M j, Y') }}
                            </dd>
                        </div>
                        <div>
                            <dt class="text-xs uppercase tracking-wide text-gray-500 dark:text-gray-400">Updated</dt>
                            <dd class="mt-1 text-sm text-gray-900 dark:text-gray-100">
                                {{ $tenant->updated_at->format('M j, Y') }}
                            </dd>
                        </div>
                        <div>
                            <dt class="text-xs uppercase tracking-wide text-gray-500 dark:text-gray-400">Users</dt>
                            <dd class="mt-1 text-sm font-semibold text-gray-900 dark:text-gray-100">
                                {{ $users->count() }}
                            </dd>
                        </div>
                        <div>
                            <dt class="text-xs uppercase tracking-wide text-gray-500 dark:text-gray-400">Clients</dt>
                            <dd class="mt-1 text-sm font-semibold text-gray-900 dark:text-gray-100">
                                {{ $clientTotal }}
                            </dd>
                        </div>
                        <div>
                            <dt class="text-xs uppercase tracking-wide text-gray-500 dark:text-gray-400">Campaigns</dt>
                            <dd class="mt-1 text-sm font-semibold text-gray-900 dark:text-gray-100">
                                {{ $campaignTotal }}
                            </dd>
                        </div>
                    </dl>
                </div>
            </div>

            {{-- ========== Owner ========== --}}
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h3 class="font-semibold text-base text-gray-800 dark:text-gray-200 mb-4">
                        {{ __('Owner') }}
                    </h3>

                    @if ($owner)
                        <dl class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                            <div>
                                <dt class="text-xs uppercase tracking-wide text-gray-500 dark:text-gray-400">Name</dt>
                                <dd class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ $owner->name }}</dd>
                            </div>
                            <div>
                                <dt class="text-xs uppercase tracking-wide text-gray-500 dark:text-gray-400">Email</dt>
                                <dd class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ $owner->email }}</dd>
                            </div>
                            <div>
                                <dt class="text-xs uppercase tracking-wide text-gray-500 dark:text-gray-400">Verified</dt>
                                <dd class="mt-1">
                                    @if ($owner->email_verified_at)
                                        <span class="inline-flex rounded px-2 py-0.5 text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-100">
                                            {{ __('Yes') }}
                                        </span>
                                    @else
                                        <span class="inline-flex rounded px-2 py-0.5 text-xs font-medium bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-300">
                                            {{ __('No') }}
                                        </span>
                                    @endif
                                </dd>
                            </div>
                        </dl>
                    @else
                        <p class="text-sm text-gray-500 dark:text-gray-400">
                            {{ __('No owner user found for this tenant.') }}
                        </p>
                    @endif
                </div>
            </div>

            {{-- ========== Users ========== --}}
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="font-semibold text-base text-gray-800 dark:text-gray-200">
                            {{ __('Users') }}
                        </h3>
                        <span class="text-sm text-gray-500 dark:text-gray-400">
                            {{ $users->count() }} {{ __('total') }}
                        </span>
                    </div>

                    @if ($users->isNotEmpty())
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                            <thead>
                                <tr>
                                    <th class="px-4 py-2 text-left text-xs font-medium uppercase">Name</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium uppercase">Email</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium uppercase">Role</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium uppercase">Created</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                @foreach ($users as $user)
                                    @php
                                        $roleColor = match ($user->role) {
                                            \App\Enums\Role::Owner  => 'bg-purple-100 text-purple-800 dark:bg-purple-900 dark:text-purple-100',
                                            \App\Enums\Role::Member => 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-200',
                                        };
                                    @endphp
                                    <tr>
                                        <td class="px-4 py-3">{{ $user->name }}</td>
                                        <td class="px-4 py-3 text-gray-600 dark:text-gray-300">{{ $user->email }}</td>
                                        <td class="px-4 py-3">
                                            <span class="inline-flex rounded px-2 py-0.5 text-xs font-medium {{ $roleColor }}">
                                                {{ $user->role->label() }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3 text-sm text-gray-500 dark:text-gray-400">
                                            {{ $user->created_at->format('M j, Y') }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <p class="text-gray-500 dark:text-gray-400">{{ __('No users yet.') }}</p>
                    @endif
                </div>
            </div>

            {{-- ========== Clients preview ========== --}}
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="font-semibold text-base text-gray-800 dark:text-gray-200">
                            {{ __('Clients') }}
                        </h3>
                        <span class="text-sm text-gray-500 dark:text-gray-400">
                            {{ __('Showing') }} {{ $clients->count() }} {{ __('of') }} {{ $clientTotal }}
                        </span>
                    </div>

                    @if ($clients->isNotEmpty())
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                            <thead>
                                <tr>
                                    <th class="px-4 py-2 text-left text-xs font-medium uppercase">Name</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium uppercase">Contact email</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium uppercase">Industry</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                @foreach ($clients as $client)
                                    <tr>
                                        <td class="px-4 py-3">{{ $client->name }}</td>
                                        <td class="px-4 py-3 text-gray-600 dark:text-gray-300">
                                            {{ $client->contact_email ?? '—' }}
                                        </td>
                                        <td class="px-4 py-3 text-gray-600 dark:text-gray-300">
                                            {{ $client->industry ?? '—' }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                        @if ($clientTotal > $clients->count())
                            <p class="mt-3 text-xs text-gray-500 dark:text-gray-400">
                                {{ $clientTotal - $clients->count() }} {{ __('more not shown.') }}
                            </p>
                        @endif
                    @else
                        <p class="text-gray-500 dark:text-gray-400">{{ __('No clients yet.') }}</p>
                    @endif
                </div>
            </div>

            {{-- ========== Campaigns by status ========== --}}
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="font-semibold text-base text-gray-800 dark:text-gray-200">
                            {{ __('Campaigns by status') }}
                        </h3>
                        <span class="text-sm text-gray-500 dark:text-gray-400">
                            {{ $campaignTotal }} {{ __('total') }}
                        </span>
                    </div>

                    @if (! empty($campaignBreakdown))
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                            <thead>
                                <tr>
                                    <th class="px-4 py-2 text-left text-xs font-medium uppercase">Status</th>
                                    <th class="px-4 py-2 text-right text-xs font-medium uppercase">Count</th>
                                    <th class="px-4 py-2 text-right text-xs font-medium uppercase">Total budget</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                @foreach ($campaignBreakdown as $row)
                                    @php
                                        $statusValue = is_object($row['status']) ? $row['status']->value : $row['status'];
                                        $statusLabel = is_object($row['status']) ? $row['status']->name : $row['status'];
                                        $statusColor = match ($statusValue) {
                                            'active'    => 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-100',
                                            'draft'     => 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-200',
                                            'paused'    => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-100',
                                            'completed' => 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-100',
                                            default     => 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-200',
                                        };
                                    @endphp
                                    <tr>
                                        <td class="px-4 py-3">
                                            <span class="inline-flex rounded px-2 py-0.5 text-xs font-medium {{ $statusColor }}">
                                                {{ $statusLabel }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3 text-right">{{ $row['count'] }}</td>
                                        <td class="px-4 py-3 text-right">
                                            ${{ number_format($row['budget'], 2) }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <p class="text-gray-500 dark:text-gray-400">{{ __('No campaigns yet.') }}</p>
                    @endif
                </div>
            </div>

        </div>
    </div>
@endsection