<section class="relative h-[50vh] min-h-[340px] max-h-[520px] overflow-hidden">
    {{-- Background photograph --}}
    <div class="absolute inset-0 bg-cover bg-center"
         style="background-image: url('{{ asset('images/hero-register.jpg') }}'), url('https://images.unsplash.com/photo-1452587925148-ce544e77e70d?w=1600&q=80&auto=format&fit=crop');">
    </div>

    {{-- Lighter brand wash so the photo stays visible --}}
    <div class="absolute inset-0"
         style="background: linear-gradient(135deg, rgba(47,82,73,.78) 0%, rgba(70,104,91,.55) 45%, rgba(245,160,76,.25) 100%);">
    </div>

    {{-- Bottom fade into form section --}}
    <div class="absolute inset-x-0 bottom-0 h-28 sm:h-32 bg-gradient-to-t from-waba-sage/30 via-waba-sage/20 to-transparent pointer-events-none"></div>

    <div class="relative h-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center">
        <div class="grid lg:grid-cols-2 gap-8 lg:gap-10 items-center w-full">

            {{-- Text --}}
            <div class="text-white reveal">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/15 backdrop-blur text-xs font-medium text-white/90 mb-4">
                    Photographer Application
                </div>

                <h1 class="font-heading font-extrabold text-3xl sm:text-4xl lg:text-5xl leading-tight">
                    Register for the Exhibition
                </h1>
                <p class="mt-3 text-base sm:text-lg text-white/90 max-w-lg">
                    Complete the form below to submit your application.
                    <span class="block mt-1 text-sm text-white/65 italic">Jaza fomu hapa chini kuwasilisha ombi lako.</span>
                </p>

                <p class="mt-5 text-sm text-white/80 border-l-2 border-waba-gold pl-3">
                    Deadline: 12 July 2026 · 6 original photographs required
                </p>
            </div>

            {{-- Featured hero image --}}
            <div class="relative reveal flex justify-center lg:justify-end">
                <div class="absolute inset-0 bg-waba-mint/30 blur-3xl rounded-full scale-90"></div>
                <div class="relative blob overflow-hidden shadow-2xl ring-8 ring-white/15 w-[180px] h-[220px] sm:w-[280px] sm:h-[340px] lg:w-[300px] lg:h-[360px]">
                    <img src="{{ asset('images/hero-register.jpg') }}"
                         alt="Photographer at work"
                         class="w-full h-full object-cover"
                         onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1493863647123-79842755d4d8?w=800&q=80&auto=format&fit=crop';">
                </div>
            </div>

        </div>
    </div>
</section>
