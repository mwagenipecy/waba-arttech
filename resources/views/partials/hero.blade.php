<section class="relative h-[50vh] min-h-[340px] max-h-[520px] overflow-hidden">
    {{-- Background photograph --}}
    <div class="absolute inset-0 bg-cover bg-center"
         style="background-image: url('{{ asset('images/hero.jpg') }}'), url('https://images.unsplash.com/photo-1452587925148-ce544e77e70d?w=1600&q=80&auto=format&fit=crop');">
    </div>

    {{-- Brand colour wash --}}
    <div class="absolute inset-0"
         style="background: linear-gradient(135deg, rgba(47,82,73,.88) 0%, rgba(70,104,91,.72) 50%, rgba(245,160,76,.45) 100%);">
    </div>

    {{-- Bottom fade into page background --}}
    <div class="absolute inset-x-0 bottom-0 h-28 sm:h-36 bg-gradient-to-t from-waba-offwhite via-waba-offwhite/80 to-transparent pointer-events-none"></div>

    {{-- Faint wave texture --}}
    <svg class="absolute inset-0 w-full h-full opacity-[0.07] pointer-events-none"
         viewBox="0 0 1200 600" fill="none" preserveAspectRatio="xMidYMid slice">
        <g stroke="#FFFFFF" stroke-width="2" fill="none">
            @for ($i = 0; $i < 8; $i++)
                <path d="M-100 {{ 60 + $i*65 }} C 200 {{ 10 + $i*65 }}, 450 {{ 180 + $i*65 }}, 700 {{ 90 + $i*65 }} S 1200 {{ 10 + $i*65 }}, 1400 {{ 120 + $i*65 }}"/>
            @endfor
        </g>
    </svg>

    <div class="relative h-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center">
        <div class="max-w-2xl text-white reveal">
            {{-- Deadline badge + countdown --}}
            <div x-data="{
                    target: new Date('2026-07-12T23:59:59').getTime(),
                    d:0,h:0,m:0,s:0,
                    init(){ this.tick(); setInterval(()=>this.tick(),1000); },
                    tick(){
                        const diff = this.target - Date.now();
                        if(diff<=0){ this.d=this.h=this.m=this.s=0; return; }
                        this.d=Math.floor(diff/864e5);
                        this.h=Math.floor(diff%864e5/36e5);
                        this.m=Math.floor(diff%36e5/6e4);
                        this.s=Math.floor(diff%6e4/1e3);
                    }
                 }"
                 class="inline-flex flex-col gap-2 mb-4 sm:mb-5">
                <span class="inline-flex items-center gap-2 self-start px-3 py-1 rounded-full bg-waba-gold text-waba-teal text-xs sm:text-sm font-semibold shadow">
                    <span class="w-1.5 h-1.5 rounded-full bg-waba-teal animate-pulse"></span>
                    Registration closes 12 July 2026
                </span>
                <div class="flex gap-1.5 sm:gap-2 text-center">
                    <template x-for="(unit, label) in {Days:d, Hrs:h, Min:m, Sec:s}" :key="label">
                        <div class="bg-white/15 backdrop-blur rounded-lg px-2.5 py-1.5 sm:px-3 sm:py-2 min-w-[50px] sm:min-w-[58px]">
                            <div class="font-heading font-extrabold text-xl sm:text-2xl leading-none" x-text="String(unit).padStart(2,'0')"></div>
                            <div class="text-[9px] sm:text-[10px] uppercase tracking-wide text-white/70 mt-0.5" x-text="label"></div>
                        </div>
                    </template>
                </div>
            </div>

            <h1 class="font-heading font-extrabold text-3xl sm:text-4xl lg:text-5xl leading-[1.08]">
                Photography Art Exhibition
            </h1>

            <p class="mt-3 sm:mt-4 text-base sm:text-lg text-white/90 max-w-lg">
                Showcase your craft. Get selected. Exhibit in Zanzibar.
                <span class="block mt-0.5 text-sm text-white/65 italic">
                    Onyesha ufundi wako. Uchaguliwe. Onyesha kazi yako Zanzibar.
                </span>
            </p>

            <div class="mt-5 sm:mt-6 flex flex-wrap items-center gap-3">
                <a href="{{ route('registration') }}"
                   class="inline-flex items-center gap-2 px-6 py-3 rounded-full text-white text-sm font-semibold shadow-lg hover:-translate-y-0.5 hover:shadow-xl transition"
                   style="background: linear-gradient(90deg, #F5A04C, #F2B544);">
                    Register Now / Jisajili Sasa
                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M4 9h10M9 4l5 5-5 5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </a>
            </div>
        </div>
    </div>
</section>
