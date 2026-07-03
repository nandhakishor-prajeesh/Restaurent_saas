<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Dashboard') · {{ config('app.name', 'Tavola') }} Admin</title>

    {{-- Fonts: Fraunces for warmth/character on headings, Inter for dense UI text, JetBrains Mono for tickets/timestamps --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,400;9..144,500;9..144,600;9..144,700&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">

    {{-- Tailwind (CDN build for zero-config setups; swap for the compiled build in resources/css/app.css when you wire up Vite) --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        ink: {
                            DEFAULT: '#1E1812',
                            50:  '#F6F4F2',
                            100: '#E7E1DA',
                            200: '#C7BCAF',
                            300: '#9C8C79',
                            400: '#6B5D4E',
                            500: '#453A2E',
                            600: '#2E2620',
                            700: '#241D18',
                            800: '#1E1812',
                            900: '#15100C',
                        },
                        cream: {
                            DEFAULT: '#F7F4EE',
                            50: '#FDFCFA',
                            100: '#F7F4EE',
                            200: '#EFEADF',
                        },
                        paprika: {
                            DEFAULT: '#C1502E',
                            50:  '#FBEEE9',
                            100: '#F3D2C4',
                            500: '#C1502E',
                            600: '#A43F22',
                            700: '#7E2F19',
                        },
                        turmeric: {
                            DEFAULT: '#D9A441',
                            50:  '#FBF3E2',
                            100: '#F3E0B3',
                            500: '#D9A441',
                            600: '#B4842A',
                        },
                        sage: {
                            DEFAULT: '#6B8F71',
                            50:  '#EEF3EE',
                            100: '#D3E0D4',
                            500: '#6B8F71',
                            600: '#527257',
                        },
                    },
                    fontFamily: {
                        display: ['"Fraunces"', 'ui-serif', 'Georgia', 'serif'],
                        sans: ['"Inter"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                        mono: ['"JetBrains Mono"', 'ui-monospace', 'SFMono-Regular', 'monospace'],
                    },
                    boxShadow: {
                        card: '0 1px 2px rgba(30,24,18,0.04), 0 1px 12px rgba(30,24,18,0.05)',
                        pop: '0 8px 24px rgba(30,24,18,0.12)',
                    },
                }
            }
        }
    </script>

    {{-- Alpine.js powers the sidebar collapse, dropdowns, and mobile drawer without a build step --}}
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        [x-cloak] { display: none !important; }

        html, body { font-family: 'Inter', ui-sans-serif, system-ui, sans-serif; }

        /* Punch-ticket rail: the signature motif for nav items — a perforated stub
           with a hole that fills solid when the section is active. Ties the chrome
           back to an actual restaurant order ticket without being literal about it. */
        .ticket-hole {
            width: 7px;
            height: 7px;
            border-radius: 9999px;
            border: 1.5px solid rgba(247,244,238,0.35);
            transition: all .15s ease;
            flex-shrink: 0;
        }
        .nav-link.is-active .ticket-hole {
            background-color: #D9A441;
            border-color: #D9A441;
            box-shadow: 0 0 0 3px rgba(217,164,65,0.18);
        }
        .nav-link:hover .ticket-hole { border-color: rgba(247,244,238,0.7); }

        .nav-divider {
            border-top: 1px dashed rgba(247,244,238,0.14);
        }

        /* Slim, warm-toned scrollbars so the sidebar and tables don't fall back to
           the default OS chrome, which reads jarring against the ink/cream palette. */
        .scroll-thin::-webkit-scrollbar { width: 6px; height: 6px; }
        .scroll-thin::-webkit-scrollbar-track { background: transparent; }
        .scroll-thin::-webkit-scrollbar-thumb { background: rgba(0,0,0,0.15); border-radius: 9999px; }
        .scroll-thin.on-dark::-webkit-scrollbar-thumb { background: rgba(247,244,238,0.18); }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { animation-duration: 0.001ms !important; transition-duration: 0.001ms !important; }
        }
    </style>

    @stack('styles')
</head>
<body
    x-data="{
        sidebarOpen: window.innerWidth >= 1024,
        mobileDrawer: false,
        sidebarCollapsed: false
    }"
    class="h-full bg-cream text-ink-700 antialiased"
>
    <div class="flex h-full min-h-screen">

        @include('admin.partials.sidebar')

        {{-- Mobile drawer scrim --}}
        <div
            x-show="mobileDrawer"
            x-cloak
            x-transition.opacity
            @click="mobileDrawer = false"
            class="fixed inset-0 z-30 bg-ink-900/50 lg:hidden"
        ></div>

        <div
            class="flex min-h-screen w-full flex-1 flex-col transition-[margin] duration-200"
            :class="sidebarCollapsed ? 'lg:ml-20' : 'lg:ml-72'"
        >
            @include('admin.partials.header')

            <main class="flex-1 px-4 py-6 sm:px-6 lg:px-8">
                {{-- Page heading slot: keeps the Fraunces display treatment consistent
                     across every screen without each view re-declaring the markup. --}}
                @hasSection('page-heading')
                    <div class="mb-6">
                        <h1 class="font-display text-2xl font-semibold tracking-tight text-ink-800 sm:text-3xl">
                            @yield('page-heading')
                        </h1>
                        @hasSection('page-subheading')
                            <p class="mt-1 text-sm text-ink-400">@yield('page-subheading')</p>
                        @endif
                    </div>
                @endif

                {{-- Flash messages: one consistent toast-style banner for every action --}}
                @if (session('success'))
                    <div class="mb-6 flex items-start gap-3 rounded-xl border border-sage-100 bg-sage-50 px-4 py-3 text-sm text-sage-600" role="status">
                        <svg class="mt-0.5 h-4 w-4 flex-shrink-0" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M16.7 5.3a1 1 0 010 1.4l-7.4 7.4a1 1 0 01-1.4 0L3.3 9.5a1 1 0 111.4-1.4l3.9 3.9 6.7-6.7a1 1 0 011.4 0z" clip-rule="evenodd"/></svg>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif
                @if (session('error'))
                    <div class="mb-6 flex items-start gap-3 rounded-xl border border-paprika-100 bg-paprika-50 px-4 py-3 text-sm text-paprika-700" role="alert">
                        <svg class="mt-0.5 h-4 w-4 flex-shrink-0" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M18 10A8 8 0 11 2 10a8 8 0 0116 0zM9 5a1 1 0 112 0v5a1 1 0 11-2 0V5zm1 9a1.2 1.2 0 100-2.4 1.2 1.2 0 000 2.4z" clip-rule="evenodd"/></svg>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                @yield('content')
            </main>

            @include('admin.partials.footer')
        </div>
    </div>

    @stack('scripts')
</body>
</html>
