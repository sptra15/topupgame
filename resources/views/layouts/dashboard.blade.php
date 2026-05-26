<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <meta name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>{{ $title ?? 'Dashboard' }}</title>

    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])
</head>

<body class="bg-slate-950 text-white">

<div class="flex min-h-screen">

    {{-- Sidebar --}}
    @include('components.sidebar.dashboard-sidebar')

    <div class="flex-1 flex flex-col">

        {{-- Navbar --}}
        @include('components.navbar.dashboard-navbar')

        {{-- Content --}}
        <main class="flex-1 p-6">

            @yield('content')

        </main>

        {{-- Footer --}}
        @include('components.footers.dashboard-footer')

    </div>

</div>

</body>
</html>