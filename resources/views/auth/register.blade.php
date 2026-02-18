<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tradely | Register</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&family=Playfair+Display:ital@0;1&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#F9F9F9] font-sans antialiased">

    <!-- !-- Container for centered layout -->
    <div class="min-h-screen flex flex-col justify-center items-center px-4 sm:px-6 lg:px-8">

        <!-- Logo / Brand -->
        <div class="mt-8 mb-8 text-center">
            <h1 class="text-4xl sm:text-5xl font-bold text-charcoal">TRADELY.</h1>
        </div>

        <!-- Login Card -->
        <div class="w-full max-w-md bg-white rounded-2xl shadow-2xl overflow-hidden">
            <!-- Card Header -->
            <div class="bg-matcha text-white px-6 py-6 text-center">
                <h2 class="text-2xl sm:text-3xl font-serif font-bold">Register</h2>
                <p class="text-white text-sm mt-1">Start your journaling journey</p>
            </div>

            <!-- Form -->
            <form method="POST" action="{{ route('register') }}" class="px-6 sm:px-8 py-8 space-y-6">
                @csrf

                <!-- First Name -->
                <div>
                    <label for="first_name" class="block text-gray-700 font-semibold mb-1">First Name</label>
                    <input id="first_name" name="first_name" type="text" value="{{ old('first_name') }}" required autofocus autocomplete="given-name"
                        class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-matcha focus:ring focus:ring-matcha focus:ring-opacity-50 px-4 py-2 transition-all" />
                </div>

                <!-- Last Name -->
                <div>
                    <label for="last_name" class="block text-gray-700 font-semibold mb-1">Last Name</label>
                    <input id="last_name" name="last_name" type="text" value="{{ old('last_name') }}" required autocomplete="family-name"
                        class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-matcha focus:ring focus:ring-matcha focus:ring-opacity-50 px-4 py-2 transition-all" />
                </div>

                <!-- Email -->
                <div>
                    <label for="email" class="block text-gray-700 font-semibold mb-1">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email"
                        class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-matcha focus:ring focus:ring-matcha focus:ring-opacity-50 px-4 py-2 transition-all" />
                </div>

                <!-- Password -->
                <div>
                    <label for="password" class="block text-gray-700 font-semibold mb-1">Password</label>
                    <input id="password" name="password" type="password" required autocomplete="new-password"
                        class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-matcha focus:ring focus:ring-matcha focus:ring-opacity-50 px-4 py-2 transition-all" />
                    @error('password')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Confirm Password -->
                <div>
                    <label for="password_confirmation" class="block text-gray-700 font-semibold mb-1">Confirm Password</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password"
                        class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-matcha focus:ring focus:ring-matcha focus:ring-opacity-50 px-4 py-2 transition-all" />
                    @error('password_confirmation')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Actions -->
                <div class="flex flex-col sm:flex-row items-center justify-between">
                    <a href="{{ route('login') }}" class="underline text-sm text-matcha hover:text-charcoal mb-3 sm:mb-0">Already registered?</a>
                    <button type="submit" class="w-full sm:w-auto bg-matcha text-white px-6 py-3 rounded-xl font-semibold hover:shadow-lg transition-all">Register</button>
                </div>

            </form>
        </div>
    </div>

    @include('layouts.footer')

</body>

</html>