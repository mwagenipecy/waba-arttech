<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Waba Admin')</title>
    <link rel="icon" href="{{ asset('logo/faviiconAndHeaderLogo.png') }}" type="image/png">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@600;700;800;900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'waba-teal': '#2F5249',
                        'waba-teal-2': '#46685B',
                        'waba-orange': '#F5A04C',
                        'waba-gold': '#F2B544',
                        'waba-mint': '#CFE0DA',
                        'waba-sage': '#A8BFB3',
                        'waba-offwhite': '#F8F9F8',
                    },
                    fontFamily: {
                        heading: ['Poppins', 'sans-serif'],
                        body: ['Inter', 'sans-serif'],
                    },
                },
            },
        }
    </script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        body { font-family: 'Inter', sans-serif; color: #1A1A1A; }
        h1,h2,h3,.font-heading { font-family: 'Poppins', sans-serif; }
        [x-cloak] { display: none !important; }
        .waba-input {
            width: 100%; border-radius: .75rem; border: 1px solid #e5e7eb;
            padding: .625rem .875rem; font-size: .95rem; background: #fff;
            transition: border-color .15s, box-shadow .15s; outline: none;
        }
        .waba-input:focus { border-color:#F5A04C; box-shadow:0 0 0 3px rgba(245,160,76,.15); }
    </style>
    @stack('head')
</head>
<body class="bg-waba-offwhite antialiased" x-data="{ sidebarOpen: false }">

    <div class="lg:hidden fixed inset-0 z-40 bg-black/40" x-show="sidebarOpen" x-cloak @click="sidebarOpen = false"></div>

    @include('partials.admin.sidebar')

    <div class="lg:pl-64 min-h-screen flex flex-col">
        <header class="sticky top-0 z-30 bg-white/90 backdrop-blur border-b border-gray-100">
            <div class="flex items-center justify-between h-16 px-4 sm:px-6 lg:px-8">
                <div class="flex items-center gap-3">
                    <button @click="sidebarOpen = true" class="lg:hidden p-2 rounded-lg text-waba-teal hover:bg-waba-mint/40" aria-label="Open menu">
                        <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 6h16M4 12h16M4 18h16" stroke-linecap="round"/></svg>
                    </button>
                    <div>
                        <h1 class="font-heading font-bold text-lg text-waba-teal">@yield('page-heading', 'Admin')</h1>
                        @hasSection('page-subheading')
                            <p class="text-xs text-gray-500">@yield('page-subheading')</p>
                        @endif
                    </div>
                </div>
                <a href="{{ route('home') }}" target="_blank"
                   class="hidden sm:inline-flex items-center gap-1.5 text-sm font-medium text-gray-500 hover:text-waba-teal transition">
                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 3h5v5M8 16l9-9M15 3l-6 14-3-3" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    View site
                </a>
            </div>
        </header>

        <main class="flex-1 p-4 sm:p-6 lg:p-8">
            @if (session('success'))
                <div class="mb-6 rounded-xl bg-green-50 border border-green-200 px-4 py-3 text-sm text-green-700">
                    {{ session('success') }}
                </div>
            @endif
            @yield('content')
        </main>
    </div>

    @stack('scripts')
</body>
</html>
