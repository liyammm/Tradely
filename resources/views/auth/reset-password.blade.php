<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tradely | Reset Password</title>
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

        <!-- Reset Password Card -->
        <div class="w-full max-w-md bg-white rounded-2xl shadow-2xl overflow-hidden">

            <!-- Card Header -->
            <div class="bg-matcha text-white px-6 py-6 text-center">
                <h2 class="text-2xl sm:text-3xl font-serif font-bold">Reset Password</h2>
                <p class="text-white text-sm mt-1">
                    Enter your email and new password below to reset your password.
                </p>
            </div>

            <!-- Form -->
            <form method="POST" action="{{ route('password.store') }}" class="px-6 sm:px-8 py-8 space-y-6">
                @csrf

                <!-- Password Reset Token -->
                <input type="hidden" name="token" value="{{ $request->route('token') }}">

                <!-- Session Status -->
                @if (session('status'))
                <div class="font-medium text-sm text-green-600 mt-2 text-center">
                    {{ session('status') }}
                </div>
                @endif

                <!-- Email Address -->
                <div>
                    <label for="email" class="block text-gray-700 font-semibold mb-1">Email</label>
                    <input id="email" name="email" type="email"
                        value="{{ old('email', $request->email) }}" required autofocus
                        autocomplete="username"
                        class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-matcha focus:ring focus:ring-matcha focus:ring-opacity-50 px-4 py-2 transition-all" />
                    @error('email')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password -->
                <div>
                    <label for="password" class="block text-gray-700 font-semibold mb-1">New Password</label>
                    <input id="password" name="password" type="password" required
                        autocomplete="new-password"
                        class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-matcha focus:ring focus:ring-matcha focus:ring-opacity-50 px-4 py-2 transition-all" />
                    @error('password')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Confirm Password -->
                <div>
                    <label for="password_confirmation" class="block text-gray-700 font-semibold mb-1">Confirm Password</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" required
                        autocomplete="new-password"
                        class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-matcha focus:ring focus:ring-matcha focus:ring-opacity-50 px-4 py-2 transition-all" />
                    @error('password_confirmation')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Submit Button with Spinner -->
                <div class="flex flex-col sm:flex items-center">
                    <button type="submit" id="submitBtn"
                        class="w-full sm:w-full bg-matcha text-white px-6 py-3 rounded-xl font-semibold hover:shadow-lg transition-all flex justify-center items-center">
                        <span id="spinner"
                            class="w-5 h-5 border-2 border-white border-t-transparent rounded-full animate-spin mr-2 hidden"></span>
                        Reset Password
                    </button>
                </div>
            </form>

        </div>
    </div>

    <!-- Footer -->
    @include('layouts.footer')

</body>

</html>
