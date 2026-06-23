<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin Login — Waba')</title>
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
<body class="bg-waba-offwhite antialiased min-h-screen">
    @yield('content')
    @stack('scripts')
</body>
</html>
