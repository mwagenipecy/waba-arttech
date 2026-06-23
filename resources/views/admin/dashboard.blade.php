@extends('layouts.admin.app')

@section('title', 'Dashboard — Waba Admin')
@section('page-heading', 'Dashboard')
@section('page-subheading', 'Exhibition overview')

@section('content')
<div class="max-w-6xl mx-auto space-y-8">

    {{-- Welcome --}}
    <div class="bg-gradient-to-r from-waba-teal to-waba-teal-2 rounded-2xl p-6 sm:p-8 text-white">
        <p class="text-sm text-white/70">Welcome back</p>
        <h2 class="font-heading font-extrabold text-2xl sm:text-3xl mt-1">{{ auth()->user()->name }}</h2>
        <p class="mt-2 text-sm text-white/80 max-w-xl">
            Manage photographer registrations for the WABA Photography Art Exhibition.
            Registration closes <strong class="text-waba-gold">12 July 2026</strong>.
        </p>
    </div>

    {{-- Stat cards --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        @foreach ([
            ['label' => 'Total Registrations', 'value' => $stats['total'], 'sub' => 'All applicants', 'accent' => 'bg-waba-teal'],
            ['label' => 'New This Week', 'value' => $stats['this_week'], 'sub' => 'Last 7 days', 'accent' => 'bg-waba-orange'],
            ['label' => 'Top Specialty', 'value' => $stats['top_spec'], 'sub' => 'Most selected', 'accent' => 'bg-waba-gold'],
            ['label' => 'Days to Deadline', 'value' => $stats['days_left'], 'sub' => 'Closes 12 Jul 2026', 'accent' => 'bg-waba-teal-2'],
        ] as $c)
            <div class="relative bg-white rounded-2xl shadow-sm p-5 overflow-hidden">
                <span class="absolute top-0 left-0 w-1.5 h-full {{ $c['accent'] }}"></span>
                <p class="text-xs font-medium text-gray-500 uppercase tracking-wide">{{ $c['label'] }}</p>
                <p class="font-heading font-extrabold text-3xl text-waba-teal mt-2 leading-none">{{ $c['value'] }}</p>
                <p class="text-xs text-gray-400 mt-1.5">{{ $c['sub'] }}</p>
            </div>
        @endforeach
    </div>

    <div class="grid sm:grid-cols-2 gap-4">
        <div class="bg-white rounded-2xl shadow-sm p-5 flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-waba-teal/10 flex items-center justify-center text-waba-teal font-heading font-bold text-lg">
                {{ $stats['professional'] }}
            </div>
            <div>
                <p class="font-semibold text-gray-800">Professional</p>
                <p class="text-xs text-gray-500">Registered photographers</p>
            </div>
        </div>
        <div class="bg-white rounded-2xl shadow-sm p-5 flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-gray-100 flex items-center justify-center text-gray-600 font-heading font-bold text-lg">
                {{ $stats['amateur'] }}
            </div>
            <div>
                <p class="font-semibold text-gray-800">Amateur</p>
                <p class="text-xs text-gray-500">Registered photographers</p>
            </div>
        </div>
    </div>

    {{-- Recent registrations --}}
    <div class="bg-white rounded-2xl shadow-sm overflow-hidden">
        <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100">
            <div>
                <h3 class="font-heading font-bold text-waba-teal">Recent Registrations</h3>
                <p class="text-xs text-gray-500 mt-0.5">Latest submissions</p>
            </div>
            <a href="{{ route('admin.registrations.index') }}"
               class="text-sm font-semibold text-waba-orange hover:text-waba-teal transition">
                View all →
            </a>
        </div>

        @if ($recent->isEmpty())
            <div class="px-5 py-12 text-center text-gray-400 text-sm">No registrations yet.</div>
        @else
            <div class="divide-y divide-gray-100">
                @foreach ($recent as $registration)
                    <a href="{{ route('admin.photographer.show', $registration) }}"
                       class="flex items-center gap-4 px-5 py-4 hover:bg-waba-mint/10 transition">
                        <div class="w-10 h-10 rounded-full bg-waba-mint/50 flex items-center justify-center font-heading font-bold text-sm text-waba-teal shrink-0">
                            {{ strtoupper(substr($registration->name, 0, 1)) }}
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="font-semibold text-gray-800 truncate">{{ $registration->name }}</p>
                            <p class="text-xs text-gray-500 truncate">{{ $registration->email }}</p>
                        </div>
                        <div class="text-right shrink-0">
                            <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium bg-waba-teal/10 text-waba-teal">
                                {{ $registration->status_label }}
                            </span>
                            <p class="text-xs text-gray-400 mt-1">{{ $registration->created_at->diffForHumans() }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
