<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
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
                        'waba-teal':     '#2F5249',
                        'waba-teal-2':   '#46685B',
                        'waba-orange':   '#F5A04C',
                        'waba-gold':     '#F2B544',
                        'waba-mint':     '#CFE0DA',
                        'waba-sage':     '#A8BFB3',
                        'waba-offwhite': '#F8F9F8',
                    },
                    fontFamily: {
                        heading: ['Poppins', 'sans-serif'],
                        body:    ['Inter', 'sans-serif'],
                    },
                },
            },
        }
    </script>

    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        body { font-family: 'Inter', sans-serif; color: #1A1A1A; }
        h1, h2, h3, .font-heading { font-family: 'Poppins', sans-serif; }
        [x-cloak] { display: none !important; }
        .reveal { opacity: 0; transform: translateY(24px); transition: all .7s cubic-bezier(.16,1,.3,1); }
        .reveal.in { opacity: 1; transform: none; }
        /* organic blob mask for hero image */
        .blob { border-radius: 49% 51% 70% 30% / 30% 30% 70% 70%; }
        /* form utilities */
        .waba-input {
            width: 100%;
            border-radius: 0.75rem;
            border: 1px solid #e5e7eb;
            padding: 0.625rem 0.875rem;
            font-size: 0.95rem;
            background: #fff;
            transition: border-color .15s, box-shadow .15s;
            outline: none;
        }
        .waba-input:focus {
            border-color: #F5A04C;
            box-shadow: 0 0 0 3px rgba(245,160,76,.15);
        }
        .waba-radio-pill { cursor: pointer; }
        .waba-pill-inner {
            display: inline-block;
            padding: 0.5rem 1rem;
            border-radius: 9999px;
            border: 1px solid #e5e7eb;
            font-size: 0.875rem;
            color: #374151;
            transition: all .15s;
        }
        .waba-check { cursor: pointer; }
        .waba-check-inner {
            display: block;
            padding: 0.625rem 0.875rem;
            border-radius: 0.75rem;
            border: 1.5px solid #e5e7eb;
            transition: all .15s;
        }
        .step-panel { animation: stepIn .35s cubic-bezier(.16,1,.3,1); }
        @keyframes stepIn { from { opacity:0; transform:translateX(12px); } to { opacity:1; transform:none; } }
        .step-dot { transition: all .25s ease; }
        .step-line { transition: background-color .3s ease; }
    </style>
    @stack('head')
</head>
<body class="bg-waba-offwhite antialiased">

    @include('partials.navbar')

    <main>
        @yield('content')
    </main>

    @include('partials.footer')

    <script>
        // Fade-in on scroll
        const io = new IntersectionObserver((entries) => {
            entries.forEach(e => { if (e.isIntersecting) e.target.classList.add('in'); });
        }, { threshold: 0.12 });
        document.querySelectorAll('.reveal').forEach(el => io.observe(el));
    </script>
    @stack('scripts')
</body>
</html>
