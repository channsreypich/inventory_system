{{-- resources/views/welcome.blade.php --}}
@extends('layouts.guest')

@section('title', 'Welcome • ' . config('app.name'))

{{-- IMPORTANT: tell guest layout to render FULL width (no centered auth card) --}}
@section('layout', 'full')

@section('head')
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <style>
        .soft-card {
            border: 1px solid var(--line);
            background: rgba(255, 255, 255, .60);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
        }

        .dark .soft-card {
            border: 1px solid var(--d-line);
            background: rgba(2, 6, 23, .45);
        }

        .pill {
            border: 1px solid var(--line);
            background: rgba(255, 255, 255, .70);
        }

        .dark .pill {
            border: 1px solid var(--d-line);
            background: rgba(2, 6, 23, .45);
        }
    </style>
@endsection

@section('content')
    <main id="main-content" class="min-h-screen">

        {{-- ---------------------------------------------------- --}}
        {{-- HERO SECTION --}}
        {{-- ---------------------------------------------------- --}}
        <section class="relative bg-white dark:bg-gray-800 pt-32 pb-24 overflow-hidden border-b border-gray-100 dark:border-gray-700">
            <div class="container mx-auto px-6 max-w-7xl">
                <div class="flex flex-col lg:flex-row items-center lg:space-x-12">
                    {{-- Text Content --}}
                    <div class="lg:w-1/2 mb-12 lg:mb-0" data-aos="fade-right">
                        <span class="inline-block px-4 py-1 text-sm font-semibold text-primary bg-primary/10 rounded-full dark:bg-primary/20 dark:text-primary-300">
                            Our System
                        </span>

                        <h1 class="mt-4 text-5xl md:text-6xl font-extrabold tracking-tight leading-tight text-gray-900 dark:text-gray-50">
                            Empowering Growth Through <span class="text-primary">Technology.</span>
                        </h1>

                        <p class="mt-6 text-xl text-gray-600 dark:text-gray-400 max-w-lg">
                            <span class="font-semibold text-primary">Inventory Management System</span> is more than
                            just software; it's a commitment to helping businesses thrive in a complex world. Our platform
                            is designed to simplify inventory management, enhance accuracy, and drive operational excellence.
                        </p>

                        <div class="mt-8 flex space-x-4">
                            <a href="#mission"
                               class="px-10 py-4 text-xl font-semibold text-gray-900 dark:text-gray-50 bg-primary rounded-xl shadow-2xl  hover:bg-primary/90 transition duration-300 transform hover:scale-[1.03] hover:shadow-primary/50 ring-2 ring-primary/50">
                                Our Purpose
                            </a>
                        </div>
                    </div>

                    {{-- Image Content --}}
                    <div class="lg:w-1/2 w-full flex justify-center">
                        <div class="w-full max-w-md aspect-video bg-gray-200 dark:bg-gray-700 rounded-2xl shadow-2xl flex items-center justify-center overflow-hidden"
                             data-aos="zoom-in-left" data-aos-delay="300">
                            <img src="{{ asset('storage/profile/1.jpg') }}" alt="Inventory" class="object-cover w-full h-full">
                        </div>
                    </div>

                </div>
            </div>
        </section>

        {{-- ---------------------------------------------------- --}}
        {{-- MISSION & VISION SECTION --}}
        {{-- ---------------------------------------------------- --}}
        <section id="mission" class="py-24 bg-gray-100 dark:bg-gray-900">
            <div class="container mx-auto px-6 max-w-7xl">
                <div class="text-center mb-16" data-aos="fade-up">
                    <h2 class="text-4xl md:text-5xl font-extrabold text-gray-900 dark:text-gray-50">
                        The Core of <span class="text-primary">What We Do</span>
                    </h2>
                    <p class="mt-4 text-xl text-gray-600 dark:text-gray-400">
                        Our values define our approach and our commitment to our users.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 lg:gap-12 max-w-5xl mx-auto">
                    {{-- Mission Card --}}
                    <div class="p-6 sm:p-8 bg-white dark:bg-gray-900 rounded-2xl shadow-xl transition duration-300 hover:shadow-2xl border-l-4 border-indigo-500 max-w-lg mx-auto w-full"
                         data-aos="fade-up" data-aos-delay="100">
                        <div class="flex items-center space-x-4 mb-5">
                            <div class="text-3xl text-indigo-600 dark:text-indigo-400">
                                <i class="fa-solid fa-rocket"></i>
                            </div>
                            <h3 class="text-2xl font-extrabold tracking-tight text-gray-900 dark:text-white">Our Mission</h3>
                        </div>

                        <p class="text-lg text-gray-600 dark:text-gray-400 leading-relaxed border-b border-gray-200 dark:border-gray-700 pb-5">
                            For <span class="font-semibold text-indigo-600 dark:text-indigo-400">Inventory Management System</span>,
                            we strive to make business logic simple.
                            <br> Make inventory management effortless, accurate, and insightful for businesses of all sizes.
                        </p>

                        <div class="mt-5 space-y-3">
                            <div class="flex items-center text-gray-700 dark:text-gray-300">
                                <i class="fas fa-check-circle text-lg text-indigo-500 mr-3 flex-shrink-0"></i>
                                <span class="font-medium">Design a user-friendly interface</span>
                            </div>
                            <div class="flex items-center text-gray-700 dark:text-gray-300">
                                <i class="fa-solid fa-check-circle text-lg text-indigo-500 mr-3 flex-shrink-0"></i>
                                <span class="font-medium">Understand business needs to design database</span>
                            </div>
                        </div>
                    </div>

                    {{-- Vision Card --}}
                    <div class="p-6 sm:p-8 bg-white dark:bg-gray-900 rounded-2xl shadow-xl transition duration-300 hover:shadow-2xl border-l-4 border-green-500 max-w-lg mx-auto w-full"
                         data-aos="fade-up" data-aos-delay="400">
                        <div class="flex items-center space-x-4 mb-5">
                            <div class="text-3xl text-green-600 dark:text-green-400">
                                <i class="fas fa-eye"></i>
                            </div>
                            <h3 class="text-2xl font-extrabold tracking-tight text-gray-900 dark:text-white">Our Vision</h3>
                        </div>

                        <p class="text-lg text-gray-600 dark:text-gray-400 leading-relaxed border-b border-gray-200 dark:border-gray-700 pb-5">
                            Build a trusted inventory platform that empowers businesses to achieve control over their supply chain.
                            <br><span class="font-semibold text-green-600 dark:text-green-400">Main purpose</span> is submit assignment.
                        </p>

                        <div class="mt-5 space-y-3">
                            <div class="flex items-center text-gray-700 dark:text-gray-300">
                                <i class="fas fa-check-circle text-lg text-green-500 mr-3 flex-shrink-0"></i>
                                <span class="font-medium">Tracking inventory</span>
                            </div>
                            <div class="flex items-center text-gray-700 dark:text-gray-300">
                                <i class="fas fa-check-circle text-lg text-green-500 mr-3 flex-shrink-0"></i>
                                <span class="font-medium">Get reports</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-12 flex justify-center w-full" data-aos="fade-up" data-aos-delay="600">
                    <a href="#team"
                       class="px-10 py-4 text-xl font-semibold text-gray-900 dark:text-gray-50 bg-primary rounded-xl shadow-2xl hover:bg-primary/90 transition duration-300 transform hover:scale-[1.03] hover:shadow-primary/50 ring-2 ring-primary/50">
                        Meet The Team &rarr;
                    </a>
                </div>
            </div>
        </section>

        {{-- ---------------------------------------------------- --}}
        {{-- TEAM VALUES SECTION --}}
        {{-- ---------------------------------------------------- --}}
        <section id="team" class="py-24 bg-white dark:bg-gray-800">
            <div class="container mx-auto px-6 max-w-7xl">
                <div class="text-center mb-16" data-aos="fade-up">
                    <span class="text-xl font-semibold text-primary">Our People</span>
                    <h2 class="mt-2 text-4xl md:text-5xl font-extrabold text-gray-900 dark:text-gray-50">Meet the Innovators</h2>
                    <p class="mt-4 text-lg text-gray-600 dark:text-gray-400 max-w-3xl mx-auto">
                        We're a small team, clear roles, strong teamwork — building something useful.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 lg:gap-8 max-w-6xl mx-auto">
                    <div class="p-6 lg:p-8 bg-white dark:bg-gray-800 rounded-xl shadow-lg hover:shadow-xl transition duration-300 border-b-4 border-teal-500/80 text-center"
                         data-aos="zoom-in" data-aos-delay="100">
                        <div class="text-4xl text-teal-600 dark:text-teal-400 mb-4">
                            <i class="fa-solid fa-crosshairs"></i>
                        </div>
                        <h4 class="text-xl font-bold text-gray-900 dark:text-white mb-2 tracking-tight">Precision-Driven</h4>
                        <p class="text-base text-gray-600 dark:text-gray-400">
                            We commit to accurate data and reliable stock counts.
                        </p>
                    </div>

                    <div class="p-6 lg:p-8 bg-white dark:bg-gray-800 rounded-xl shadow-lg hover:shadow-xl transition duration-300 border-b-4 border-teal-500/80 text-center"
                         data-aos="zoom-in" data-aos-delay="300">
                        <div class="text-4xl text-teal-600 dark:text-teal-400 mb-4">
                            <i class="fa-solid fa-shield-halved"></i>
                        </div>
                        <h4 class="text-xl font-bold text-gray-900 dark:text-white mb-2 tracking-tight">Reliable</h4>
                        <p class="mt-2 text-base text-gray-600 dark:text-gray-400">
                            Stable experience for daily workflow — simple, consistent, dependable.
                        </p>
                    </div>

                    <div class="p-6 lg:p-8 bg-white dark:bg-gray-800 rounded-xl shadow-lg hover:shadow-xl transition duration-300 border-b-4 border-teal-500/80 text-center"
                         data-aos="zoom-in" data-aos-delay="500">
                        <div class="text-4xl text-teal-600 dark:text-teal-400 mb-4">
                            <i class="fa-solid fa-gauge-high"></i>
                        </div>
                        <h4 class="text-xl font-bold text-gray-900 dark:text-white mb-2 tracking-tight">Efficient</h4>
                        <p class="mt-2 text-base text-gray-600 dark:text-gray-400">
                            Fast workflow to save time and reduce mistakes.
                        </p>
                    </div>
                </div>

                <div class="mt-16 text-center" data-aos="fade-up" data-aos-delay="600">
                    <a href="#leadership"
                       class="inline-flex items-center px-8 py-3 text-lg font-medium text-gray-900 dark:text-gray-50 border-2 border-primary rounded-lg hover:bg-primary hover:text-white transition duration-300">
                        View Leadership
                        <i class="fas fa-arrow-right ml-2"></i>
                    </a>
                </div>
            </div>
        </section>

        {{-- ---------------------------------------------------- --}}
        {{-- LEADERSHIP SECTION --}}
        {{-- ---------------------------------------------------- --}}
        <section id="leadership" class="py-24 bg-gray-100 dark:bg-gray-900">
            <div class="container mx-auto px-6 max-w-7xl">
                <div class="text-center mb-16" data-aos="fade-up">
                    <h2 class="text-4xl md:text-5xl font-extrabold text-gray-900 dark:text-gray-50">
                        សមាគមចាយលុយមិនគិត
                    </h2>
                </div>

                {{-- Leader 1 --}}
                <div class="mb-20 grid grid-cols-1 lg:grid-cols-3 gap-10 lg:gap-16 bg-white dark:bg-gray-800 p-8 rounded-2xl shadow-xl"
                     data-aos="fade-right">
                    <div class="lg:col-span-1 flex flex-col items-center">
                        <div class="w-48 h-48 bg-gray-200 dark:bg-gray-700 rounded-full overflow-hidden mb-4 border-4 border-primary/50">
                            <img src="{{ asset('storage/profile/pich.jpg') }}" alt="Chann Sreypich" class="object-cover w-full h-full">
                        </div>
                        <h3 class="text-3xl font-bold text-gray-900 dark:text-gray-50">Chann Sreypich</h3>
                        <p class="text-xl font-medium text-primary">Chief Executive Officer & Founder</p>
                    </div>
                    <div class="lg:col-span-2">
                        <h4 class="text-2xl font-semibold mb-4 text-gray-900 dark:text-gray-50">Founder</h4>
                        <p class="text-gray-600 dark:text-gray-400 mb-4 leading-relaxed">
                            Channsreypich (Chy Chy) ចូលចិត្តភាពងាយស្រួល — "សាមញ្ញ ក៏មានក្តីសុខ។"
                        </p>
                        <blockquote class="border-l-4 border-primary pl-4 italic text-lg text-gray-700 dark:text-gray-300">
                            "គិតថ្ងៃនេះអស់ ស្អែកបានអ្វីគិតទៀត?"
                        </blockquote>
                    </div>
                </div>

                {{-- Leader 2 --}}
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-10 lg:gap-16 bg-white dark:bg-gray-800 p-8 rounded-2xl shadow-xl"
                     data-aos="fade-left">
                    <div class="lg:col-span-1 flex flex-col items-center">
                        <div class="w-48 h-48 bg-gray-200 dark:bg-gray-700 rounded-full overflow-hidden mb-4 border-4 border-secondary/50">
                            <img src="{{ asset('storage/profile/lisa.jpg') }}" alt="Hean Liza" class="object-cover w-full h-full">
                        </div>
                        <h3 class="text-3xl font-bold text-gray-900 dark:text-gray-50">Hean Liza</h3>
                        <p class="text-xl font-medium text-secondary">Head of Product and Technology</p>
                    </div>
                    <div class="lg:col-span-2">
                        <h4 class="text-2xl font-semibold mb-4 text-gray-900 dark:text-gray-50">Co-Founder</h4>
                        <p class="text-gray-600 dark:text-gray-400 mb-4 leading-relaxed">
                            Liza ជាអ្នកដែលចូលចិត្តបច្ចេកវិទ្យា និងការសិក្សា — building stable and clean systems.
                        </p>
                        <blockquote class="border-l-4 border-secondary pl-4 italic text-lg text-gray-700 dark:text-gray-300">
                            "ចែ! ហត់ម្លេស"
                        </blockquote>
                    </div>
                </div>
            </div>
        </section>

        {{-- ---------------------------------------------------- --}}
        {{-- CTA + FOOTER (Login focused) --}}
        {{-- ---------------------------------------------------- --}}
        <footer class="bg-gray-900 dark:bg-black text-white pt-16 pb-8 border-t border-gray-800">
            <div class="container mx-auto px-6 max-w-7xl">

                <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-indigo-600 via-violet-600 to-fuchsia-600 px-6 py-12 md:px-12 md:py-14 shadow-2xl"
                     data-aos="zoom-in" data-aos-duration="800">
                    <div class="pointer-events-none absolute -top-16 -right-16 h-56 w-56 rounded-[2.5rem] bg-white/10 blur-2xl"></div>
                    <div class="pointer-events-none absolute -bottom-16 -left-16 h-56 w-56 rounded-[2.5rem] bg-white/10 blur-2xl"></div>

                    <div class="relative z-10 flex flex-col lg:flex-row items-center justify-between gap-8">
                        <div class="text-center lg:text-left max-w-2xl">
                            <div class="inline-flex items-center gap-2 rounded-full bg-white/15 px-4 py-2 text-sm font-semibold">
                                <span class="h-2 w-2 rounded-full bg-white"></span>
                                Ready when you are
                            </div>

                            <h2 class="mt-4 text-3xl md:text-4xl font-extrabold tracking-tight">
                                Take control of your inventory today.
                            </h2>

                            <p class="mt-3 text-base md:text-lg text-white/85">
                                Log in to access the dashboard, track stock movement, and generate clean reports — all in one place.
                            </p>
                        </div>

                        <div class="flex flex-col sm:flex-row gap-3 w-full sm:w-auto">
                            @auth
                                <a href="{{ url('/dashboard') }}"
                                   class="inline-flex items-center justify-center rounded-full bg-black/90 px-8 py-3 text-base font-semibold text-white shadow-xl hover:bg-black transition">
                                    Go to Dashboard <i class="fa-solid fa-arrow-right ml-2 text-sm"></i>
                                </a>
                            @else
                                <a href="{{ route('login') }}"
                                   class="inline-flex items-center justify-center rounded-full bg-white px-8 py-3 text-base font-semibold text-gray-900 shadow-xl hover:bg-gray-50 transition">
                                    Log in <i class="fa-solid fa-right-to-bracket ml-2 text-sm"></i>
                                </a>

                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}"
                                       class="inline-flex items-center justify-center rounded-full bg-white/15 px-8 py-3 text-base font-semibold text-white ring-1 ring-white/25 hover:bg-white/20 transition">
                                        Create account
                                    </a>
                                @endif
                            @endauth
                        </div>
                    </div>

                    <p class="mt-8 text-center text-xs text-white/70">
                        Tip: Use your real email so you can reset your password anytime.
                    </p>
                </div>

                <div class="mt-10 flex flex-col md:flex-row items-center justify-between gap-4 text-sm text-gray-400">
                    <p>© {{ date('Y') }} {{ config('app.name', 'ChyZa Inventory') }} • Inventory Management System</p>
                    <div class="flex items-center gap-5">
                        <a href="{{ route('login') }}" class="hover:text-white transition">
                            <i class="fa-solid fa-lock mr-2"></i>Secure login
                        </a>
                        <span class="hidden md:inline text-gray-600">•</span>
                        <span class="text-gray-500">Built for assignment & real workflow</span>
                    </div>
                </div>

            </div>
        </footer>

    </main>
@endsection

@section('scripts')
    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 900, once: true, easing: 'ease-in-out' });
    </script>
@endsection
