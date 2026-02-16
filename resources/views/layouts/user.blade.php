<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>@yield('title')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <nav>
        <!-- Sidebar -->
        <ul>
            <li><a href="{{ route('user.dashboard') }}">Dashboard</a></li>
            <li><a href="{{ route('user.batches.index') }}">Batches</a></li>
            <li><a href="{{ route('user.settings.print.index') }}">Print Settings</a></li>
            <li><a href="{{ route('user.api-keys.index') }}">API Keys</a></li>
        </ul>
    </nav>

    <main>
        <h1>@yield('page-title')</h1>
        @yield('top-actions')
        @yield('content')
    </main>
</body>
</html>
