<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>

    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; min-height: 100vh; display: flex; flex-direction: column; }
        header { background: #333; padding: 15px; }
        header a { color: white; margin-right: 15px; text-decoration: none; }
        header a:hover { text-decoration: underline; }
        main { padding: 20px; flex: 1;}
        footer { background: #222; color: white; text-align: center; padding: 10px; }
    </style>
</head>
<body>

<header>
    <a href="/">Trang chủ</a>
    <a href="/contact">Liên hệ</a>
</header>

<main>
    @yield('content')
</main>

<footer>
    © 2026 - Laravel Lab7 - Bản quyền thuộc về Trung Hiếu
</footer>

</body>
</html>