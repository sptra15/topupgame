<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>{{ $title ?? 'User Dashboard - TopUp Game' }}</title>

    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])
</head>

<body class="min-h-screen overflow-x-hidden bg-slate-950 text-white">

    {{-- Toast --}}
    @include('components.toasts.toast-container')

    <div class="flex min-h-screen w-full max-w-full">

        {{-- Desktop Sidebar --}}
        @include('components.sidebar.dashboard-sidebar')

        {{-- Mobile Sidebar --}}
        @include('components.sidebar.dashboard-mobile-sidebar')

        <div class="flex min-w-0 flex-1 flex-col">

            {{-- Navbar --}}
            @include('components.navbar.dashboard-navbar')

            {{-- Content --}}
            <main class="min-w-0 flex-1 overflow-x-hidden px-4 py-5 pb-28 sm:px-5 sm:py-6 sm:pb-28 lg:px-6 lg:py-7 lg:pb-7 xl:px-8">

                @yield('content')

            </main>

        </div>

    </div>

    {{-- Mobile Bottom Navigation --}}
    @include('components.navbar.dashboard-bottom-navbar')

</body>
</html>