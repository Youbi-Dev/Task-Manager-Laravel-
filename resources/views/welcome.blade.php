<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Laravel') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

    <!-- Tailwind & Flowbite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/flowbite@2.5.1/dist/flowbite.min.js"></script>
</head>

<body class="bg-gray-50 min-h-screen flex flex-col">

    {{-- NAVBAR START --}}
    <nav class="bg-white border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Logo -->
                <div class="flex items-center">
                    <a href="{{ url('/') }}" class="flex items-center">
                        <img src="{{ asset('image/slazzer-preview-9m1x4-dark.png') }}" class="h-[70px] w-auto"
                            alt="Logo">
                    </a>
                </div>

                <!-- Desktop Navigation - Always visible on large screens -->
                <div class="flex items-center space-x-8">
                    <a href="{{ url('/') }}" class="text-green-600 font-medium px-3 py-2 hover:text-green-700">
                        Home
                    </a>
                    <a href="#" class="text-gray-600 font-medium px-3 py-2 hover:text-gray-900">
                        About
                    </a>
                    <a href="#" class="text-gray-600 font-medium px-3 py-2 hover:text-gray-900">
                        Services
                    </a>
                    <a href="#" class="text-gray-600 font-medium px-3 py-2 hover:text-gray-900">
                        Contact
                    </a>
                </div>

                <!-- Auth Buttons - Always visible on large screens -->
                <div class="flex items-center space-x-4">
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}"
                                class="bg-green-600 hover:bg-green-700 text-white font-medium px-4 py-2 rounded transition-colors">
                                Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}"
                                class="bg-green-600 hover:bg-green-700 text-white font-medium px-4 py-2 rounded transition-colors">
                                Login
                            </a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}"
                                    class="btn-register border border-green-600 text-green-600 bg-transparent hover:!bg-green-600 hover:text-white font-medium px-4 py-2 rounded transition-colors duration-200">
                                    Register
                                </a>


                            @endif
                        @endauth
                    @endif
                </div>
            </div>
        </div>
    </nav>
    {{-- NAVBAR END --}}

    <main class="flex-1 flex items-center justify-center p-8">
        <div class="text-center">
            <h1 class="text-4xl font-bold text-gray-900 mb-4">
                Welcome to {{ config('app.name', 'Laravel') }}
            </h1>
            <p class="text-lg text-gray-600">

            </p>
        </div>
    </main>

</body>

</html>