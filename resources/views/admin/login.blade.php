@extends('layouts.admin')

@section('title', 'Admin Login — Waba')

@section('content')
<div class="relative min-h-screen flex items-center justify-center px-4 overflow-hidden">

    {{-- Seashore background --}}
    <div class="absolute inset-0 -z-20 bg-cover bg-center"
         style="background-image: url('{{ asset('images/zanzbarImage.jpeg') }}');">
    </div>

    {{-- Top gradient — logo / header area --}}
    <div class="absolute inset-x-0 top-0 h-52 sm:h-64 -z-10 pointer-events-none"
         style="background: linear-gradient(to bottom, rgba(47,82,73,.92) 0%, rgba(47,82,73,.55) 45%, transparent 100%);">
    </div>

    {{-- Bottom gradient — fades out where the form ends --}}
    <div class="absolute inset-x-0 bottom-0 h-52 sm:h-64 -z-10 pointer-events-none"
         style="background: linear-gradient(to top, #F8F9F8 0%, rgba(248,249,248,.85) 40%, transparent 100%);">
    </div>

    {{-- Light centre tint so the card pops --}}
    <div class="absolute inset-0 -z-10 bg-black/10 pointer-events-none"></div>

    {{-- Faint wave motif --}}
    <svg class="absolute inset-0 w-full h-full -z-10 opacity-[0.06] pointer-events-none"
         viewBox="0 0 1200 800" fill="none" preserveAspectRatio="xMidYMid slice">
        <g stroke="#FFFFFF" stroke-width="2" fill="none">
            @for ($i = 0; $i < 10; $i++)
                <path d="M-100 {{ 80 + $i*70 }} C 200 {{ 20 + $i*70 }}, 450 {{ 200 + $i*70 }}, 700 {{ 100 + $i*70 }} S 1200 {{ 20 + $i*70 }}, 1400 {{ 130 + $i*70 }}"/>
            @endfor
        </g>
    </svg>

    <div class="w-full max-w-md">
        {{-- Logo above card --}}
        <div class="text-center mb-6">
            <img src="{{ asset('logo/faviiconAndHeaderLogo.png') }}"
                 alt="Waba"
                 class="h-14 w-auto mx-auto object-contain brightness-0 invert">
            <p class="mt-3 text-sm text-white/70">Exhibition Admin Portal</p>
        </div>

        {{-- Card --}}
        <div class="bg-white rounded-2xl shadow-2xl p-8">
            <h1 class="font-heading font-extrabold text-2xl text-waba-teal text-center">Welcome back</h1>
            <p class="text-center text-sm text-gray-500 mt-1">Sign in to manage registrations</p>

            @if ($errors->any())
                <div class="mt-5 rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('admin.login.store') }}" method="POST" class="mt-6 space-y-4">
                @csrf

                <div>
                    <label class="block text-sm font-medium text-gray-800 mb-1.5">Email Address</label>
                    <input type="email" name="email" required autofocus
                           value="{{ old('email') }}"
                           class="waba-input" placeholder="admin@wabagroup.co.tz">
                </div>

                <div x-data="{ show: false }">
                    <label class="block text-sm font-medium text-gray-800 mb-1.5">Password</label>
                    <div class="relative">
                        <input :type="show ? 'text' : 'password'" name="password" required
                               class="waba-input pr-11" placeholder="••••••••">
                        <button type="button" @click="show = !show"
                                class="absolute inset-y-0 right-0 px-3 flex items-center text-gray-400 hover:text-waba-teal transition">
                            <svg x-show="!show" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 9s3-6 8-6 8 6 8 6-3 6-8 6-8-6-8-6z"/><circle cx="9" cy="9" r="2.5"/></svg>
                            <svg x-show="show" x-cloak width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 9s3-6 8-6 8 6 8 6-3 6-8 6-8-6-8-6z" opacity=".4"/><path d="M2 2l14 14" stroke-linecap="round"/></svg>
                        </button>
                    </div>
                </div>

                <div class="flex items-center justify-between">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="remember"
                               class="w-4 h-4 rounded border-gray-300 text-waba-orange focus:ring-waba-orange">
                        <span class="text-sm text-gray-600">Remember me</span>
                    </label>
                </div>

                <button type="submit"
                        class="w-full inline-flex items-center justify-center gap-2 px-6 py-3 rounded-full text-white font-semibold shadow-lg hover:-translate-y-0.5 hover:shadow-xl transition"
                        style="background: linear-gradient(90deg, #F5A04C, #F2B544);">
                    Sign In
                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M4 9h10M9 4l5 5-5 5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </button>
            </form>
        </div>

        <p class="text-center mt-6">
            <a href="{{ url('/') }}" class="text-sm text-white/70 hover:text-white transition">← Back to site</a>
        </p>
    </div>
</div>
@endsection
