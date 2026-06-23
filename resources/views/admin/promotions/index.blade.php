@extends('layouts.admin.app')

@section('title', 'Promotions — Waba Admin')
@section('page-heading', 'Promotions')
@section('page-subheading', 'Send email and SMS updates to registered photographers')

@section('content')
<div class="max-w-6xl mx-auto space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <p class="text-sm text-gray-500">
            Compose announcements and deliver them to selected applicants by email or phone.
        </p>
        <a href="{{ route('admin.promotions.create') }}"
           class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-waba-orange text-white text-sm font-semibold hover:bg-waba-orange/90 transition shadow-sm">
            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 5v14M5 12h14" stroke-linecap="round"/></svg>
            New promotion
        </a>
    </div>

    @if ($promotions->isEmpty())
        <div class="bg-white rounded-2xl shadow-sm p-10 text-center">
            <div class="w-14 h-14 mx-auto mb-4 rounded-2xl bg-waba-mint/50 flex items-center justify-center text-waba-teal">
                <svg width="28" height="28" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M4 8l8 5 8-5M4 8v10h16V8M4 8l8-5 8 5" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </div>
            <h2 class="font-heading font-bold text-lg text-waba-teal mb-2">No promotions yet</h2>
            <p class="text-sm text-gray-500 mb-6 max-w-md mx-auto">
                Create your first campaign to notify photographers about deadlines, events, or exhibition updates.
            </p>
            <a href="{{ route('admin.promotions.create') }}"
               class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-waba-teal text-white text-sm font-semibold hover:bg-waba-teal-2 transition">
                Compose promotion
            </a>
        </div>
    @else
        <div class="grid gap-4">
            @foreach ($promotions as $promotion)
                <a href="{{ route('admin.promotions.show', $promotion) }}"
                   class="block bg-white rounded-2xl shadow-sm p-5 sm:p-6 hover:shadow-md hover:ring-1 hover:ring-waba-mint transition group">
                    <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-2 mb-2">
                                <h2 class="font-heading font-bold text-lg text-waba-teal group-hover:text-waba-orange transition truncate">
                                    {{ $promotion->title }}
                                </h2>
                                @php
                                    $statusClasses = match ($promotion->status) {
                                        'completed' => 'bg-green-100 text-green-700',
                                        'sending' => 'bg-amber-100 text-amber-700',
                                        'failed' => 'bg-red-100 text-red-700',
                                        default => 'bg-gray-100 text-gray-600',
                                    };
                                @endphp
                                <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $statusClasses }}">
                                    {{ ucfirst($promotion->status) }}
                                </span>
                            </div>
                            <p class="text-sm text-gray-600 line-clamp-2">{{ $promotion->message }}</p>
                            <div class="flex flex-wrap gap-x-4 gap-y-1 mt-3 text-xs text-gray-400">
                                <span>{{ $promotion->channelsLabel() }}</span>
                                <span>{{ $promotion->total_recipients }} recipient(s)</span>
                                <span>By {{ $promotion->creator->name }}</span>
                                <span>{{ $promotion->created_at->format('M j, Y g:i A') }}</span>
                            </div>
                        </div>
                        <div class="flex sm:flex-col gap-3 sm:text-right shrink-0">
                            <div>
                                <p class="text-xs text-gray-400 uppercase tracking-wide">Delivered</p>
                                <p class="text-lg font-bold text-waba-teal">{{ $promotion->emails_sent + $promotion->sms_sent }}</p>
                            </div>
                            @if ($promotion->emails_failed + $promotion->sms_failed > 0)
                                <div>
                                    <p class="text-xs text-gray-400 uppercase tracking-wide">Failed</p>
                                    <p class="text-lg font-bold text-red-600">{{ $promotion->emails_failed + $promotion->sms_failed }}</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </a>
            @endforeach
        </div>

        <div>{{ $promotions->links() }}</div>
    @endif
</div>
@endsection
