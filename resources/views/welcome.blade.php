<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&family=Playfair+Display:ital@0;1&display=swap" rel="stylesheet">
    <title>Tradely | Journaling for Clarity</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        html {
            scroll-behavior: smooth;
        }
    </style>
</head>

<body class="text-charcoal font-sans antialiased" id="home">

    <nav class="bg-matcha backdrop-blur-md border-b border-gray-100 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-8 py-4 sm:py-6 flex items-center justify-between">
            <a href="{{url('/')}}" class="text-2xl sm:text-4xl font-bold tracking-tighter text-charcoal">TRADELY.</a>

            <!-- large screens -->
            <div class="hidden md:flex space-x-8 text-lg font-medium text-gray-700">
                <a href="#home" class="hover:text-black transition">Home</a>
                <a href="#features" class="hover:text-black transition">Features</a>
                <a href="#about" class="hover:text-black transition">About</a>
            </div>

            <div class="hidden md:flex items-center space-x-4">
                @auth
                <a class="bg-charcoal text-white px-5 py-2 rounded-full text-sm font-semibold hover:bg-charcoal hover:text-matcha transition-all" href="{{url('/dashboard')}}">Dashboard</a>
                @else
                <a class="bg-charcoal text-white px-5 py-2 rounded-full text-sm font-semibold hover:bg-charcoal hover:text-matcha transition-all" href="{{route('register')}}">Start Writing — Free</a>
                <a class="bg-charcoal text-white px-5 py-2 rounded-full text-sm font-semibold hover:bg-charcoal hover:text-matcha transition-all" href="{{route('login')}}">Login</a>
                @endauth
            </div>

            <button id="mobile-menu-button" class="md:hidden p-2 text-charcoal">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path>
                </svg>
            </button>
        </div>

        <div id="mobile-menu" class="hidden md:hidden bg-white border-t border-gray-100 px-4 py-6 space-y-4 shadow-xl">
            <a href="#home" class="block text-lg font-medium text-gray-700 hover:text-matcha">Home</a>
            <hr>
            <a href="#features" class="block text-lg font-medium text-gray-700 hover:text-matcha">Features</a>
            <hr>
            <a href="about" class="block text-lg font-medium text-gray-700 hover:text-matcha">About</a>
            <hr>

            <div class="flex flex-col space-y-3">
                @auth
                <button class="w-full bg-matcha text-white py-3 rounded-xl font-bold hover:text-black"><a href="{{url('/dashboard')}}">Dashboard</a></button>

                @else
                <button class="w-full bg-matcha text-white py-3 rounded-xl font-bold hover:text-black transition"><a href="{{route('login')}}">Login</a></button>

                <button class="w-full bg-matcha text-white py-3 rounded-xl font-bold hover:text-black transition"><a href="{{route('register')}}">Start Writing - Free</a></button>
                @endauth
            </div>
        </div>
    </nav>

    <header class="max-w-6xl mx-auto px-6 sm:px-8 py-16 sm:py-32 text-center">
        <h1 class="font-serif text-4xl sm:text-6xl md:text-8xl mb-6 italic text-charcoal leading-tight">
            Write your way <br class="hidden sm:block"> to clarity.
        </h1>
        <p class="text-gray-500 text-base sm:text-xl max-w-xl mx-auto mb-10 leading-relaxed">
            The minimalist journaling platform for deep thinkers. Your thoughts, refined and organized.
        </p>

        <div class="flex flex-col sm:flex-row justify-center gap-4">
            <button class="bg-matcha text-white px-8 py-4 rounded-xl font-medium text-lg hover:shadow-lg transition-all">
                <a href="{{route('register')}}">Start Your First Entry</a>
            </button>
        </div>
    </header>

    <!-- FEATURES SECTION -->
    <section class="bg-[#F9F9F9] py-16 sm:py-24" id="features">
        <!-- Heading -->
        <div class="max-w-6xl mx-auto px-4 sm:px-8 mb-12 text-center">
            <h1 class="text-4xl sm:text-5xl md:text-6xl font-serif font-bold text-charcoal">Features</h1>
            <p class="mt-4 text-gray-500 text-lg sm:text-xl">Everything you need to make journaling simple, private, and insightful.</p>
        </div>

        <!-- Features Grid -->
        <div class="max-w-6xl mx-auto px-4 sm:px-8">
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-8 sm:gap-12">

                <!-- Feature Card: Daily Prompts -->
                <div class="group bg-white rounded-2xl shadow-lg p-6 flex flex-col items-center sm:items-start text-center sm:text-left transition-transform hover:scale-105">
                    <div class="w-16 h-16 bg-matcha/10 rounded-lg flex items-center justify-center mb-6 group-hover:bg-matcha transition-colors">
                        <!-- SVG ICON: Pencil -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-matcha" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 20h9" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16.5 3.5l4 4L8 20H4v-4L16.5 3.5z" />
                        </svg>
                    </div>
                    <h3 class="text-2xl sm:text-3xl font-bold mb-2">Daily Prompts</h3>
                    <p class="text-gray-500 leading-relaxed">Never stare at a blank page again with AI-guided reflections tailored to your mood.</p>
                </div>

                <!-- Feature Card: Privacy First -->
                <div class="group bg-white rounded-2xl shadow-lg p-6 flex flex-col items-center sm:items-start text-center sm:text-left transition-transform hover:scale-105">
                    <div class="w-16 h-16 bg-matcha/10 rounded-lg flex items-center justify-center mb-6 group-hover:bg-matcha transition-colors">
                        <!-- SVG ICON: Lock -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-matcha" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 11c1.104 0 2 .896 2 2v4a2 2 0 01-2 2H8a2 2 0 01-2-2v-4c0-1.104.896-2 2-2h4z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4" />
                        </svg>
                    </div>
                    <h3 class="text-2xl sm:text-3xl font-bold mb-2">Privacy First</h3>
                    <p class="text-gray-500 leading-relaxed">End-to-end encryption ensures your private thoughts remain exactly that: private.</p>
                </div>

                <!-- Feature Card: Mood Analytics -->
                <div class="group bg-white rounded-2xl shadow-lg p-6 flex flex-col items-center sm:items-start text-center sm:text-left transition-transform hover:scale-105">
                    <div class="w-16 h-16 bg-matcha/10 rounded-lg flex items-center justify-center mb-6 group-hover:bg-matcha transition-colors">
                        <!-- SVG ICON: Chart -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-matcha" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 11V3m0 8H3m8 0h8m0 0v8m0-8H3m0 0v8m0-8v8" />
                        </svg>
                    </div>
                    <h3 class="text-2xl sm:text-3xl font-bold mb-2">Mood Analytics</h3>
                    <p class="text-gray-500 leading-relaxed">Identify patterns in your mental well-being with elegant, simple data visualization.</p>
                </div>

            </div>
        </div>
    </section>


    <!-- About Section -->
    <section class="max-w-5xl mx-auto px-4 sm:px-8 py-16 sm:py-32" id="about">
        <div class="bg-white border border-gray-100 shadow-2xl rounded-2xl overflow-hidden">
            <div class="bg-charcoal text-white px-4 sm:px-6 py-3 border-b border-gray-100 flex items-center space-x-2">
                <div class="text-xl sm:text-2xl font-serif">About</div>
            </div>
            <div class="p-8 sm:p-12 md:p-20 text-left">
                <span class="text-xs font-bold text-matcha uppercase tracking-widest">February 18, 2026</span>
                <h2 class="text-2xl sm:text-3xl font-serif mt-4 mb-4 sm:mb-8">Your Daily Reflection Companion</h2>
                <p class="text-gray-500 font-light leading-relaxed italic mb-4">
                    Welcome to your personal journaling space. Capture your thoughts, feelings, and ideas effortlessly with our guided prompts.
                </p>
                <p class="text-gray-500 font-light leading-relaxed mb-4">
                    Our AI-powered insights help you discover patterns in your mood and mental well-being, while keeping your privacy at the forefront with end-to-end encryption.
                </p>
                <p class="text-gray-500 font-light leading-relaxed mb-8">
                    Whether you're exploring gratitude, tracking your goals, or just taking a quiet moment for yourself, our platform provides a calm, distraction-free space to reflect and grow.
                </p>
                <div class="mt-8 sm:mt-12 flex items-center text-sm text-gray-300">
                    <div class="w-2 h-2 bg-matcha rounded-full mr-2"></div>
                    All entries securely synced to the cloud
                </div>
            </div>
        </div>
    </section>


    <!-- FOOTER -->
    @include('layouts.footer')
</body>

</html>

<script>
    // Simple Toggle for Mobile Menu
    const btn = document.getElementById('mobile-menu-button');
    const menu = document.getElementById('mobile-menu');

    btn.addEventListener('click', () => {
        menu.classList.toggle('hidden');
    });
</script>