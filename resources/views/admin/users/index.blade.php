@extends('layouts.admin.app')

@section('title', 'Admin Users — Waba Admin')
@section('page-heading', 'Admin Users')
@section('page-subheading', 'Manage who can access the admin panel')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    @if ($errors->has('admin'))
        <div class="rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">
            {{ $errors->first('admin') }}
        </div>
    @endif

    {{-- Add admin form --}}
    <div class="bg-white rounded-2xl shadow-sm p-6 sm:p-8">
        <h2 class="font-heading font-bold text-lg text-waba-teal mb-1">Add new admin</h2>
        <p class="text-sm text-gray-500 mb-6">Create an account with full access to registrations and settings.</p>

        <form action="{{ route('admin.users.store') }}" method="POST" class="space-y-4">
            @csrf

            <div class="grid sm:grid-cols-2 gap-4">
                <div class="sm:col-span-2">
                    <label class="block text-sm font-medium text-gray-800 mb-1.5">Full name</label>
                    <input type="text" name="name" value="{{ old('name') }}" required
                           class="waba-input" placeholder="e.g. Asha Juma">
                    @error('name')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-sm font-medium text-gray-800 mb-1.5">Email address</label>
                    <input type="email" name="email" value="{{ old('email') }}" required
                           class="waba-input" placeholder="admin@wabagroup.co.tz">
                    @error('email')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-800 mb-1.5">Password</label>
                    <input type="password" name="password" required minlength="8"
                           class="waba-input" placeholder="Min. 8 characters">
                    @error('password')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-800 mb-1.5">Confirm password</label>
                    <input type="password" name="password_confirmation" required
                           class="waba-input" placeholder="Repeat password">
                </div>
            </div>

            <button type="submit"
                    class="inline-flex items-center gap-2 px-6 py-2.5 rounded-full text-white text-sm font-semibold shadow-md hover:-translate-y-0.5 transition"
                    style="background: linear-gradient(90deg, #F5A04C, #F2B544);">
                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M8 4v8M4 8h8" stroke-linecap="round"/></svg>
                Add admin
            </button>
        </form>
    </div>

    {{-- Admin list --}}
    <div class="bg-white rounded-2xl shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-100">
            <h2 class="font-heading font-bold text-waba-teal">Current admins</h2>
            <p class="text-xs text-gray-500 mt-0.5">{{ $admins->count() }} admin {{ $admins->count() === 1 ? 'account' : 'accounts' }}</p>
        </div>

        <div class="divide-y divide-gray-100">
            @foreach ($admins as $admin)
                <div class="flex items-center gap-4 px-5 py-4">
                    <div class="w-10 h-10 rounded-full bg-waba-mint/60 flex items-center justify-center font-heading font-bold text-sm text-waba-teal shrink-0">
                        {{ $admin->initials() }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="font-semibold text-gray-800 truncate">
                            {{ $admin->name }}
                            @if ($admin->id === auth()->id())
                                <span class="ml-1.5 text-xs font-medium text-waba-orange">(you)</span>
                            @endif
                        </p>
                        <p class="text-sm text-gray-500 truncate">{{ $admin->email }}</p>
                    </div>
                    <div class="text-right shrink-0 hidden sm:block">
                        <p class="text-xs text-gray-400">Added {{ $admin->created_at->format('d M Y') }}</p>
                    </div>
                    @if ($admin->id !== auth()->id())
                        <form action="{{ route('admin.users.destroy', $admin) }}" method="POST"
                              onsubmit="return confirm('Remove {{ $admin->name }} as admin?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="p-2 rounded-lg text-gray-400 hover:text-red-600 hover:bg-red-50 transition"
                                    title="Remove admin">
                                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 4h12M5 4V2.5a1 1 0 011-1h4a1 1 0 011 1V4M6 7v5M10 7v5M3 4l1 9a1 1 0 001 1h6a1 1 0 001-1l1-9" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </button>
                        </form>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
