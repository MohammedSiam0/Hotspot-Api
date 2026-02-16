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
            <li><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
            <li><a href="{{ route('admin.users.index') }}">Users</a></li>
            <li><a href="{{ route('admin.services.index') }}">Services</a></li>
        </ul>
    </nav>

    <main>
        <h1>@yield('page-title')</h1>
        @yield('top-actions')
        @yield('content')
    </main>
</body>
</html>
