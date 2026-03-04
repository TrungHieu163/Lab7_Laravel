<!DOCTYPE html>
<html>
<head>
    <title>Danh sách sản phẩm</title>
    <style>
        table { border-collapse: collapse; width: 60%; margin: 20px auto; }
        th, td { border: 1px solid black; padding: 8px; text-align: center; }
        th { background: #f2f2f2; }
        .vip { color: red; font-weight: bold; }
    </style>
</head>
<body>

<h2 style="text-align:center;">Danh sách sản phẩm</h2>

<table>
    <tr>
        <th>Tên sản phẩm</th>
        <th>Giá</th>
    </tr>

    @foreach($products as $product)
        <tr>
            <td>{{ $product['name'] }}</td>
            <td>
                @if($product['price'] > 10000000)
                    <span class="vip">
                        {{ number_format($product['price']) }} đ (Vip)
                    </span>
                @else
                    {{ number_format($product['price']) }} đ
                @endif
            </td>
        </tr>
    @endforeach

</table>

</body>
</html>