@extends('layouts.admin.app')

@section('title', $promotion->title.' — Promotions')
@section('page-heading', 'Promotion details')
@section('page-subheading', 'Delivery report for “'.$promotion->title.'”')

@section('content')
<div class="max-w-6xl mx-auto space-y-6">

    <div class="flex flex-wrap items-center gap-3">
        <a href="{{ route('admin.promotions.index') }}"
           class="inline-flex items-center gap-1.5 text-sm font-medium text-gray-500 hover:text-waba-teal transition">
            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 5l-7 7 7 7" stroke-linecap="round" stroke-linejoin="round"/></svg>
            Back to promotions
        </a>
        <a href="{{ route('admin.promotions.create') }}"
           class="inline-flex items-center gap-1.5 text-sm font-medium text-waba-orange hover:underline">
            Send another
        </a>
    </div>

    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
        @php
            $statusClasses = match ($promotion->status) {
                'completed' => 'bg-green-50 border-green-200 text-green-700',
                'sending' => 'bg-amber-50 border-amber-200 text-amber-700',
                'failed' => 'bg-red-50 border-red-200 text-red-700',
                default => 'bg-gray-50 border-gray-200 text-gray-600',
            };
        @endphp
        <div class="bg-white rounded-2xl shadow-sm p-5 border border-gray-100">
            <p class="text-xs uppercase tracking-wide text-gray-400 mb-1">Status</p>
            <p class="inline-flex px-2.5 py-1 rounded-full text-sm font-semibold {{ $statusClasses }}">{{ ucfirst($promotion->status) }}</p>
        </div>
        <div class="bg-white rounded-2xl shadow-sm p-5 border border-gray-100">
            <p class="text-xs uppercase tracking-wide text-gray-400 mb-1">Channels</p>
            <p class="font-semibold text-waba-teal">{{ $promotion->channelsLabel() }}</p>
        </div>
        <div class="bg-white rounded-2xl shadow-sm p-5 border border-gray-100">
            <p class="text-xs uppercase tracking-wide text-gray-400 mb-1">Delivered</p>
            <p class="text-2xl font-bold text-waba-teal">{{ $promotion->emails_sent + $promotion->sms_sent }}</p>
        </div>
        <div class="bg-white rounded-2xl shadow-sm p-5 border border-gray-100">
            <p class="text-xs uppercase tracking-wide text-gray-400 mb-1">Failed</p>
            <p class="text-2xl font-bold {{ $promotion->emails_failed + $promotion->sms_failed ? 'text-red-600' : 'text-gray-300' }}">
                {{ $promotion->emails_failed + $promotion->sms_failed }}
            </p>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm p-6">
        <h2 class="font-heading font-bold text-lg text-waba-teal mb-2">{{ $promotion->title }}</h2>
        <p class="text-sm text-gray-600 whitespace-pre-line">{{ $promotion->message }}</p>
        <div class="flex flex-wrap gap-4 mt-4 text-xs text-gray-400">
            <span>Sent by {{ $promotion->creator->name }}</span>
            <span>{{ $promotion->total_recipients }} recipient(s)</span>
            @if ($promotion->sent_at)
                <span>{{ $promotion->sent_at->format('M j, Y g:i A') }}</span>
            @endif
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-100">
            <h3 class="font-heading font-bold text-waba-teal">Delivery log</h3>
            <p class="text-xs text-gray-400 mt-0.5">Per-recipient status for email and SMS attempts</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-waba-teal/5 text-left text-xs uppercase tracking-wide text-waba-teal/70">
                        <th class="px-4 py-3 font-semibold">Recipient</th>
                        <th class="px-4 py-3 font-semibold">Channel</th>
                        <th class="px-4 py-3 font-semibold">Address</th>
                        <th class="px-4 py-3 font-semibold">Status</th>
                        <th class="px-4 py-3 font-semibold">Sent at</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($deliveries as $delivery)
                        <tr class="hover:bg-waba-mint/10">
                            <td class="px-4 py-3">
                                <div class="font-semibold text-gray-800">{{ $delivery->registration->name }}</div>
                            </td>
                            <td class="px-4 py-3">
                                <span class="inline-flex px-2 py-0.5 rounded-md text-xs font-medium
                                    {{ $delivery->channel === 'email' ? 'bg-blue-50 text-blue-700' : 'bg-green-50 text-green-700' }}">
                                    {{ strtoupper($delivery->channel) }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-gray-600">{{ $delivery->recipient }}</td>
                            <td class="px-4 py-3">
                                @php
                                    $deliveryStatus = match ($delivery->status) {
                                        'sent' => 'bg-green-100 text-green-700',
                                        'failed' => 'bg-red-100 text-red-700',
                                        default => 'bg-gray-100 text-gray-600',
                                    };
                                @endphp
                                <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium {{ $deliveryStatus }}">
                                    {{ ucfirst($delivery->status) }}
                                </span>
                                @if ($delivery->error_message)
                                    <p class="text-xs text-red-500 mt-1 max-w-xs">{{ $delivery->error_message }}</p>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-gray-500 text-xs">
                                {{ $delivery->sent_at?->format('M j, Y g:i A') ?? '—' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-10 text-center text-gray-400">No deliveries recorded.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($deliveries->hasPages())
            <div class="px-4 py-3 border-t border-gray-100">{{ $deliveries->links() }}</div>
        @endif
    </div>
</div>
@endsection
