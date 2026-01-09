<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            body {
                background: linear-gradient(135deg, #0f172a 0%, #581c87 50%, #0f172a 100%) !important;
                background-attachment: fixed;
                min-height: 100vh;
            }
            
            .bg-white {
                background: rgba(30, 41, 59, 0.5) !important;
                backdrop-filter: blur(10px);
                border: 1px solid rgba(168, 85, 247, 0.2) !important;
            }
            
            .bg-gray-100 {
                background: rgba(15, 23, 42, 0.5) !important;
            }
            
            .text-gray-800, .text-gray-900 {
                color: #fff !important;
            }
            
            .text-gray-600 {
                color: #9ca3af !important;
            }
            
            nav {
                background: rgba(15, 23, 42, 0.9) !important;
                backdrop-filter: blur(10px);
                border-bottom: 1px solid rgba(168, 85, 247, 0.2) !important;
            }
            
            .bg-indigo-600 {
                background: #9333ea !important;
            }
            
            .bg-indigo-600:hover {
                background: #7e22ce !important;
            }
            
            input, textarea, select {
                background: #0f172a !important;
                border: 1px solid rgba(168, 85, 247, 0.2) !important;
                color: white !important;
            }
            
            input:focus, textarea:focus, select:focus {
                border-color: #9333ea !important;
                ring-color: #9333ea !important;
            }
            
            .gradient-text {
                background: linear-gradient(to right, #c084fc, #ec4899);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                background-clip: text;
            }
            
            .stat-card {
                background: rgba(147, 51, 234, 0.1);
                border: 1px solid rgba(168, 85, 247, 0.3);
            }
        </style>
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-100">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>
        </div>
    </body>
</html>
