<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Nada Merdu Studio') — Nada Merdu</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                        mono: ['"JetBrains Mono"', 'ui-monospace', 'SFMono-Regular', 'monospace'],
                    },
                },
            },
        };
    </script>
    <style>
        body {
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
        @media print {
            .no-print, aside, header {
                display: none !important;
            }
            .print-main {
                padding-left: 0 !important;
            }
            body {
                background: #ffffff !important;
            }
        }
    </style>
</head>
<body class="bg-[#FAFAFA] text-zinc-900 font-sans min-h-screen">
    <div class="min-h-screen flex flex-col lg:flex-row">
        {{-- Mobile Header --}}
        <header class="lg:hidden sticky top-0 z-30 bg-white/90 backdrop-blur border-b border-zinc-200 px-4 h-14 flex items-center justify-between">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5">
                <span class="w-8 h-8 rounded-lg bg-zinc-900 text-white flex items-center justify-center shadow-sm">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M9 18V5l12-2v13"/>
                        <circle cx="6" cy="18" r="3"/>
                        <circle cx="18" cy="16" r="3"/>
                    </svg>
                </span>
                <span class="font-semibold text-sm tracking-tight text-zinc-900">Nada Merdu</span>
            </a>
            <button type="button"
                    onclick="document.getElementById('mobile-nav').classList.toggle('hidden')"
                    class="inline-flex items-center justify-center w-9 h-9 rounded-lg border border-zinc-200 text-zinc-600 hover:bg-zinc-50 hover:text-zinc-900 transition"
                    aria-label="Buka navigasi">
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="4" y1="7" x2="20" y2="7"/>
                    <line x1="4" y1="12" x2="20" y2="12"/>
                    <line x1="4" y1="17" x2="20" y2="17"/>
                </svg>
            </button>
        </header>

        {{-- Mobile Drawer Nav --}}
        <div id="mobile-nav" class="hidden lg:hidden no-print bg-white border-b border-zinc-200 px-4 py-3 space-y-1">
            <a href="{{ route('dashboard') }}"
               class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('dashboard') ? 'bg-zinc-900 text-white' : 'text-zinc-600 hover:bg-zinc-100 hover:text-zinc-900' }}">
                Dashboard
            </a>
            <a href="{{ route('bookings.index') }}"
               class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('bookings.*') ? 'bg-zinc-900 text-white' : 'text-zinc-600 hover:bg-zinc-100 hover:text-zinc-900' }}">
                Booking Studio
            </a>
            <a href="{{ route('rooms.index') }}"
               class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('rooms.*') ? 'bg-zinc-900 text-white' : 'text-zinc-600 hover:bg-zinc-100 hover:text-zinc-900' }}">
                Ruangan Studio
            </a>
            <a href="{{ route('instruments.index') }}"
               class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('instruments.*') ? 'bg-zinc-900 text-white' : 'text-zinc-600 hover:bg-zinc-100 hover:text-zinc-900' }}">
                Alat Musik
            </a>
            <a href="{{ route('reports.index') }}"
               class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('reports.*') ? 'bg-zinc-900 text-white' : 'text-zinc-600 hover:bg-zinc-100 hover:text-zinc-900' }}">
                Laporan
            </a>
            @auth
                <div class="pt-2 mt-2 border-t border-zinc-100 flex items-center justify-between px-3 py-1">
                    <div class="text-xs">
                        <div class="font-semibold text-zinc-900">{{ auth()->user()->name }}</div>
                        <div class="text-zinc-500 capitalize">{{ auth()->user()->role }}</div>
                    </div>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="text-xs font-medium text-rose-600 hover:underline">Keluar</button>
                    </form>
                </div>
            @endauth
        </div>

        {{-- Desktop Sidebar --}}
        <aside class="hidden lg:flex lg:flex-col lg:w-64 lg:fixed lg:inset-y-0 bg-white border-r border-zinc-200/90">
            <div class="h-16 px-5 flex items-center border-b border-zinc-100">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 group">
                    <span class="w-9 h-9 rounded-xl bg-zinc-900 text-white flex items-center justify-center shadow-sm group-hover:bg-zinc-800 transition">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M9 18V5l12-2v13"/>
                            <circle cx="6" cy="18" r="3"/>
                            <circle cx="18" cy="16" r="3"/>
                        </svg>
                    </span>
                    <div class="leading-tight">
                        <div class="text-sm font-bold tracking-tight text-zinc-900">Nada Merdu</div>
                        <div class="text-[11px] text-zinc-500 font-medium">Studio Dashboard</div>
                    </div>
                </a>
            </div>

            <nav class="flex-1 px-3 py-5 space-y-6 overflow-y-auto">
                <div>
                    <p class="px-3 mb-2 text-[11px] font-semibold uppercase tracking-wider text-zinc-400">
                        Menu Utama
                    </p>
                    <div class="space-y-1">
                        <a href="{{ route('dashboard') }}"
                           class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('dashboard') ? 'bg-zinc-100 text-zinc-900 font-semibold' : 'text-zinc-600 hover:bg-zinc-50 hover:text-zinc-900' }}">
                            <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('dashboard') ? 'text-zinc-900' : 'text-zinc-400' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="3" width="7" height="7" rx="1"/>
                                <rect x="14" y="3" width="7" height="7" rx="1"/>
                                <rect x="14" y="14" width="7" height="7" rx="1"/>
                                <rect x="3" y="14" width="7" height="7" rx="1"/>
                            </svg>
                            <span>Dashboard</span>
                        </a>
                        <a href="{{ route('bookings.index') }}"
                           class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('bookings.*') ? 'bg-zinc-100 text-zinc-900 font-semibold' : 'text-zinc-600 hover:bg-zinc-50 hover:text-zinc-900' }}">
                            <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('bookings.*') ? 'text-zinc-900' : 'text-zinc-400' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="4" width="18" height="18" rx="2"/>
                                <line x1="16" y1="2" x2="16" y2="6"/>
                                <line x1="8" y1="2" x2="8" y2="6"/>
                                <line x1="3" y1="10" x2="21" y2="10"/>
                            </svg>
                            <span>Booking Studio</span>
                        </a>
                        <a href="{{ route('rooms.index') }}"
                           class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('rooms.*') ? 'bg-zinc-100 text-zinc-900 font-semibold' : 'text-zinc-600 hover:bg-zinc-50 hover:text-zinc-900' }}">
                            <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('rooms.*') ? 'text-zinc-900' : 'text-zinc-400' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
                                <polyline points="9 22 9 12 15 12 15 22"/>
                            </svg>
                            <span>Ruangan Studio</span>
                        </a>
                        <a href="{{ route('instruments.index') }}"
                           class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('instruments.*') ? 'bg-zinc-100 text-zinc-900 font-semibold' : 'text-zinc-600 hover:bg-zinc-50 hover:text-zinc-900' }}">
                            <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('instruments.*') ? 'text-zinc-900' : 'text-zinc-400' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M9 18V5l12-2v13"/>
                                <circle cx="6" cy="18" r="3"/>
                                <circle cx="18" cy="16" r="3"/>
                            </svg>
                            <span>Alat Musik</span>
                        </a>
                        <a href="{{ route('reports.index') }}"
                           class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('reports.*') ? 'bg-zinc-100 text-zinc-900 font-semibold' : 'text-zinc-600 hover:bg-zinc-50 hover:text-zinc-900' }}">
                            <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('reports.*') ? 'text-zinc-900' : 'text-zinc-400' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="18" y1="20" x2="18" y2="10"/>
                                <line x1="12" y1="20" x2="12" y2="4"/>
                                <line x1="6" y1="20" x2="6" y2="14"/>
                            </svg>
                            <span>Laporan</span>
                        </a>
                    </div>
                </div>

                <div>
                    <p class="px-3 mb-2 text-[11px] font-semibold uppercase tracking-wider text-zinc-400">
                        Aksi Cepat
                    </p>
                    <div class="space-y-1">
                        <a href="{{ route('bookings.create') }}"
                           class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium text-zinc-600 hover:bg-zinc-50 hover:text-zinc-900 transition">
                            <svg class="w-4 h-4 shrink-0 text-zinc-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="12" y1="5" x2="12" y2="19"/>
                                <line x1="5" y1="12" x2="19" y2="12"/>
                            </svg>
                            <span>Booking Baru</span>
                        </a>
                    </div>
                </div>
            </nav>

            @auth
                <div class="px-4 py-3.5 border-t border-zinc-100">
                    <div class="flex items-center justify-between gap-2">
                        <div class="flex items-center gap-2.5 min-w-0">
                            @if (auth()->user()->avatar)
                                <img src="{{ auth()->user()->avatar }}" alt="{{ auth()->user()->name }}" class="w-8 h-8 rounded-full object-cover border border-zinc-200 shrink-0">
                            @else
                                <span class="w-8 h-8 rounded-full bg-zinc-100 border border-zinc-200 text-zinc-700 text-xs font-semibold flex items-center justify-center shrink-0">
                                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                </span>
                            @endif
                            <div class="min-w-0 leading-tight">
                                <p class="text-xs font-semibold text-zinc-900 truncate">{{ auth()->user()->name }}</p>
                                <p class="text-[11px] text-zinc-500 capitalize">{{ auth()->user()->role }}</p>
                            </div>
                        </div>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" title="Keluar" class="p-1.5 rounded-md text-zinc-400 hover:text-rose-600 hover:bg-rose-50 transition">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                                    <polyline points="16 17 21 12 16 7"/>
                                    <line x1="21" y1="12" x2="9" y2="12"/>
                                </svg>
                            </button>
                        </form>
                    </div>
                </div>
            @endauth
        </aside>

        {{-- Main Area --}}
        <div class="print-main flex-1 lg:pl-64 flex flex-col min-w-0">
            {{-- Top Bar --}}
            <div class="no-print hidden lg:flex items-center justify-between h-16 px-8 bg-white/80 backdrop-blur border-b border-zinc-200/80 sticky top-0 z-20">
                <div class="flex items-center gap-2 text-sm">
                    <span class="text-zinc-400">Nada Merdu</span>
                    <svg class="w-3.5 h-3.5 text-zinc-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="9 18 15 12 9 6"/>
                    </svg>
                    <span class="font-medium text-zinc-800">@yield('title', 'Dashboard')</span>
                </div>
                <div class="text-xs font-medium text-zinc-500">
                    {{ now()->translatedFormat('l, d F Y') }}
                </div>
            </div>

            {{-- Page Content --}}
            <main class="flex-1 w-full max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-6 lg:py-8">
                @if (session('success'))
                    <div class="mb-6 flex items-start gap-3 rounded-xl bg-emerald-50 border border-emerald-200/80 px-4 py-3 text-emerald-800 text-sm">
                        <svg class="w-4 h-4 mt-0.5 shrink-0 text-emerald-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                            <polyline points="22 4 12 14.01 9 11.01"/>
                        </svg>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-6 flex items-start gap-3 rounded-xl bg-rose-50 border border-rose-200/80 px-4 py-3.5 text-rose-800 text-sm">
                        <svg class="w-4 h-4 mt-0.5 shrink-0 text-rose-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"/>
                            <line x1="12" y1="8" x2="12" y2="12"/>
                            <line x1="12" y1="16" x2="12.01" y2="16"/>
                        </svg>
                        <div>
                            <p class="font-semibold text-rose-900 mb-1">Periksa kembali input berikut:</p>
                            <ul class="list-disc list-inside space-y-0.5 text-rose-700">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>