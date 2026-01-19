{{-- resources/views/auth/register.blade.php --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Register - {{ config('app.name', 'ChyZa') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        :root {
            --ink: #0B0B0F;
            --paper: #FFFFFF;
            --muted: #475569;
            --line: rgba(15, 23, 42, .12);
            --glass: rgba(255, 255, 255, .82);
            --glass-2: rgba(255, 255, 255, .62);

            --brand: #8B5CF6;
            --brand2: #60A5FA;
            --brand3: #F5D0FE;
            --brand4: #C7D2FE;
        }

        .dark {
            color-scheme: dark;
            --ink: #F8FAFC;
            --paper: #020617;
            --muted: #A3B3C7;
            --line: rgba(148, 163, 184, .18);
            --glass: rgba(2, 6, 23, .60);
            --glass-2: rgba(2, 6, 23, .42);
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
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border: 1px solid var(--line);
        }

        .card {
            border: 1px solid var(--line);
            background: var(--glass);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            box-shadow: 0 18px 55px rgba(0, 0, 0, .10);
        }

        .dark .card {
            box-shadow: 0 18px 55px rgba(0, 0, 0, .35);
        }

        /* Art panel (replaces image) */
        .art {
            border-radius: 2rem;
            overflow: hidden;
            border: 1px solid var(--line);
            background:
                radial-gradient(900px 380px at 30% 20%, rgba(139, 92, 246, .28), transparent 55%),
                radial-gradient(900px 420px at 70% 35%, rgba(96, 165, 250, .20), transparent 60%),
                radial-gradient(850px 360px at 50% 80%, rgba(245, 208, 254, .25), transparent 55%),
                linear-gradient(var(--glass-2), var(--glass-2));
            box-shadow: 0 30px 90px rgba(0, 0, 0, .14);
            position: relative;
            isolation: isolate;
        }

        .art::before {
            content: "";
            position: absolute;
            inset: 0;
            background:
                linear-gradient(to bottom, rgba(0, 0, 0, .06), transparent 55%),
                radial-gradient(800px 300px at 50% 50%, rgba(255, 255, 255, .55), transparent 65%);
            mix-blend-mode: overlay;
            pointer-events: none;
        }

        .dark .art::before {
            background:
                linear-gradient(to bottom, rgba(0, 0, 0, .25), transparent 55%),
                radial-gradient(900px 320px at 45% 55%, rgba(255, 255, 255, .12), transparent 65%);
            mix-blend-mode: normal;
            opacity: .9;
        }

        .input {
            width: 100%;
            border-radius: 1.1rem;
            padding: .85rem 1rem;
            border: 1px solid var(--line);
            background: rgba(255, 255, 255, .92);
            color: var(--ink);
            outline: none;
        }

        .dark .input {
            background: rgba(2, 6, 23, .55);
            color: var(--ink);
        }

        .input::placeholder {
            color: rgba(71, 85, 105, .8);
        }

        .dark .input::placeholder {
            color: rgba(163, 179, 199, .7);
        }

        .input:focus {
            box-shadow: 0 0 0 4px rgba(139, 92, 246, .18);
            border-color: rgba(139, 92, 246, .40);
        }

        .btn-primary {
            border-radius: 9999px;
            padding: .85rem 1.25rem;
            font-weight: 800;
            color: #fff;
            background: linear-gradient(135deg, rgba(139, 92, 246, .96), rgba(96, 165, 250, .94));
            box-shadow: 0 18px 35px rgba(0, 0, 0, .12);
            transition: transform .2s ease, filter .2s ease;
            white-space: nowrap;
        }

        .btn-primary:hover {
            filter: brightness(1.03);
            transform: translateY(-1px);
        }

        .btn-primary:active {
            transform: translateY(0);
        }

        .subtle {
            color: var(--muted);
        }

        .iconbtn {
            border: 1px solid var(--line);
            background: rgba(255, 255, 255, .70);
        }

        .dark .iconbtn {
            background: rgba(2, 6, 23, .40);
        }
    </style>
</head>

<body class="font-sans antialiased text-[color:var(--ink)] bg-[color:var(--paper)]">
    <div class="min-h-screen hero-wash relative overflow-hidden">
        <div
            class="pointer-events-none absolute -bottom-24 -left-24 h-80 w-80 rounded-[3rem] bg-[color:var(--brand4)]/35">
        </div>
        <div
            class="pointer-events-none absolute -bottom-28 -right-24 h-96 w-96 rounded-[3.2rem] bg-[color:var(--brand3)]/30">
        </div>
        <div class="pointer-events-none absolute inset-0 gridlines"></div>

        {{-- top bar --}}
        <div class="relative z-10 mx-auto max-w-[1200px] px-4 sm:px-6 lg:px-8 pt-6">
            <div class="frost flex items-center justify-between rounded-[999px] px-4 sm:px-6 py-3">
                <a href="{{ url('/') }}" class="flex items-center gap-3">
                    <div class="grid h-10 w-10 place-items-center rounded-2xl bg-[color:var(--brand)]/15">
                        <div
                            class="grid h-8 w-8 place-items-center rounded-xl bg-[color:var(--brand)] text-white font-bold">
                            {{ strtoupper(substr(config('app.name', 'C'), 0, 1)) }}
                        </div>
                    </div>
                    <div class="leading-tight">
                        <div class="text-base sm:text-lg font-semibold tracking-tight">{{ config('app.name', 'ChyZa') }}
                        </div>
                        <div class="text-xs ">Register</div>
                    </div>
                </a>

                {{-- Lucide Sun / Moon --}}
                <button type="button" id="themeToggle"
                    class="iconbtn inline-flex h-10 w-10 items-center justify-center rounded-[999px] hover:bg-white/90 dark:hover:bg-slate-950/55 transition"
                    aria-label="Toggle dark mode">
                    <svg class="h-5 w-5 " viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <!-- Sun -->
                        <g class="dark:hidden" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round">
                            <circle cx="12" cy="12" r="4"></circle>
                            <path
                                d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M18.07 4.93l-1.41 1.41">
                            </path>
                        </g>
                        <!-- Moon -->
                        <g class="hidden dark:block" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round">
                            <path d="M12 3a7.5 7.5 0 1 0 9 9 6.5 6.5 0 0 1-9-9z"></path>
                        </g>
                    </svg>
                </button>
            </div>
        </div>

        <main class="relative z-10 mx-auto max-w-[1200px] px-4 sm:px-6 lg:px-8 py-10">
            <div class="grid lg:grid-cols-12 gap-8 items-stretch">
                {{-- FORM LEFT --}}
                <section class="lg:col-span-5">
                    <div class="card rounded-[2rem] p-7 sm:p-10 h-full">
                        <h1 class="text-2xl font-bold">Create your account</h1>
                        <p class="mt-1 text-sm subtle">Register to start managing inventory.</p>

                        @if ($errors->any())
                            <div
                                class="mt-5 rounded-2xl bg-rose-500/10 ring-1 ring-rose-500/20 px-4 py-3 text-rose-800 dark:text-rose-200">
                                <ul class="list-disc ml-5">
                                    @foreach ($errors->all() as $e)
                                        <li>{{ $e }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('register') }}" class="mt-7 space-y-4">
                            @csrf

                            <div>
                                <label class="text-sm font-semibold">Name</label>
                                <input class="input mt-1" type="text" name="name" value="{{ old('name') }}"
                                    required autofocus autocomplete="name" />
                            </div>

                            <div>
                                <label class="text-sm font-semibold">Email</label>
                                <input class="input mt-1" type="email" name="email" value="{{ old('email') }}"
                                    required autocomplete="username" />
                            </div>

                            <div>
                                <label class="text-sm font-semibold">Password</label>
                                <input class="input mt-1" type="password" name="password" required
                                    autocomplete="new-password" />
                            </div>

                            <div>
                                <label class="text-sm font-semibold">Confirm Password</label>
                                <input class="input mt-1" type="password" name="password_confirmation" required
                                    autocomplete="new-password" />
                            </div>

                            <div class="flex items-center justify-between pt-1">
                                <a href="{{ route('login') }}"
                                    class="text-sm  ">
                                    Already registered?
                                </a>
                                <button class="btn-primary" type="submit">Create account</button>
                            </div>
                        </form>
                    </div>

                    {{-- mobile art --}}
                    <div class="mt-6 lg:hidden art p-6">
                        <div class="relative z-10">
                            <div
                                class="inline-flex items-center rounded-[999px] bg-white/75 dark:bg-slate-400/ px-4 py-2 text-sm font-semibold border border-black/10 dark:border-white/10">
                                Join us
                            </div>
                            <p class="mt-4 text-3xl font-extrabold tracking-tight ">
                                Build your inventory flow
                            </p>
                            <p class="mt-2 text-sm  max-w-md">
                                Simple, clean, and fast — designed for daily work.
                            </p>
                        </div>
                    </div>
                </section>

                {{-- ART RIGHT --}}
                <section class="hidden lg:block lg:col-span-7">
                    <div class="art h-full min-h-[520px] p-10">
                        <div class="relative z-10 h-full flex flex-col justify-between">
                            <div
                                class="inline-flex w-fit items-center rounded-[999px] bg-white/75 dark:bg-slate-950/40 px-4 py-2 text-sm font-semibold border border-black/10 dark:border-white/10">
                                Join us
                            </div>

                            <div class="max-w-xl">
                                <p
                                    class="text-5xl font-extrabold tracking-tight bg-gradient-to-r from-violet-600 to-sky-500 bg-clip-text text-transparent">
                                    Inventory Management System
                                </p>

                                <p class="mt-4 text-base ">
                                    The main objective of the Inventory Management System is to ensure accurate tracking
                                    of inventory items, prevent stock discrepancies,
                                    and support timely decision-making through reliable data and reports.
                                </p>

                                <div class="mt-6 grid grid-cols-2 gap-3 max-w-md">
                                    <div
                                        class="rounded-2xl bg-white/70 dark:bg-slate-400/35 border border-black/10 dark:border-white/10 p-4">
                                        <p class="text-sm font-bold ">Fast setup</p>
                                        <p class="mt-1 text-sm ">Create accounts in seconds</p>
                                    </div>
                                    <div
                                        class="rounded-2xl bg-white/70 dark:bg-slate-400/35 border border-black/10 dark:border-white/10 p-4">
                                        <p class="text-sm font-bold ">Accurate tracking</p>
                                        <p class="mt-1 text-sm ">Track your inventory in real-time</p>
                                    </div>
                                </div>
                            </div>

                            <div class="text-xs ">
                                Tracking anywhere, anytime with our~Inventory Management System.
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </main>
    </div>

    <script>
        (function initTheme() {
            const saved = localStorage.getItem('theme');
            const prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
            const useDark = saved ? saved === 'dark' : prefersDark;
            document.documentElement.classList.toggle('dark', useDark);
        })();

        document.getElementById('themeToggle')?.addEventListener('click', () => {
            const isDark = document.documentElement.classList.toggle('dark');
            localStorage.setItem('theme', isDark ? 'dark' : 'light');
        });
    </script>
</body>

</html>
