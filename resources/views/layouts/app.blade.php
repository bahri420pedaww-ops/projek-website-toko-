<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'StyleShop')</title>

    <script>
        if (localStorage.getItem('styleshop-theme') === 'dark') {
            document.documentElement.classList.add('dark');
        }
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap"
          rel="stylesheet" media="print" onload="this.onload=null;this.media='all'">
    <noscript>
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    </noscript>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-800 font-sans antialiased dark:bg-slate-950 dark:text-slate-100">

    @if (!Request::is('login'))
        @include('partials.navbar')
    @endif

    <main>
        @if (session('success'))
            <div class="max-w-6xl mx-auto px-4 pt-4"><p class="rounded-lg bg-green-50 p-3 text-green-700">{{ session('success') }}</p></div>
        @endif
        @if (session('error'))
            <div class="max-w-6xl mx-auto px-4 pt-4"><p class="rounded-lg bg-red-50 p-3 text-red-700">{{ session('error') }}</p></div>
        @endif
        @yield('content')
    </main>

    @if (!Request::is('login'))
        @include('partials.footer')
    @endif

    @if (Request::is('my-orders*'))
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @endif
</body>
</html>