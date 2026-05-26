<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <meta name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>{{ $title ?? 'Authentication' }}</title>

    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])
</head>

<body class="min-h-screen bg-slate-950 text-white">

    <div class="min-h-screen flex items-center justify-center px-4">

        @yield('content')

    </div>

</body>
</html>