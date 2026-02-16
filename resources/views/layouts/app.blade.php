<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'لوحة التحكم')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        body {
            background-color: #f5f6fa;
        }
        .sidebar {
            height: 100vh;
            background: #1e272e;
            color: white;
            padding-top: 20px;
        }
        .sidebar a {
            color: #d2dae2;
            display: block;
            padding: 10px 20px;
            text-decoration: none;
        }
        .sidebar a:hover {
            background: #485460;
            color: white;
        }
        .content {
            padding: 20px;
        }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">

        {{-- Sidebar --}}
        <div class="col-md-2 sidebar">
            <h4 class="text-center">لوحة التحكم</h4>
            <hr>

            {{-- <a href="{{ route('dashboard2') }}">الرئيسية</a> --}}
            <a href="{{ route('batches.index') }}">البطاقات</a>
            <a href="{{ route('api-keys.index') }}">API Keys</a>

            @if(auth()->user()->isAdmin())
                <a href="{{ route('admin.dashboard') }}">إدارة النظام</a>
                <a href="{{ route('admin.services.index') }}">الخدمات</a>
            @endif

            <hr>
            {{-- <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn btn-danger w-100">تسجيل الخروج</button>
            </form> --}}
        </div>

        {{-- Main Content --}}
        <div class="col-md-10 content">

            {{-- Alerts --}}
            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            @yield('content')

        </div>
    </div>
</div>

</body>
</html>
