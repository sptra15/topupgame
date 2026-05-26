<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <meta name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>{{ $title ?? 'Super Admin' }}</title>

    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])
</head>

<body class="bg-slate-950 text-white">

<div class="flex min-h-screen">

    @include('components.sidebar.superadmin-sidebar')

    <div class="flex-1 flex flex-col">

        @include('components.navbar.superadmin-navbar')

        <main class="flex-1 p-6">

            @yield('content')

        </main>

    </div>

</div>

</body>
</html>