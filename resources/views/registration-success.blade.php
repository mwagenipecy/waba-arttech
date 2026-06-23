@extends('layouts.site')

@section('title', 'Registration Submitted — Waba Photography Art Exhibition')

@section('content')
<section class="relative min-h-[60vh] flex items-center justify-center px-4 py-20">
    <div class="absolute inset-0 -z-10 bg-gradient-to-br from-waba-teal via-waba-teal-2 to-waba-orange/40"></div>

    <div class="w-full max-w-lg text-center reveal">
        <div class="mx-auto w-16 h-16 rounded-full bg-white/20 flex items-center justify-center mb-6">
            <svg width="32" height="32" fill="none" stroke="#fff" stroke-width="2.5"><path d="M8 16l5 5 11-11" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </div>
        <h1 class="font-heading font-extrabold text-3xl sm:text-4xl text-white">Application received!</h1>
        <p class="mt-3 text-white/85">
            Thank you for registering. Our team will review your submission and contact you by email.
        </p>
        <p class="mt-1 text-sm text-white/60 italic">Asante kwa kujisajili. Tutakupigia simu au kutuma barua pepe.</p>

        <div class="mt-8 flex flex-col sm:flex-row items-center justify-center gap-3">
            <a href="{{ route('home') }}"
               class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-white text-waba-teal font-semibold shadow-lg hover:-translate-y-0.5 transition">
                Back to home
            </a>
        </div>
    </div>
</section>
@endsection
