<nav x-data="{ open: false }"
     class="sticky top-0 z-50 bg-white/90 backdrop-blur-md border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">

            <a href="{{ url('/') }}" class="flex items-center">
                <img src="{{ asset('logo/faviiconAndHeaderLogo.png') }}"
                     alt="Waba"
                     class="h-10 w-auto object-contain">
            </a>

            {{-- Desktop --}}
            <div class="hidden md:flex items-center gap-6">
                <a href="{{ url('/') }}" class="text-sm font-medium text-gray-700 hover:text-waba-teal transition">Home</a>
                <a href="{{ url('/#about') }}" class="text-sm font-medium text-gray-700 hover:text-waba-teal transition">About</a>
                <a href="{{ route('registration') }}"
                   class="inline-flex items-center px-5 py-2 rounded-full bg-waba-orange text-white text-sm font-semibold shadow-sm hover:shadow-md hover:-translate-y-0.5 transition">
                    Register
                </a>
            </div>

            <button @click="open = !open" class="md:hidden inline-flex items-center justify-center p-2 rounded-lg text-waba-teal hover:bg-waba-mint/40 transition" aria-label="Menu">
                <svg x-show="!open" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 6h16M4 12h16M4 18h16" stroke-linecap="round"/></svg>
                <svg x-show="open" x-cloak width="24" height="24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 6l12 12M6 18L18 6" stroke-linecap="round"/></svg>
            </button>
        </div>
    </div>

    {{-- Mobile menu --}}
    <div x-show="open" x-cloak x-transition class="md:hidden border-t border-gray-100 bg-white">
        <div class="px-4 py-3 space-y-1">
            <a href="{{ url('/') }}" class="block px-3 py-2 rounded-lg text-gray-700 hover:bg-waba-mint/40">Home</a>
            <a href="{{ url('/#about') }}" class="block px-3 py-2 rounded-lg text-gray-700 hover:bg-waba-mint/40">About</a>
            <a href="{{ route('registration') }}" class="block mt-2 px-3 py-2.5 rounded-full bg-waba-orange text-white text-center font-semibold">Register</a>
        </div>
    </div>
</nav>
