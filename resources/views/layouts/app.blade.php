<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Vehicle Market' }}</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; background: #f7f7f7; color: #222; }
        nav { background: #0f172a; padding: 12px 20px; display: flex; gap: 16px; align-items: center; }
        nav a, nav button { color: #fff; background: none; border: 0; text-decoration: none; cursor: pointer; font-size: 14px; }
        nav .spacer { margin-left: auto; }
        .container { max-width: 1100px; margin: 24px auto; padding: 0 16px; }
        .card { background: #fff; border-radius: 10px; padding: 16px; box-shadow: 0 1px 4px rgba(0,0,0,.08); }
        .grid { display: grid; gap: 16px; grid-template-columns: repeat(auto-fit,minmax(260px,1fr)); }
        .vehicle-image { width: 100%; height: 180px; object-fit: cover; border-radius: 8px; background: #e5e7eb; }
        label { display: block; margin: 10px 0 6px; font-weight: 600; }
        input, select, textarea { width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 8px; box-sizing: border-box; }
        button, .btn { display: inline-block; background: #1d4ed8; color: #fff; border: 0; border-radius: 8px; padding: 10px 14px; cursor: pointer; text-decoration: none; }
        .btn-secondary { background: #475569; }
        .btn-danger { background: #b91c1c; }
        .btn-warning { background: #a16207; }
        .text-muted { color: #64748b; }
        .alert { margin-bottom: 16px; padding: 12px; border-radius: 8px; }
        .alert-success { background: #dcfce7; color: #166534; }
        .alert-error { background: #fee2e2; color: #991b1b; }
        .row { display: flex; gap: 12px; align-items: center; flex-wrap: wrap; }
        .mt { margin-top: 12px; }
        .pagination { margin-top: 16px; }
    </style>
</head>
<body>
<nav>
    <a href="{{ route('vehicles.index') }}">All Vehicles</a>

    @auth
        <a href="{{ route('vehicles.create') }}">Post Vehicle</a>
        <a href="{{ route('vehicles.my-posts') }}">My Posts</a>
        <a href="{{ route('messages.inbox') }}">Inbox</a>
        <span class="spacer"></span>
        <span style="color:#cbd5e1; font-size:14px;">{{ auth()->user()->name }}</span>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit">Logout</button>
        </form>
    @else
        <span class="spacer"></span>
        <a href="{{ route('login') }}">Login</a>
        <a href="{{ route('register') }}">Register</a>
    @endauth
</nav>

<div class="container">
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-error">
            <ul style="margin:0; padding-left: 18px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')
</div>
</body>
</html>
