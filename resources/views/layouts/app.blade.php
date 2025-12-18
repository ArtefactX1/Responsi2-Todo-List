<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-mono antialiased bg-neo-bg text-black">
        <div class="flex min-h-screen">
            <!-- Sidebar -->
            <aside class="w-64 bg-white border-r-4 border-black flex flex-col justify-between">
                <div>
                    <div class="p-6 border-b-4 border-black h-24 flex items-center">
                        <a href="{{ route('dashboard') }}" class="text-2xl font-black uppercase tracking-tighter">
                            MyTodoList
                        </a>
                    </div>
                    @include('layouts.navigation')
                </div>
                
                <div class="p-4 border-t-4 border-black">
                    <!-- Logout Button -->
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <a href="{{ route('logout') }}"
                                onclick="event.preventDefault();
                                            this.closest('form').submit();"
                                class="block text-center neo-btn w-full">
                            {{ __('Log Out') }}
                        </a>
                    </form>
                </div>
            </aside>

            <!-- Main Content Area -->
            <div class="flex-1 flex flex-col">
                <!-- Main Header -->
                @if (isset($header))
                    <header class="bg-white border-b-4 border-black">
                        <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8 h-24 flex items-center">
                            {{ $header }}
                        </div>
                    </header>
                @endif

                <!-- Page Content -->
                <main class="flex-1 p-4 sm:p-6 lg:p-8">
                    {{ $slot }}
                </main>
            </div>
        </div>
    </body>
</html>
