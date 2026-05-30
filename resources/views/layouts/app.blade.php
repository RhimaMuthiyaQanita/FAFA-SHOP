<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Fafa Shop — Fashion & Buket')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Mulish:wght@300;400;600;700;800&family=Coda+Caption:wght@800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        :root {
            --pink: #942A59;
            --pink-dark: #7a1f47;
            --pink-light: #D16F9A;
            --pink-footer: #A72155;
            --bg: #FFFDFD;
            --card-bg: #F5F1EA;
            --text: #181818;
            --gray: #747474;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Mulish', sans-serif; color: var(--text); background: var(--bg); }
        .btn-pink {
            background: var(--pink-light);
            color: white;
            border: none;
            padding: 8px 32px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: background .2s;
            text-decoration: none;
            display: inline-block;
        }
        .btn-pink:hover { background: var(--pink); color: white; }
        .btn-primary {
            background: var(--pink);
            color: white;
            border: none;
            padding: 16px 48px;
            border-radius: 17px;
            font-weight: 500;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }
        a { text-decoration: none; }
    </style>
    @stack('styles')
</head>
<body>
    @include('components.navbar')

    @if(session('success'))
        <div style="background:#d4edda;color:#155724;padding:12px 24px;text-align:center;">
            {{ session('success') }}
        </div>
    @endif

    <main>
        @yield('content')
    </main>

    @include('components.footer')

    @stack('scripts')
</body>
</html>
