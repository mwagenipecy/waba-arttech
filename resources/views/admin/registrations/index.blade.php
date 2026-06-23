@extends('layouts.admin.app')

@section('title', 'Registrations — Waba Admin')
@section('page-heading', 'Registrations')
@section('page-subheading', 'Manage and review photographer applications')

@section('content')
<div x-data="registrations()" class="max-w-7xl mx-auto space-y-6">

    <div class="bg-white rounded-2xl shadow-sm p-4 sm:p-5">
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-3">
            <div class="lg:col-span-2 relative">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><circle cx="8" cy="8" r="6"/><path d="M16 16l-3.5-3.5" stroke-linecap="round"/></svg>
                <input type="text" x-model="search" placeholder="Search by name or email…" class="waba-input pl-10">
            </div>
            <select x-model="filterSpecialty" class="waba-input">
                <option value="">All specialties</option>
                @foreach ($specialtyLabels as $val => $lbl)
                    <option value="{{ $val }}">{{ $lbl }}</option>
                @endforeach
            </select>
            <select x-model="filterStatus" class="waba-input">
                <option value="">All statuses</option>
                <option value="Professional">Professional</option>
                <option value="Part-time">Part-time</option>
                <option value="Amateur">Amateur</option>
            </select>
        </div>
        <div class="flex items-center justify-between mt-3">
            <p class="text-xs text-gray-400">Showing <span x-text="visibleCount"></span> on this page</p>
            <button @click="resetFilters()" x-show="search || filterSpecialty || filterStatus"
                    class="text-xs font-medium text-waba-orange hover:underline">Clear filters</button>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-waba-teal/5 text-left text-xs uppercase tracking-wide text-waba-teal/70">
                        <th class="px-4 py-3 font-semibold">Applicant</th>
                        <th class="px-4 py-3 font-semibold">Contact</th>
                        <th class="px-4 py-3 font-semibold">Experience</th>
                        <th class="px-4 py-3 font-semibold">Status</th>
                        <th class="px-4 py-3 font-semibold">Specialties</th>
                        <th class="px-4 py-3 font-semibold">Photos</th>
                        <th class="px-4 py-3 font-semibold">Registered</th>
                        <th class="px-4 py-3 font-semibold text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($registrations as $registration)
                        <tr class="hover:bg-waba-mint/10 transition data-row"
                            x-show="matches(@js($registration->name), @js($registration->email), @js($registration->specialties ?? []), @js($registration->status_label))">
                            <td class="px-4 py-3">
                                <div class="font-semibold text-gray-800">{{ $registration->name }}</div>
                                <div class="text-xs text-gray-400">{{ $registration->gender_label }} · {{ $registration->dob->age }} yrs</div>
                            </td>
                            <td class="px-4 py-3">
                                <div class="text-gray-700">{{ $registration->email }}</div>
                                <div class="text-xs text-gray-400">{{ $registration->phone }}</div>
                            </td>
                            <td class="px-4 py-3 text-gray-700">{{ $registration->experience ?: '—' }} yrs</td>
                            <td class="px-4 py-3">
                                <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium
                                    @class([
                                        'bg-waba-teal/10 text-waba-teal' => $registration->status_label === 'Professional',
                                        'bg-waba-gold/15 text-amber-700' => $registration->status_label === 'Part-time',
                                        'bg-gray-100 text-gray-600' => $registration->status_label === 'Amateur',
                                    ])">{{ $registration->status_label }}</span>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex flex-wrap gap-1">
                                    @foreach ($registration->specialties ?? [] as $s)
                                        <span class="inline-flex px-2 py-0.5 rounded-md bg-waba-mint/40 text-xs text-waba-teal">{{ $specialtyLabels[$s] ?? $s }}</span>
                                    @endforeach
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                <button @click="openGallery(@js($registration->name), @js($registration->photos->map(fn($p) => $p->url())->values()))"
                                        class="inline-flex items-center gap-1.5 text-waba-orange hover:text-waba-teal font-medium transition">
                                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="2" width="12" height="12" rx="2"/><circle cx="6" cy="6" r="1.2"/><path d="M14 10l-3-3-5 5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                    {{ $registration->photos->count() }}
                                </button>
                            </td>
                            <td class="px-4 py-3 text-gray-500 whitespace-nowrap">{{ $registration->created_at->format('d M Y') }}</td>
                            <td class="px-4 py-3">
                                <div class="flex items-center justify-end gap-1">
                                    <a href="{{ route('admin.photographer.show', $registration) }}"
                                       class="p-2 rounded-lg text-gray-400 hover:text-waba-teal hover:bg-waba-mint/30 transition" title="View">
                                        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 8s2.5-5 7-5 7 5 7 5-2.5 5-7 5-7-5-7-5z"/><circle cx="8" cy="8" r="2"/></svg>
                                    </a>
                                    <button @click="confirmDelete(@js($registration->name), {{ $registration->id }})"
                                            class="p-2 rounded-lg text-gray-400 hover:text-red-600 hover:bg-red-50 transition" title="Delete">
                                        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 4h12M5 4V2.5a1 1 0 011-1h4a1 1 0 011 1V4M6 7v5M10 7v5M3 4l1 9a1 1 0 001 1h6a1 1 0 001-1l1-9" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-12 text-center text-gray-400">No registrations yet.</td>
                        </tr>
                    @endforelse
                    <tr x-show="visibleCount === 0 && {{ $registrations->count() }} > 0">
                        <td colspan="8" class="px-4 py-12 text-center text-gray-400">No registrations match your filters.</td>
                    </tr>
                </tbody>
            </table>
        </div>

        @if ($registrations->hasPages())
            <div class="flex items-center justify-between px-4 py-3 border-t border-gray-100">
                <p class="text-xs text-gray-400">Page {{ $registrations->currentPage() }} of {{ $registrations->lastPage() }}</p>
                <div class="flex gap-1">
                    @if ($registrations->onFirstPage())
                        <span class="px-3 py-1.5 rounded-lg text-sm text-gray-400 border border-gray-200 cursor-not-allowed">Previous</span>
                    @else
                        <a href="{{ $registrations->previousPageUrl() }}" class="px-3 py-1.5 rounded-lg text-sm text-waba-teal border border-gray-200 hover:bg-waba-mint/30 transition">Previous</a>
                    @endif
                    @if ($registrations->hasMorePages())
                        <a href="{{ $registrations->nextPageUrl() }}" class="px-3 py-1.5 rounded-lg text-sm text-waba-teal border border-gray-200 hover:bg-waba-mint/30 transition">Next</a>
                    @else
                        <span class="px-3 py-1.5 rounded-lg text-sm text-gray-400 border border-gray-200 cursor-not-allowed">Next</span>
                    @endif
                </div>
            </div>
        @endif
    </div>

    {{-- Gallery modal --}}
    <div x-show="gallery.open" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4" @keydown.escape.window="gallery.open = false">
        <div class="absolute inset-0 bg-black/70 backdrop-blur-sm" @click="gallery.open = false"></div>
        <div class="relative bg-white rounded-2xl shadow-2xl max-w-3xl w-full max-h-[90vh] overflow-hidden flex flex-col">
            <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100">
                <div>
                    <h3 class="font-heading font-bold text-waba-teal" x-text="gallery.name"></h3>
                    <p class="text-xs text-gray-400" x-text="gallery.photos.length + ' photographs'"></p>
                </div>
                <button @click="gallery.open = false" class="p-2 rounded-lg text-gray-400 hover:bg-gray-100 transition">
                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4l10 10M4 14L14 4" stroke-linecap="round"/></svg>
                </button>
            </div>
            <div class="p-5 overflow-y-auto">
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                    <template x-for="(photo, i) in gallery.photos" :key="i">
                        <div class="aspect-square rounded-xl overflow-hidden ring-1 ring-gray-200">
                            <img :src="photo" class="w-full h-full object-cover">
                        </div>
                    </template>
                </div>
            </div>
        </div>
    </div>

    {{-- Delete modal --}}
    <div x-show="del.open" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4" @keydown.escape.window="del.open = false">
        <div class="absolute inset-0 bg-black/60" @click="del.open = false"></div>
        <div class="relative bg-white rounded-2xl shadow-2xl max-w-sm w-full p-6 text-center">
            <h3 class="font-heading font-bold text-lg text-gray-800">Delete registration?</h3>
            <p class="text-sm text-gray-500 mt-1">This will permanently remove <span class="font-semibold" x-text="del.name"></span>.</p>
            <div class="flex gap-3 mt-6">
                <button @click="del.open = false" class="flex-1 px-4 py-2.5 rounded-full border border-gray-200 text-sm font-semibold text-gray-600 hover:bg-gray-50 transition">Cancel</button>
                <form :action="'/admin/photographer/' + del.id" method="POST" class="flex-1">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-full px-4 py-2.5 rounded-full bg-red-600 text-sm font-semibold text-white hover:bg-red-700 transition">Delete</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function registrations() {
    return {
        search: '',
        filterSpecialty: '',
        filterStatus: '',
        visibleCount: {{ $registrations->count() }},
        gallery: { open: false, name: '', photos: [] },
        del: { open: false, name: '', id: null },

        matches(name, email, specialties, status) {
            const q = this.search.trim().toLowerCase();
            return (!q || name.toLowerCase().includes(q) || email.toLowerCase().includes(q))
                && (!this.filterSpecialty || specialties.includes(this.filterSpecialty))
                && (!this.filterStatus || status === this.filterStatus);
        },

        init() {
            ['search', 'filterSpecialty', 'filterStatus'].forEach(f =>
                this.$watch(f, () => this.$nextTick(() => {
                    this.visibleCount = [...this.$root.querySelectorAll('tbody tr.data-row')].filter(r => r.offsetParent !== null).length;
                }))
            );
        },

        resetFilters() { this.search = ''; this.filterSpecialty = ''; this.filterStatus = ''; },
        openGallery(name, photos) { this.gallery = { open: true, name, photos }; },
        confirmDelete(name, id) { this.del = { open: true, name, id }; },
    }
}
</script>
@endpush
