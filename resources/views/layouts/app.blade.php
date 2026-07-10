<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'ISP Retail Billing') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=space-grotesk:400,500,600,700|space-mono:400,700&display=swap" rel="stylesheet" />

    {{-- Tailwind via CDN (dev only — ganti ke npm run build untuk production) --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Space Grotesk', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                    },
                },
            },
        };
    </script>

    {{-- Alpine.js (dibutuhkan untuk x-data / x-show di layout & sidebar) --}}
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        :root {
            --ink: #0E0E10;
            --paper: #F5F5F1;
            --surface: #FFFFFF;
            --line: #0E0E10;
            --signal: #2F6FED;
            --signal-ink: #0E1B3D;
            --good: #16A34A;
            --warn: #F5A623;
            --shadow-sm: 3px 3px 0 0 var(--ink);
            --shadow-md: 5px 5px 0 0 var(--ink);
        }
        body { font-family: 'Space Grotesk', ui-sans-serif, system-ui, sans-serif; background: var(--paper); }
        .font-mono-tech { font-family: 'Space Mono', ui-monospace, monospace; }
        .hard-shadow-sm { box-shadow: var(--shadow-sm); }
        .hard-shadow-md { box-shadow: var(--shadow-md); }
        .nav-scroll::-webkit-scrollbar { width: 6px; }
        .nav-scroll::-webkit-scrollbar-thumb { background: #D8D8D2; border-radius: 0; }
        .nav-scroll::-webkit-scrollbar-track { background: transparent; }
        [x-cloak] { display: none !important; }
        .pulse-dot { position: relative; }
        .pulse-dot::after {
            content: '';
            position: absolute; inset: 0; border-radius: 9999px;
            background: var(--good); opacity: .6;
            animation: pulse-ring 1.8s cubic-bezier(0.4,0,0.6,1) infinite;
        }
        @keyframes pulse-ring {
            0% { transform: scale(1); opacity: .6; }
            100% { transform: scale(2.4); opacity: 0; }
        }
        @media (prefers-reduced-motion: reduce) {
            .pulse-dot::after { animation: none; }
        }
    </style>
</head>
<body class="antialiased text-[15px] text-[var(--ink)]" x-data="{ sidebarOpen: false }">

    <div class="min-h-screen lg:flex">

        {{-- Mobile overlay --}}
        <div
            x-show="sidebarOpen"
            x-cloak
            x-transition:enter="transition-opacity ease-out duration-200"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition-opacity ease-in duration-150"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            @click="sidebarOpen = false"
            class="fixed inset-0 z-30 bg-[var(--ink)]/50 lg:hidden"
        ></div>

        {{-- Sidebar --}}
        <aside
            class="fixed inset-y-0 left-0 z-40 w-72 max-w-[85vw] bg-[var(--surface)] border-r-2 border-[var(--line)] transition-transform duration-200 ease-out lg:static lg:z-auto lg:translate-x-0 lg:w-64 lg:shrink-0"
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
        >
            <div class="h-full flex flex-col">
                @include('layouts.navigation')
            </div>
        </aside>

        {{-- Main column --}}
        <div class="flex-1 min-w-0 flex flex-col">

            <header class="sticky top-0 z-20 bg-[var(--surface)] border-b-2 border-[var(--line)]">
                <div class="flex items-center justify-between gap-3 px-4 sm:px-6 py-3">

                    <div class="flex items-center gap-3 min-w-0">
                        <button
                            @click="sidebarOpen = true"
                            class="lg:hidden shrink-0 w-9 h-9 flex items-center justify-center border-2 border-[var(--line)] bg-[var(--surface)] hover:bg-[var(--paper)] active:hard-shadow-sm active:translate-x-[-1px] active:translate-y-[-1px] transition"
                            aria-label="Buka menu"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                            </svg>
                        </button>

                        <div class="min-w-0">
                            <div class="hidden sm:flex items-center gap-1.5 font-mono-tech text-[11px] uppercase tracking-wider text-[var(--ink)]/40 mb-0.5">
                                <span class="w-1.5 h-1.5 rounded-full bg-[var(--good)] pulse-dot"></span>
                                <span>Sistem Aktif</span>
                            </div>
                            <div class="min-w-0 truncate font-semibold text-base sm:text-lg leading-tight">
                                {{ $header ?? '' }}
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center gap-2 sm:gap-3 text-sm shrink-0">
                        <div class="hidden sm:flex items-center gap-2.5 pr-3 border-r-2 border-[var(--line)]/15">
                            <div class="w-8 h-8 shrink-0 border-2 border-[var(--line)] bg-[var(--signal)] text-white flex items-center justify-center font-mono-tech text-xs font-bold">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </div>
                            <div class="flex flex-col leading-tight">
                                <span class="text-gray-900 font-medium truncate max-w-[140px]">{{ Auth::user()->name }}</span>
                                <span class="font-mono-tech text-[10px] uppercase tracking-wide text-gray-400 truncate max-w-[140px]">
                                    {{ Auth::user()->roles->pluck('name')->join(', ') ?: '-' }}
                                </span>
                            </div>
                        </div>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button
                                type="submit"
                                class="w-9 h-9 flex items-center justify-center border-2 border-[var(--line)] text-gray-600 hover:text-[var(--ink)] hover:bg-[var(--paper)] active:hard-shadow-sm active:translate-x-[-1px] active:translate-y-[-1px] transition"
                                aria-label="Keluar"
                                title="Keluar"
                            >
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4.5 w-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                </svg>
                            </button>
                        </form>
                    </div>
                </div>
            </header>

            <main class="flex-1 min-w-0">
                <div class="px-4 sm:px-6 lg:px-8 py-6 max-w-[1600px] mx-auto w-full">
                    {{ $slot }}
                </div>
            </main>
        </div>
    </div>
</body>
</html>