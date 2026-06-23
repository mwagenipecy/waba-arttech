@extends('layouts.admin.app')

@section('title', 'New Promotion — Waba Admin')
@section('page-heading', 'New Promotion')
@section('page-subheading', 'Compose a message and choose who should receive it')

@section('content')
@php
    $recipientPayload = $registrations->map(fn ($r) => [
        'id' => $r->id,
        'name' => $r->name,
        'email' => $r->email,
        'phone' => $r->phone,
        'status' => $r->status_label,
        'specialties' => $r->specialties ?? [],
    ])->values();
@endphp

<div x-data="promotionComposer(@js($recipientPayload), @js($specialtyLabels))"
     class="max-w-6xl mx-auto space-y-6">

    @if ($errors->any())
        <div class="rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700 space-y-1">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('admin.promotions.store') }}" method="POST" @submit="prepareSubmit">
        @csrf

        <div class="grid lg:grid-cols-5 gap-6">
            {{-- Message panel --}}
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white rounded-2xl shadow-sm p-6 space-y-5">
                    <div>
                        <h2 class="font-heading font-bold text-lg text-waba-teal mb-1">Message</h2>
                        <p class="text-sm text-gray-500">Write the promotion title and body your recipients will see.</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-800 mb-1.5">Subject / title</label>
                        <input type="text" name="title" x-model="title" value="{{ old('title') }}" required maxlength="120"
                               class="waba-input" placeholder="e.g. Exhibition deadline reminder">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-800 mb-1.5">Message</label>
                        <textarea name="message" x-model="message" rows="8" required maxlength="2000"
                                  class="waba-input resize-y" placeholder="Share event details, deadlines, or important updates…">{{ old('message') }}</textarea>
                        <p class="mt-1 text-xs text-gray-400"><span x-text="message.length"></span> / 2000 characters</p>
                    </div>
                </div>

                <div class="bg-white rounded-2xl shadow-sm p-6 space-y-4">
                    <div>
                        <h2 class="font-heading font-bold text-lg text-waba-teal mb-1">Delivery channels</h2>
                        <p class="text-sm text-gray-500">Choose how to reach your selected photographers.</p>
                    </div>

                    <label class="flex items-start gap-3 p-4 rounded-xl border cursor-pointer transition"
                           :class="sendEmail ? 'border-waba-orange bg-waba-orange/5' : 'border-gray-200 hover:border-waba-mint'">
                        <input type="checkbox" name="send_email" value="1" x-model="sendEmail" class="mt-1 rounded border-gray-300 text-waba-orange focus:ring-waba-orange">
                        <div>
                            <p class="font-semibold text-gray-800">Email</p>
                            <p class="text-xs text-gray-500 mt-0.5">Send a branded email to each selected applicant's registered address.</p>
                        </div>
                    </label>

                    <label class="flex items-start gap-3 p-4 rounded-xl border cursor-pointer transition"
                           :class="sendSms ? 'border-waba-orange bg-waba-orange/5' : 'border-gray-200 hover:border-waba-mint'">
                        <input type="checkbox" name="send_sms" value="1" x-model="sendSms" class="mt-1 rounded border-gray-300 text-waba-orange focus:ring-waba-orange">
                        <div>
                            <p class="font-semibold text-gray-800">SMS / phone</p>
                            <p class="text-xs text-gray-500 mt-0.5">Send a text message to each selected applicant's phone number.</p>
                            <p class="text-xs text-amber-600 mt-1">SMS uses log mode until Twilio is configured.</p>
                        </div>
                    </label>

                    @error('channels')<p class="text-xs text-red-600">{{ $message }}</p>@enderror
                </div>

                <div class="bg-waba-teal text-white rounded-2xl p-6 space-y-3 sticky top-24">
                    <h3 class="font-heading font-bold">Send summary</h3>
                    <div class="text-sm text-white/80 space-y-1">
                        <p><span class="font-semibold text-white" x-text="selectedCount"></span> photographer(s) selected</p>
                        <p x-show="sendEmail"><span class="font-semibold text-white" x-text="emailCount"></span> email(s) will be sent</p>
                        <p x-show="sendSms"><span class="font-semibold text-white" x-text="smsCount"></span> SMS will be sent</p>
                        <p x-show="!sendEmail && !sendSms" class="text-waba-gold">Choose at least one channel</p>
                    </div>
                    <button type="submit"
                            :disabled="!canSend"
                            class="w-full mt-2 px-5 py-3 rounded-xl bg-waba-orange text-white font-semibold hover:bg-waba-orange/90 transition disabled:opacity-50 disabled:cursor-not-allowed">
                        Send promotion
                    </button>
                    <a href="{{ route('admin.promotions.index') }}" class="block text-center text-sm text-white/70 hover:text-white">Cancel</a>
                </div>
            </div>

            {{-- Recipients panel --}}
            <div class="lg:col-span-3 bg-white rounded-2xl shadow-sm overflow-hidden flex flex-col min-h-[32rem]">
                <div class="p-5 border-b border-gray-100 space-y-4">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                        <div>
                            <h2 class="font-heading font-bold text-lg text-waba-teal">Recipients</h2>
                            <p class="text-sm text-gray-500">Search, filter, and select photographers from registrations.</p>
                        </div>
                        <div class="flex flex-wrap gap-2">
                            <button type="button" @click="selectVisible()"
                                    class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-waba-mint/50 text-waba-teal hover:bg-waba-mint transition">
                                Select visible
                            </button>
                            <button type="button" @click="selectAll()"
                                    class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-waba-teal text-white hover:bg-waba-teal-2 transition">
                                Select all
                            </button>
                            <button type="button" @click="clearSelection()" x-show="selectedCount > 0"
                                    class="px-3 py-1.5 rounded-lg text-xs font-semibold text-gray-600 hover:bg-gray-100 transition">
                                Clear
                            </button>
                        </div>
                    </div>

                    <div class="grid sm:grid-cols-3 gap-3">
                        <div class="sm:col-span-1 relative">
                            <svg class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><circle cx="7" cy="7" r="5"/><path d="M14 14l-3-3" stroke-linecap="round"/></svg>
                            <input type="text" x-model="search" placeholder="Search name, email, phone…" class="waba-input pl-9 text-sm">
                        </div>
                        <select x-model="filterSpecialty" class="waba-input text-sm">
                            <option value="">All specialties</option>
                            @foreach ($specialtyLabels as $val => $lbl)
                                <option value="{{ $val }}">{{ $lbl }}</option>
                            @endforeach
                        </select>
                        <select x-model="filterStatus" class="waba-input text-sm">
                            <option value="">All statuses</option>
                            <option value="Professional">Professional</option>
                            <option value="Part-time">Part-time</option>
                            <option value="Amateur">Amateur</option>
                        </select>
                    </div>

                    <p class="text-xs text-gray-400">
                        Showing <span x-text="visibleRecipients.length"></span> of <span x-text="recipients.length"></span> ·
                        <span x-text="selectedCount"></span> selected
                    </p>
                </div>

                <div class="flex-1 overflow-y-auto max-h-[28rem] divide-y divide-gray-50">
                    <template x-for="person in visibleRecipients" :key="person.id">
                        <label class="flex items-start gap-3 px-5 py-3 hover:bg-waba-mint/20 cursor-pointer transition"
                               :class="isSelected(person.id) ? 'bg-waba-orange/5' : ''">
                            <input type="checkbox" name="recipients[]" :value="person.id"
                                   :checked="isSelected(person.id)"
                                   @change="toggle(person.id)"
                                   class="mt-1 rounded border-gray-300 text-waba-orange focus:ring-waba-orange">
                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="font-semibold text-gray-800" x-text="person.name"></span>
                                    <span class="text-xs px-2 py-0.5 rounded-full bg-waba-teal/10 text-waba-teal" x-text="person.status"></span>
                                </div>
                                <div class="text-xs text-gray-500 mt-0.5">
                                    <span x-text="person.email"></span>
                                    <span class="mx-1">·</span>
                                    <span x-text="person.phone"></span>
                                </div>
                                <div class="flex flex-wrap gap-1 mt-1.5" x-show="person.specialties.length">
                                    <template x-for="spec in person.specialties" :key="spec">
                                        <span class="text-[10px] px-1.5 py-0.5 rounded bg-waba-mint/40 text-waba-teal" x-text="specialtyLabels[spec] || spec"></span>
                                    </template>
                                </div>
                            </div>
                            <div class="shrink-0 flex gap-1">
                                <span x-show="sendEmail && person.email" class="text-[10px] px-1.5 py-0.5 rounded bg-blue-50 text-blue-600 font-medium">Email</span>
                                <span x-show="sendSms && person.phone" class="text-[10px] px-1.5 py-0.5 rounded bg-green-50 text-green-600 font-medium">SMS</span>
                            </div>
                        </label>
                    </template>

                    <div x-show="visibleRecipients.length === 0" class="p-10 text-center text-sm text-gray-400">
                        No photographers match your filters.
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
function promotionComposer(recipients, specialtyLabels) {
    const oldRecipients = @json(old('recipients', []));

    return {
        recipients,
        specialtyLabels,
        title: @json(old('title', '')),
        message: @json(old('message', '')),
        sendEmail: @json((bool) old('send_email', true)),
        sendSms: @json((bool) old('send_sms', false)),
        selected: oldRecipients.map(Number),
        search: '',
        filterSpecialty: '',
        filterStatus: '',

        get visibleRecipients() {
            const q = this.search.trim().toLowerCase();
            return this.recipients.filter((p) => {
                if (this.filterStatus && p.status !== this.filterStatus) return false;
                if (this.filterSpecialty && !p.specialties.includes(this.filterSpecialty)) return false;
                if (!q) return true;
                return [p.name, p.email, p.phone].some((v) => v.toLowerCase().includes(q));
            });
        },

        get selectedCount() {
            return this.selected.length;
        },

        get emailCount() {
            if (!this.sendEmail) return 0;
            return this.recipients.filter((p) => this.selected.includes(p.id) && p.email).length;
        },

        get smsCount() {
            if (!this.sendSms) return 0;
            return this.recipients.filter((p) => this.selected.includes(p.id) && p.phone).length;
        },

        get canSend() {
            return this.title.trim() && this.message.trim() && this.selectedCount > 0
                && (this.sendEmail || this.sendSms)
                && ((this.sendEmail && this.emailCount > 0) || (this.sendSms && this.smsCount > 0));
        },

        isSelected(id) {
            return this.selected.includes(id);
        },

        toggle(id) {
            const idx = this.selected.indexOf(id);
            if (idx >= 0) this.selected.splice(idx, 1);
            else this.selected.push(id);
        },

        selectVisible() {
            this.visibleRecipients.forEach((p) => {
                if (!this.selected.includes(p.id)) this.selected.push(p.id);
            });
        },

        selectAll() {
            this.recipients.forEach((p) => {
                if (!this.selected.includes(p.id)) this.selected.push(p.id);
            });
        },

        clearSelection() {
            this.selected = [];
        },

        prepareSubmit(e) {
            if (!this.canSend) {
                e.preventDefault();
                return;
            }

            const form = e.target;
            form.querySelectorAll('input[name="recipients[]"]').forEach((el) => el.remove());

            this.selected.forEach((id) => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'recipients[]';
                input.value = id;
                form.appendChild(input);
            });
        },
    };
}
</script>
@endpush
