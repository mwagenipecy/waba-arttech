@extends('layouts.admin.app')

@section('title', $registration->name . ' — Waba Admin')
@section('page-heading', $registration->name)
@section('page-subheading', 'Registered ' . $registration->created_at->format('d M Y, H:i'))

@section('content')
<div class="max-w-5xl mx-auto">
    <a href="{{ route('admin.registrations.index') }}" class="inline-flex items-center gap-1.5 text-sm text-gray-500 hover:text-waba-teal transition mb-6">
        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><path d="M10 4L4 10l6 6M4 10h12" stroke-linecap="round" stroke-linejoin="round"/></svg>
        Back to registrations
    </a>

    <div class="grid lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-2xl shadow-sm p-6">
                <h2 class="font-heading font-bold text-waba-teal mb-4">Personal Details</h2>
                <dl class="grid sm:grid-cols-2 gap-4 text-sm">
                    <div><dt class="text-gray-400">Gender</dt><dd class="font-medium text-gray-800">{{ $registration->gender_label }}</dd></div>
                    <div><dt class="text-gray-400">Date of birth</dt><dd class="font-medium text-gray-800">{{ $registration->dob->format('d M Y') }} ({{ $registration->dob->age }} yrs)</dd></div>
                    <div><dt class="text-gray-400">Phone</dt><dd class="font-medium text-gray-800">{{ $registration->phone }}</dd></div>
                    <div><dt class="text-gray-400">Email</dt><dd class="font-medium text-gray-800">{{ $registration->email }}</dd></div>
                    <div><dt class="text-gray-400">Nationality</dt><dd class="font-medium text-gray-800">{{ $registration->nationality ?: '—' }}</dd></div>
                    <div><dt class="text-gray-400">Address</dt><dd class="font-medium text-gray-800">{{ $registration->address ?: '—' }}</dd></div>
                    <div class="sm:col-span-2"><dt class="text-gray-400">ID / Passport</dt><dd class="font-medium text-gray-800">{{ $registration->has_id ? ($registration->id_number ?: 'Provided') : 'Not provided' }}</dd></div>
                </dl>
            </div>

            <div class="bg-white rounded-2xl shadow-sm p-6">
                <h2 class="font-heading font-bold text-waba-teal mb-4">Professional Profile</h2>
                <dl class="grid sm:grid-cols-2 gap-4 text-sm">
                    <div><dt class="text-gray-400">Experience</dt><dd class="font-medium text-gray-800">{{ $registration->experience ?: '—' }} yrs</dd></div>
                    <div><dt class="text-gray-400">Status</dt><dd class="font-medium text-gray-800">{{ $registration->status_label }}</dd></div>
                    <div><dt class="text-gray-400">Camera</dt><dd class="font-medium text-gray-800">{{ $registration->camera ?: '—' }}</dd></div>
                    <div><dt class="text-gray-400">Social</dt><dd class="font-medium text-gray-800">{{ $registration->social_links ?: '—' }}</dd></div>
                    <div class="sm:col-span-2">
                        <dt class="text-gray-400 mb-1">Specialties</dt>
                        <dd class="flex flex-wrap gap-1">
                            @forelse ($registration->specialties ?? [] as $s)
                                <span class="inline-flex px-2 py-0.5 rounded-md bg-waba-mint/40 text-xs text-waba-teal">{{ $specialtyLabels[$s] ?? $s }}</span>
                            @empty
                                <span class="text-gray-500">—</span>
                            @endforelse
                        </dd>
                    </div>
                </dl>
            </div>

            <div class="bg-white rounded-2xl shadow-sm p-6">
                <h2 class="font-heading font-bold text-waba-teal mb-4">Exhibition Participation</h2>
                <dl class="space-y-4 text-sm">
                    <div>
                        <dt class="text-gray-400">Prior exhibitions</dt>
                        <dd class="font-medium text-gray-800 mt-0.5">{{ $registration->prior_exhibition ? 'Yes' : 'No' }}</dd>
                        @if ($registration->prior_exhibition && $registration->prior_details)
                            <p class="mt-2 text-gray-600">{{ $registration->prior_details }}</p>
                        @endif
                    </div>
                    <div>
                        <dt class="text-gray-400">Motivation</dt>
                        <dd class="mt-1 text-gray-700 leading-relaxed">{{ $registration->motivation }}</dd>
                    </div>
                </dl>
            </div>
        </div>

        <div class="space-y-6">
            <div class="bg-white rounded-2xl shadow-sm p-6">
                <h2 class="font-heading font-bold text-waba-teal mb-4">Submitted Photos</h2>
                <div class="grid grid-cols-2 gap-2">
                    @foreach ($registration->photos as $photo)
                        <a href="{{ $photo->url() }}" target="_blank" class="aspect-square rounded-xl overflow-hidden ring-1 ring-gray-200 hover:ring-waba-orange transition">
                            <img src="{{ $photo->url() }}" alt="Photo {{ $photo->sort_order }}" class="w-full h-full object-cover">
                        </a>
                    @endforeach
                </div>
            </div>

            <form action="{{ route('admin.photographer.destroy', $registration) }}" method="POST"
                  onsubmit="return confirm('Delete this registration permanently?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="w-full px-4 py-2.5 rounded-full bg-red-600 text-sm font-semibold text-white hover:bg-red-700 transition">
                    Delete registration
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
