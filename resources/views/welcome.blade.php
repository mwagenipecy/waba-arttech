@extends('layouts.site')

@section('title', 'Waba Photography Art Exhibition')

@section('content')
    @include('partials.hero')

    {{-- About teaser --}}
    <section id="about" class="relative py-16 sm:py-20 bg-waba-offwhite">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-2 gap-10 lg:gap-16 items-center">
                <div class="reveal">
                    <h2 class="font-heading font-extrabold text-3xl sm:text-4xl text-waba-teal">
                        Celebrating African Photography
                    </h2>
                    <p class="mt-4 text-gray-600 leading-relaxed">
                        WABA's Photography Art Exhibition brings together talented photographers from across Tanzania and beyond.
                        Selected participants will showcase their work in Zanzibar, with travel and accommodation provided.
                    </p>
                    <p class="mt-3 text-gray-500 italic text-sm">
                        Maonyesho ya Sanaa ya Picha ya WABA yanakusanya wapiga picha wenye vipaji kutoka Tanzania na nje.
                    </p>
                    <a href="{{ route('registration') }}"
                       class="mt-6 inline-flex items-center gap-2 px-6 py-3 rounded-full text-white font-semibold shadow-md hover:-translate-y-0.5 hover:shadow-lg transition"
                       style="background: linear-gradient(90deg, #F5A04C, #F2B544);">
                        Apply Now / Omba Sasa
                        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M4 9h10M9 4l5 5-5 5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </a>
                </div>

                <div class="grid grid-cols-2 gap-4 reveal">
                    @foreach ([
                        ['title' => '6 Photos', 'desc' => 'Submit your best original work', 'color' => 'bg-waba-orange'],
                        ['title' => 'Zanzibar', 'desc' => 'Exhibit on the island', 'color' => 'bg-waba-teal'],
                        ['title' => 'Travel Covered', 'desc' => 'Dar ⇄ Zanzibar transport', 'color' => 'bg-waba-gold'],
                        ['title' => 'Accommodation', 'desc' => 'For selected photographers', 'color' => 'bg-waba-teal-2'],
                    ] as $perk)
                        <div class="bg-white rounded-2xl shadow-sm p-5 border border-gray-100">
                            <span class="inline-block w-2.5 h-2.5 rounded-full {{ $perk['color'] }} mb-3"></span>
                            <h3 class="font-heading font-bold text-waba-teal">{{ $perk['title'] }}</h3>
                            <p class="text-xs text-gray-500 mt-1">{{ $perk['desc'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
@endsection
