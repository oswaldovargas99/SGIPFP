<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'SGIPFP') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @livewireStyles
</head>

<body class="font-sans antialiased bg-slate-100">

    <div x-data="{ sidebarOpen: false }" class="min-h-screen">

        <div
            x-show="sidebarOpen"
            class="fixed inset-0 bg-black/50 z-30 lg:hidden"
            x-cloak
            @click="sidebarOpen = false">
        </div>

        <div
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
            class="fixed z-40 inset-y-0 left-0 w-72 transform transition duration-300 ease-in-out lg:translate-x-0">

            @include('layouts.sidebar')

        </div>

        <div class="lg:ml-72">

            <div class="lg:hidden bg-white shadow-sm border-b border-slate-200 px-4 py-4 flex items-center justify-between">

                <button
                    @click="sidebarOpen = true"
                    class="text-slate-700 text-2xl font-bold">

                    ☰

                </button>

                <h1 class="font-bold text-slate-800">
                    SGIPFP
                </h1>

            </div>

            @isset($header)

                <header class="bg-white shadow-sm border-b border-slate-200">

                    <div class="px-6 lg:px-8 py-6">

                        {{ $header }}

                    </div>

                </header>

            @endisset

            <main>

                {{ $slot }}

            </main>

        </div>

    </div>

    @livewireScripts

</body>

</html>