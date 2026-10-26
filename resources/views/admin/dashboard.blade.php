@extends('layouts.admin')

@section('header')
    <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
        Admin Dashboard
    </h2>
@endsection

@section('content')
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Stat cards --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-sm text-gray-500 dark:text-gray-400 uppercase tracking-wider">Tenants</div>
                    <div class="mt-2 text-3xl font-semibold text-gray-900 dark:text-gray-100">
                        {{ $tenantCount }}
                    </div>
                </div>
            </div>

            {{-- Admin info card --}}
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <p>Admin: <strong>{{ $admin->name }}</strong></p>
                    <p class="mt-4 space-x-4">
                        <a href="{{ route('admin.tenants.index') }}"
                           class="text-blue-600 dark:text-blue-400 hover:underline">
                            Manage Tenants →
                        </a>
                    </p>
                </div>
            </div>
        </div>
    </div>
@endsection