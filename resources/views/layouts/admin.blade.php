<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard Admin') — SiPeron</title>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <script src="{{ asset('js/admin.js') }}" defer></script>
</head>
<body class="admin-body">
    <div class="admin-shell">
        @include('partials.admin.sidebar')
        <div class="admin-main">
            @include('partials.admin.topbar')
            <main class="admin-content">@yield('content')</main>
        </div>
    </div>
</body>
</html>