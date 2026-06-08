<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0">

    <meta
        name="csrf-token"
        content="{{ csrf_token() }}">

    <title>{{ $title ?? 'TopUp Game' }}</title>

    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])
</head>

<body class="min-h-screen overflow-x-hidden bg-slate-950 text-white">

    {{-- Toast Notification --}}
    @include('components.toasts.toast-container')

    {{-- Desktop Navbar --}}
    @include('components.navbar.public-navbar')

    {{-- Mobile Slide Menu --}}
    @include('components.navbar.public-mobile-menu')

    {{-- Main Content --}}
    <main class="min-h-screen w-full max-w-full overflow-x-hidden">

        @yield('content')

    </main>

    {{-- Footer --}}
    <div class="pb-20 lg:pb-0">

        @include('components.footers.public-footer')

    </div>

    {{-- Mobile Bottom Navigation --}}
    @include('components.navbar.public-bottom-navbar')

</body>
</html>
