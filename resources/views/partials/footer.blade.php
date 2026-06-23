<footer class="relative overflow-hidden bg-waba-teal text-white">
    {{-- Faint wave/fingerprint motif --}}
    <svg class="absolute inset-0 w-full h-full -z-0 opacity-[0.06] pointer-events-none"
         viewBox="0 0 1200 400" fill="none" preserveAspectRatio="xMidYMid slice">
        <g stroke="#FFFFFF" stroke-width="2" fill="none">
            @for ($i = 0; $i < 7; $i++)
                <path d="M-100 {{ 80 + $i*50 }} C 200 {{ 20 + $i*50 }}, 450 {{ 180 + $i*50 }}, 700 {{ 90 + $i*50 }} S 1200 {{ 20 + $i*50 }}, 1400 {{ 110 + $i*50 }}"/>
            @endfor
        </g>
    </svg>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
        <div class="grid md:grid-cols-3 gap-10">

            {{-- Brand --}}
            <div>
                <a href="{{ url('/') }}" class="inline-block mb-4">
                    <img src="{{ asset('logo/footerLogo.png') }}"
                         alt="Waba — We are better africans."
                         class="h-28 w-auto object-contain">
                </a>
                <p class="mt-2 text-sm text-white/60 max-w-xs">For the bold. For the curious. Showcasing African photography to the world.</p>
            </div>

            {{-- Quick links --}}
            <div class="md:justify-self-center">
                <h4 class="font-heading font-bold text-sm uppercase tracking-wider text-waba-mint mb-4">Explore</h4>
                <ul class="space-y-2.5 text-sm">
                    <li><a href="{{ url('/') }}" class="text-white/70 hover:text-waba-orange transition">Home</a></li>
                    <li><a href="#about" class="text-white/70 hover:text-waba-orange transition">About</a></li>
                    <li><a href="{{ route('registration') }}" class="text-white/70 hover:text-waba-orange transition">Register / Jisajili</a></li>
                </ul>
            </div>

            {{-- Contact --}}
            <div>
                <h4 class="font-heading font-bold text-sm uppercase tracking-wider text-waba-mint mb-4">Contact</h4>
                <ul class="space-y-3 text-sm">
                    <li class="flex items-center gap-3">
                        <svg width="18" height="18" fill="none" stroke="#F5A04C" stroke-width="2" class="shrink-0"><path d="M3 5a2 2 0 012-2h2.3a1 1 0 011 .76l.8 3.2a1 1 0 01-.3 1L7.5 9.5a11 11 0 005 5l1.55-1.6a1 1 0 011-.3l3.2.8a1 1 0 01.75 1V17a2 2 0 01-2 2A14 14 0 013 5z" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        <a href="tel:+255621122333" class="text-white/70 hover:text-waba-orange transition">+255 621 122 333</a>
                    </li>
                    <li class="flex items-center gap-3">
                        <svg width="18" height="18" fill="none" stroke="#F5A04C" stroke-width="2" class="shrink-0"><path d="M3 5h14a1 1 0 011 1v8a1 1 0 01-1 1H3a1 1 0 01-1-1V6a1 1 0 011-1z"/><path d="M2.5 6L10 11l7.5-5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        <a href="mailto:info@wabagroup.co.tz" class="text-white/70 hover:text-waba-orange transition">info@wabagroup.co.tz</a>
                    </li>
                    <li class="flex items-center gap-3">
                        <svg width="18" height="18" fill="none" stroke="#F5A04C" stroke-width="2" class="shrink-0"><circle cx="10" cy="10" r="8"/><path d="M2 10h16M10 2a13 13 0 010 16M10 2a13 13 0 000 16" stroke-linecap="round"/></svg>
                        <a href="https://wabagroup.co.tz" target="_blank" rel="noopener" class="text-white/70 hover:text-waba-orange transition">wabagroup.co.tz</a>
                    </li>
                </ul>
            </div>
        </div>

        {{-- Bottom bar --}}
        <div class="mt-12 pt-6 border-t border-white/10 flex flex-col sm:flex-row items-center justify-between gap-4">
            <p class="text-xs text-white/50">© {{ date('Y') }} Waba Group. All rights reserved.</p>
            <a href="{{ url('/admin/login') }}" class="text-xs text-white/40 hover:text-white/70 transition">Admin Login</a>
        </div>
    </div>
</footer>
