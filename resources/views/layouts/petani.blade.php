<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard Petani') — SiPeron</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('petani/css/shell.css') }}">
    @stack('styles')
    <script src="{{ asset('petani/js/dashboard.js') }}" defer></script>
</head>
<body class="pt-body">
    <div class="pt-ambient" aria-hidden="true"></div>

    @include('partials.petani.topbar')

    <main class="pt-main">
        @if (session('petani_notice'))
            <div class="pt-toast-banner" role="status">
                <span>{{ session('petani_notice') }}</span>
                <button type="button" data-dismiss-banner>&times;</button>
            </div>
        @endif

        @yield('content')
    </main>

    @stack('scripts')
</body>
</html>