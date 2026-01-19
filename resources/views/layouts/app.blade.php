{{-- resources/views/layouts/app.blade.php --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', config('app.name', 'ChyZa'))</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"
          referrerpolicy="no-referrer" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- If Tailwind is already compiled by Vite, REMOVE CDN --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: { extend: { borderRadius: { xl2: '1.25rem' } } }
        }
    </script>

    <style>
        :root {
            --ink: #0B0B0F;
            --muted: #6B7280;
            --paper: #FFFFFF;
            --line: rgba(15, 23, 42, .10);
            --brand: #8B5CF6;
            --brand-2: #60A5FA;
            --brand-3: #F5D0FE;
            --brand-4: #C7D2FE;
            --glass: rgba(255, 255, 255, .72);
        }
        .dark {
            color-scheme: dark;
            --ink: #F8FAFC;
            --muted: #94A3B8;
            --paper: #020617;
            --line: rgba(148, 163, 184, .18);
            --glass: rgba(2, 6, 23, .52);
        }
        .hero-wash {
            background:
                radial-gradient(900px 420px at 50% 18%, rgba(139, 92, 246, .18), transparent 60%),
                radial-gradient(720px 360px at 32% 18%, rgba(96, 165, 250, .14), transparent 60%),
                radial-gradient(760px 420px at 70% 18%, rgba(245, 208, 254, .22), transparent 60%),
                linear-gradient(var(--paper), var(--paper));
        }
        .gridlines {
            background-image:
                linear-gradient(to right, rgba(15, 23, 42, .05) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(15, 23, 42, .05) 1px, transparent 1px);
            background-size: 80px 80px;
            mask-image: radial-gradient(1100px 620px at 50% 35%, black 55%, transparent 78%);
            -webkit-mask-image: radial-gradient(1100px 620px at 50% 35%, black 55%, transparent 78%);
            opacity: .55;
        }
        .frost {
            background: var(--glass);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: none;
        }
        .card {
            border: 1px solid var(--line);
            background: rgba(255, 255, 255, .72);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            box-shadow: 0 18px 50px rgba(0, 0, 0, .10);
        }
        .dark .card {
            background: rgba(2, 6, 23, .45);
            box-shadow: 0 18px 50px rgba(0, 0, 0, .35);
        }
        .navlink {
            border-radius: 9999px;
            padding: .55rem 1rem;
            font-weight: 600;
            font-size: .875rem;
            transition: .2s;
            color: color-mix(in srgb, var(--ink) 80%, transparent);
        }
        .navlink:hover {
            background: linear-gradient(135deg, rgba(139, 92, 246, .22), rgba(96, 165, 250, .18));
            box-shadow: inset 0 0 0 1px rgba(139, 92, 246, .20);
            color: var(--ink);
        }
        .dark .navlink:hover {
            background: rgba(255, 255, 255, .08);
            color: #fff;
            box-shadow: inset 0 0 0 1px rgba(255, 255, 255, .12);
        }
    </style>

    @yield('head')
</head>

<body class="font-sans antialiased bg-[color:var(--paper)] text-[color:var(--ink)]">
<div class="min-h-screen relative hero-wash overflow-hidden">
    <div class="pointer-events-none absolute inset-0 gridlines"></div>

    {{-- FULL-WIDTH FIXED NAVBAR --}}
    <header class="fixed top-0 left-0 right-0 z-50">
        <div class="frost w-full">
            <div class="w-full px-4 sm:px-6 lg:px-10 py-3">
                <div class="flex items-center justify-between">

                    {{-- Brand --}}
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                        <div class="grid h-11 w-11 place-items-center rounded-2xl bg-[color:var(--brand)]/15">
                            <div class="grid h-9 w-9 place-items-center rounded-xl bg-[color:var(--brand)] text-white font-semibold">
                                {{ strtoupper(substr(config('app.name', 'C'), 0, 1)) }}
                            </div>
                        </div>
                        <div class="leading-tight">
                            <div class="text-lg sm:text-xl font-semibold tracking-tight">
                                {{ config('app.name', 'ChyZa') }}
                            </div>
                            <div class="text-xs text-black/45 dark:text-white/45 -mt-0.5">
                                @yield('subtitle', 'Inventory Management')
                            </div>
                        </div>
                    </a>

                    {{-- Center nav --}}
                    <nav class="hidden md:flex items-center gap-2">
                        <a href="{{ route('dashboard') }}" class="navlink">Dashboard</a>
                        <a href="{{ route('categories.index') }}" class="navlink">Categories</a>
                        <a href="{{ route('items.index') }}" class="navlink">Items</a>
                        <a href="{{ route('suppliers.index') }}" class="navlink">Suppliers</a>
                        <a href="{{ route('customers.index') }}" class="navlink">Customers</a>
                        <a href="{{ route('purchases.index') }}" class="navlink">Purchase</a>
                        <a href="{{ route('sales.index') }}" class="navlink">Sales</a>
                        <a href="{{ route('stocks.index') }}" class="navlink">Stock</a>
                        <a href="{{ route('reports.stock') }}" class="navlink">Reports</a>
                    </nav>

                    {{-- Right --}}
                    <div class="flex items-center gap-3">
                        <button id="themeToggle"
                                class="inline-flex h-11 w-11 items-center justify-center rounded-full hover:bg-white/90 dark:hover:bg-slate-950/60 transition"
                                aria-label="Toggle dark mode">
                            <i class="fa-solid fa-moon"></i>
                        </button>

                        @auth
                            <div class="relative">
                                <button id="profileBtn"
                                        class="inline-flex items-center gap-3 rounded-full px-3 py-2 text-sm font-semibold hover:bg-white/90 dark:hover:bg-slate-950/60 transition">
                                    <span class="grid h-9 w-9 place-items-center rounded-full bg-black/10 dark:bg-white/10 font-bold">
                                        {{ strtoupper(substr(Auth::user()->name ?? 'U', 0, 1)) }}
                                    </span>
                                    <span class="hidden sm:block max-w-[140px] truncate">
                                        {{ Auth::user()->name ?? 'User' }}
                                    </span>
                                    <i class="fa-solid fa-chevron-down text-xs opacity-70"></i>
                                </button>

                                <div id="profileMenu" class="hidden absolute right-0 mt-3 w-60 card rounded-2xl p-2">
                                    <a href="{{ route('profile.edit') }}"
                                       class="block rounded-xl px-3 py-2 text-sm hover:bg-black/5 dark:hover:bg-white/10">
                                        Edit Profile
                                    </a>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit"
                                                class="w-full text-left rounded-xl px-3 py-2 text-sm hover:bg-black/5 dark:hover:bg-white/10">
                                            Log out
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endauth

                        @guest
                            <a href="{{ route('login') }}"
                               class="hidden sm:inline text-sm text-black/70 dark:text-white/70 hover:text-black dark:hover:text-white">
                                Log in
                            </a>
                            <a href="{{ route('register') }}"
                               class="inline-flex items-center justify-center rounded-full px-6 py-3 text-sm font-semibold bg-black text-white dark:bg-white dark:text-black">
                                Sign Up
                            </a>
                        @endguest
                    </div>

                </div>
            </div>
        </div>
    </header>

    {{-- OPTIONAL BOXED HEADER --}}
    @if (View::hasSection('header'))
        <section class="relative z-10 w-full px-4 sm:px-6 lg:px-10 pt-2">
            <div class="card rounded-[2rem] p-6 sm:p-7">
                @yield('header')
            </div>
        </section>
    @endif

    {{-- PAGE CONTENT --}}
    @php($boxed = $boxed ?? false)
    <main class="relative z-10 pt-24 pb-8 px-4 sm:px-6 lg:px-10 {{ $boxed ? 'mx-auto max-w-[1400px]' : 'w-full' }}">
        @yield('content')
    </main>
</div>

<script>
    (() => {
        const saved = localStorage.getItem('theme');
        const prefersDark = matchMedia('(prefers-color-scheme: dark)').matches;
        document.documentElement.classList.toggle('dark', saved ? saved === 'dark' : prefersDark);
    })();

    document.getElementById('themeToggle')?.addEventListener('click', () => {
        const isDark = document.documentElement.classList.toggle('dark');
        localStorage.setItem('theme', isDark ? 'dark' : 'light');
    });

    const btn = document.getElementById('profileBtn');
    const menu = document.getElementById('profileMenu');
    btn?.addEventListener('click', () => menu?.classList.toggle('hidden'));
    document.addEventListener('click', e => {
        if (menu && btn && !menu.contains(e.target) && !btn.contains(e.target)) {
            menu.classList.add('hidden');
        }
    });
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') menu?.classList.add('hidden');
    });
</script>

@yield('scripts')
</body>
</html>
