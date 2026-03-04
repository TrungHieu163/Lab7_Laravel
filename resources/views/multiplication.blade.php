<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Bảng cửu chương</title>

    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

    <h2 class="mb-4">Bảng cửu chương</h2>

    {{-- Nếu có lỗi --}}
    @if(isset($error))
        <div class="alert alert-danger">
            {{ $error }}
        </div>
    @else
        <h4>Bảng cửu chương {{ $n }}</h4>

        <ul class="list-group">
            @for ($i = 1; $i <= 10; $i++)
                <li class="list-group-item">
                    {{ $n }} x {{ $i }} = {{ $n * $i }}
                </li>
            @endfor
        </ul>
    @endif

</body>
</html>