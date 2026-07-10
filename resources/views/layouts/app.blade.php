<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>@yield('title') - {{ config('app.name', 'GlassStore') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts & Styles -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        @yield('styles')
    </head>
    <body class="font-sans antialiased text-slate-900 bg-slate-50">
        <div class="min-h-screen flex overflow-hidden">
            <!-- Sidebar -->
            @if(request()->is('admin*'))
                @include('layouts.partials.sidebar')
            @endif

            <!-- Main Content Container -->
            <div class="flex-1 flex flex-col min-w-0 overflow-hidden">
                <!-- Navbar -->
                @include('layouts.partials.navbar')

                <!-- Page Content -->
                <main class="flex-1 overflow-y-auto p-6 bg-slate-50">
                    <!-- Flash Message Alert -->
                    @if (session('success'))
                        <div class="mb-6 p-4 bg-teal-50 border-l-4 border-teal-400 rounded-r-xl flex items-center justify-between shadow-sm">
                            <div class="flex items-center">
                                <svg class="w-5 h-5 text-teal-500 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                <span class="text-sm font-medium text-teal-800">{{ session('success') }}</span>
                            </div>
                        </div>
                    @endif

                    @yield('content')
                </main>
            </div>
        </div>

        @yield('scripts')
    </body>
</html>
