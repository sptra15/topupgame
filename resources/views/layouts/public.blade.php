<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $title ?? 'TopUp Game' }}</title>

    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])
</head>

<body class="bg-slate-950 text-white">

    @include('components.navbar.public-navbar')

    <main>
        @yield('content')
    </main>

    @include('components.footers.public-footer')

</body>
</html>