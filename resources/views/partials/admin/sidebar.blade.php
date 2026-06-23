@php
    $nav = [
        [
            'label' => 'Dashboard',
            'route' => 'admin.dashboard',
            'active' => request()->routeIs('admin.dashboard'),
            'icon' => '<svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="13" y="3" width="7" height="7" rx="1"/><rect x="3" y="13" width="7" height="7" rx="1"/><rect x="13" y="13" width="7" height="7" rx="1"/></svg>',
        ],
        [
            'label' => 'Registrations',
            'route' => 'admin.registrations.index',
            'active' => request()->routeIs('admin.registrations.*', 'admin.photographer.*'),
            'badge' => \App\Models\PhotographerRegistration::count(),
            'icon' => '<svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 6h16M4 10h16M4 14h10" stroke-linecap="round"/><circle cx="16" cy="14" r="3"/></svg>',
        ],
        [
            'label' => 'Promotions',
            'route' => 'admin.promotions.index',
            'active' => request()->routeIs('admin.promotions.*'),
            'icon' => '<svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 8l8 5 8-5M4 8v10h16V8" stroke-linecap="round" stroke-linejoin="round"/></svg>',
        ],
        [
            'label' => 'Admin Users',
            'route' => 'admin.users.index',
            'active' => request()->routeIs('admin.users.*'),
            'icon' => '<svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><circle cx="10" cy="6" r="3"/><path d="M3 18c0-3.3 3.1-5 7-5s7 1.7 7 5" stroke-linecap="round"/></svg>',
        ],
    ];
@endphp

<aside class="fixed inset-y-0 left-0 z-50 w-64 bg-waba-teal text-white flex flex-col transform transition-transform duration-200 lg:translate-x-0"
       :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'">

    <div class="flex items-center justify-between h-16 px-5 border-b border-white/10">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5">
            <img src="{{ asset('logo/faviiconAndHeaderLogo.png') }}" alt="Waba" class="h-9 w-auto brightness-0 invert object-contain">
            <span class="text-xs font-medium text-white/60">Admin</span>
        </a>
        <button @click="sidebarOpen = false" class="lg:hidden p-1.5 rounded-lg text-white/70 hover:bg-white/10" aria-label="Close menu">
            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 5l10 10M5 15L15 5" stroke-linecap="round"/></svg>
        </button>
    </div>

    <nav class="flex-1 px-3 py-5 space-y-1 overflow-y-auto">
        <p class="px-3 mb-2 text-[10px] font-semibold uppercase tracking-wider text-white/40">Menu</p>
        @foreach ($nav as $item)
            <a href="{{ route($item['route']) }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition
                      {{ $item['active'] ? 'bg-white/15 text-white shadow-sm' : 'text-white/75 hover:bg-white/10 hover:text-white' }}">
                <span class="shrink-0 opacity-90">{!! $item['icon'] !!}</span>
                <span class="flex-1">{{ $item['label'] }}</span>
                @if (!empty($item['badge']))
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $item['active'] ? 'bg-waba-orange text-white' : 'bg-white/15 text-white/80' }}">
                        {{ $item['badge'] }}
                    </span>
                @endif
            </a>
        @endforeach

        <div class="pt-4 mt-4 border-t border-white/10">
            <p class="px-3 mb-2 text-[10px] font-semibold uppercase tracking-wider text-white/40">Exhibition</p>
            <a href="{{ route('home') }}" target="_blank"
               class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-white/75 hover:bg-white/10 hover:text-white transition">
                <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 3h5v5M8 16l9-9" stroke-linecap="round" stroke-linejoin="round"/></svg>
                Public website
            </a>
            <a href="{{ route('registration') }}" target="_blank"
               class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-white/75 hover:bg-white/10 hover:text-white transition">
                <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 5v14M5 12h14" stroke-linecap="round"/></svg>
                Registration form
            </a>
        </div>
    </nav>

    <div class="p-4 border-t border-white/10">
        <div class="flex items-center gap-3 px-2 mb-3">
            <div class="w-9 h-9 rounded-full bg-waba-orange/90 flex items-center justify-center font-heading font-bold text-sm text-white">
                {{ auth()->user()->initials() }}
            </div>
            <div class="min-w-0 flex-1">
                <p class="text-sm font-semibold truncate">{{ auth()->user()->name }}</p>
                <p class="text-xs text-white/50 truncate">{{ auth()->user()->email }}</p>
            </div>
        </div>
        <form action="{{ route('admin.logout') }}" method="POST">
            @csrf
            <button type="submit"
                    class="w-full flex items-center justify-center gap-2 px-4 py-2 rounded-xl text-sm font-semibold bg-white/10 hover:bg-white/20 text-white transition">
                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 13l3-3-3-3M14 10H6M9 3H4a1 1 0 00-1 1v12a1 1 0 001 1h5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                Logout
            </button>
        </form>
    </div>
</aside>
