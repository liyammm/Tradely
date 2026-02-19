<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tradely | Verify Email</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&family=Playfair+Display:ital@0;1&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#F9F9F9] font-sans antialiased">

    <!-- Container for centered layout -->
    <div class="min-h-screen flex flex-col justify-center items-center px-4 sm:px-6 lg:px-8">

        <!-- Logo / Brand -->
        <div class="mb-8 text-center">
            <h1 class="text-4xl sm:text-5xl font-bold text-charcoal">TRADELY.</h1>
        </div>

        <!-- Card -->
        <div class="w-full max-w-md bg-white rounded-2xl shadow-2xl overflow-hidden">

            <!-- Card Header -->
            <div class="bg-matcha text-white px-6 py-6 text-center">
                <h2 class="text-2xl sm:text-3xl font-serif font-bold">Verify Your Email</h2>
                <p class="text-white text-sm mt-1">
                    Thanks for signing up! Before getting started, please verify your email address by clicking the link we just emailed you.
                </p>
            </div>

            <!-- Status / Messages -->
            <div class="px-6 sm:px-8 py-6 space-y-4">

                @if (session('status') == 'verification-link-sent')
                <div class="font-medium text-sm text-green-600 text-center">
                    A new verification link has been sent to your email address.
                </div>
                @endif

                <!-- Resend Verification Email Form -->
                <form method="POST" action="{{ route('verification.send') }}" class="flex flex-col space-y-4">
                    @csrf
                    <button type="submit"
                        class="w-full bg-matcha text-white px-6 py-3 rounded-xl font-semibold hover:shadow-lg transition-all">
                        Resend Verification Email
                    </button>
                </form>

                <!-- Logout Form -->
                <form method="POST" action="{{ route('logout') }}" class="mt-2">
                    @csrf
                    <button type="submit"
                        class="w-full text-center underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-matcha">
                        Log Out
                    </button>
                </form>

            </div>
        </div>

    </div>

    <!-- Footer -->
    @include('layouts.footer')

</body>
</html>
