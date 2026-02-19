<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tradely | Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&family=Playfair+Display:ital@0;1&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#F9F9F9] font-sans antialiased">

    <!-- Container for centered layout -->
    <div class="min-h-screen flex flex-col justify-center items-center px-4 sm:px-6 lg:px-8">

        <!-- Logo / Brand -->
        <div class="mt-8 mb-8 text-center">
            <h1 class="text-4xl sm:text-5xl font-bold text-charcoal">TRADELY.</h1>
        </div>

        <!-- Login Card -->
        <div class="w-full max-w-md bg-white rounded-2xl shadow-2xl overflow-hidden">
            <!-- Card Header -->
            <div class="bg-matcha text-white px-6 py-6 text-center">
                <h2 class="text-2xl sm:text-3xl font-serif font-bold">Welcome Back</h2>
                <p class="text-white text-sm mt-1">Log in to continue your journaling journey</p>
            </div>

            <!-- Form -->
            <form method="POST" action="{{ route('login') }}" class="px-6 sm:px-8 py-8 space-y-6">
                @csrf
                <!-- Email -->
                <div>
                    <label for="email" class="block text-gray-700 font-semibold mb-1">Email</label>
                    <input id="email" name="email" type="email" required autofocus autocomplete="username"
                        class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-matcha focus:ring focus:ring-matcha focus:ring-opacity-50 px-4 py-2 transition-all" />
                    @error('email')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror

                </div>

                <!-- Password -->
                <div>
                    <label for="password" class="block text-gray-700 font-semibold mb-1">Password</label>
                    <input id="password" name="password" type="password" required autocomplete="current-password"
                        class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-matcha focus:ring focus:ring-matcha focus:ring-opacity-50 px-4 py-2 transition-all" />
                    @error('password')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Remember Me -->
                <div class="flex items-center">
                    <input id="remember_me" type="checkbox" name="remember" class="rounded border-gray-300 text-matcha shadow-sm focus:ring-matcha">
                    <label for="remember_me" class="ml-2 text-gray-600">Remember me</label>
                </div>

                <!-- Actions -->
                <div class="flex flex-col sm:flex-row items-center justify-between">
                    <a href="{{ url('forgot-password') }}" class="underline text-sm text-matcha hover:text-charcoal mb-3 sm:mb-0">Forgot your password?</a>
                    <button type="submit" class="w-full sm:w-auto bg-matcha text-white px-6 py-3 rounded-xl font-semibold hover:shadow-lg transition-all">Log in</button>
                </div>

                <!-- Sign up link -->
                <p class="text-center text-gray-400 text-sm mt-4">
                    Don't have an account?
                    <a href="{{route('register')}}" class="text-matcha font-semibold hover:underline">Start Writing — Free</a>
                </p>
            </form>
        </div>
    </div>

    <!-- Footer -->
    @include('layouts.footer')

</body>

</html>