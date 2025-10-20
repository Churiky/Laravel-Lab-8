{{-- filepath: resources/views/layouts/app.blade.php --}}
<!DOCTYPE html>
<html>
<head>
    <title>Lab08</title>
    <meta charset="utf-8">
    <style>
        nav { background: #eee; padding: 10px; }
        nav a { margin-right: 15px; text-decoration: none; color: #333; }
        footer { background: #eee; text-align: center; padding: 10px; margin-top: 30px; }
    </style>
</head>
<body>
    <nav>
        <a href="{{ url('/') }}">Trang chủ</a>
        <a href="{{ route('products.index') }}">Sản phẩm</a>
        <a href="{{ url('/students') }}">Sinh viên</a>
        <a href="{{ url('/users') }}">Users</a>
    </nav>
    <div class="container">
        @yield('content')
    </div>
    <footer>
        &copy; {{ date('Y') }} Lab08 - Laravel Demo
    </footer>
</body>
</html>