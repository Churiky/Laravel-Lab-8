{{-- filepath: resources/views/layouts/app.blade.php --}}
<!DOCTYPE html>
<html lang="vi">
<head>
    <title>Lab08 - Giao diện hiện đại</title>
    <meta charset="utf-8">
    {{-- Quan trọng: Giúp website hiển thị đẹp trên mọi thiết bị --}}
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    {{-- Nhúng font chữ hiện đại, dễ đọc từ Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700&display=swap" rel="stylesheet">

    <style>
        /* --- Thiết lập chung & Biến màu --- */
        :root {
            --primary-color: #4a90e2; /* Màu xanh dương hiện đại */
            --text-color: #333;
            --text-color-light: #666;
            --background-color: #f4f7f9; /* Màu nền xám rất nhạt */
            --container-bg: #ffffff;
            --border-color: #e0e0e0;
            --font-family: 'Inter', sans-serif; /* Font chữ đã nhúng */
        }

        /* --- Reset và thiết lập cơ bản cho body --- */
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: var(--font-family);
            background-color: var(--background-color);
            color: var(--text-color);
            line-height: 1.6;
        }

        .container {
            max-width: 1100px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* --- Header & Thanh điều hướng (Navigation Bar) --- */
        .site-header {
            background-color: var(--container-bg);
            padding: 15px 0;
            border-bottom: 1px solid var(--border-color);
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .brand-logo {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--text-color);
            text-decoration: none;
        }

        .main-nav a {
            color: var(--text-color-light);
            font-weight: 500;
            margin-left: 25px;
            padding-bottom: 5px;
            text-decoration: none;
            position: relative;
            transition: color 0.3s ease;
        }

        .main-nav a::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 2px;
            background-color: var(--primary-color);
            transition: width 0.3s ease;
        }

        .main-nav a:hover {
            color: var(--text-color);
        }

        .main-nav a:hover::after {
            width: 100%;
        }

        /* --- Nội dung chính --- */
        .main-content {
            padding-top: 40px;
            padding-bottom: 40px;
        }

        /* --- Footer --- */
        .site-footer {
            text-align: center;
            padding: 20px 0;
            margin-top: 30px;
            background-color: var(--container-bg);
            border-top: 1px solid var(--border-color);
            color: var(--text-color-light);
            font-size: 0.9rem;
        }

        /* --- Style cho Bảng Dữ Liệu (ĐÃ THÊM VÀO) --- */
        .modern-table {
            width: 100%;
            border-collapse: collapse;
            margin: 25px 0;
            font-size: 1em;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
            border-radius: 8px; /* Bo góc cho đẹp */
            overflow: hidden; /* Ẩn phần thừa khi bo góc */
        }

        .modern-table th,
        .modern-table td {
            padding: 12px 15px;
            text-align: left;
        }

        .modern-table thead tr {
            background-color: #009879;
            color: #ffffff;
            font-weight: bold;
        }

        .modern-table tbody tr {
            border-bottom: 1px solid #dddddd;
        }

        .modern-table tbody tr:nth-of-type(even) {
            background-color: #f3f3f3;
        }

        .modern-table tbody tr:last-of-type {
            border-bottom: 2px solid #009879;
        }

        .modern-table tbody tr:hover {
            background-color: #f1f1f1;
            cursor: pointer;
        }

        .modern-table .action-edit {
            color: #007bff;
            text-decoration: none;
            font-weight: bold;
        }

        .modern-table .action-delete {
            color: #dc3545;
            text-decoration: none;
            font-weight: bold;
            margin-left: 10px;
        }
    </style>
</head>
<body>
    <header class="site-header">
        <div class="container">
            <div class="navbar">
                <a href="{{ url('/') }}" class="brand-logo">Lab08</a>
                <nav class="main-nav">
                    <a href="{{ url('/') }}">Trang chủ</a>
                    <a href="{{ route('products.index') }}">Sản phẩm</a>
                    <a href="{{ url('/students') }}">Sinh viên</a>
                    <a href="{{ url('/users') }}">Users</a>
                </nav>
            </div>
        </div>
    </header>

    <main class="main-content">
        <div class="container">
            @yield('content')
        </div>
    </main>

    <footer class="site-footer">
        &copy; {{ date('Y') }} Lab08 - Laravel Demo
    </footer>
</body>
</html>