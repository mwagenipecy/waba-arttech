<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Waba Photography Art Exhibition')</title>
    <link rel="icon" href="{{ asset('logo/faviiconAndHeaderLogo.png') }}" type="image/png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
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
    <style>
        body { font-family: 'Inter', sans-serif; }
        h1, h2, .font-heading { font-family: 'Poppins', sans-serif; }
    </style>
</head>
<body class="bg-waba-offwhite text-gray-800 antialiased min-h-screen flex flex-col">
    <header class="bg-white border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center">
            <a href="{{ url('/') }}">
                <img src="{{ asset('logo/faviiconAndHeaderLogo.png') }}" alt="Waba" class="h-10 w-auto object-contain">
            </a>
        </div>
    </header>

    <main class="flex-1 flex items-center justify-center px-4 py-16">
        <div class="text-center max-w-md">
            <p class="font-heading font-extrabold text-6xl text-waba-teal/20 mb-2">@yield('code')</p>
            <h1 class="font-heading font-extrabold text-2xl sm:text-3xl text-waba-teal">@yield('heading')</h1>
            <p class="mt-3 text-gray-600">@yield('message')</p>
            <div class="mt-8 flex flex-col sm:flex-row items-center justify-center gap-3">
                <a href="{{ url('/') }}"
                   class="inline-flex items-center gap-2 px-6 py-3 rounded-full text-white font-semibold shadow-md hover:-translate-y-0.5 transition"
                   style="background: linear-gradient(90deg, #F5A04C, #F2B544);">
                    Back to home
                </a>
                @hasSection('secondary')
                    @yield('secondary')
                @endif
            </div>
        </div>
    </main>

    <footer class="py-6 text-center text-xs text-gray-400">
        &copy; {{ date('Y') }} Waba Group
    </footer>
</body>
</html>
