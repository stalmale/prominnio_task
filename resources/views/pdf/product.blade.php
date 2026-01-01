<!DOCTYPE html>
<html>
<head>
    <title>Product PDF</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        table, th, td { border: 1px solid black; }
        th, td { padding: 8px; text-align: left; }
        img { max-width: 80px; }
    </style>
</head>
<body>
    <h2>Product: {{ $product->product_name }}</h2>
    <p>Description: {{ $product->description ?? '-' }}</p>
    <p>Details: {{ $product->details ?? '-' }}</p>

    <h3>Brands</h3>
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Brand Name</th>
                <th>Image</th>
                <th>Price</th>
            </tr>
        </thead>
        <tbody>
            @php $total = 0; @endphp
            @foreach ($product->brands as $index => $brand)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $brand->name }}</td>
                    <td>
                        @if($brand->image)
                            <img src="{{ public_path('uploads/brand/' . $brand->image) }}" alt="{{ $brand->name }}">
                        @endif
                    </td>
                    <td>{{ number_format($brand->price, 2) }}</td>
                </tr>
                @php $total += $brand->price; @endphp
            @endforeach
            <tr>
                <td colspan="3"><strong>Total Price</strong></td>
                <td><strong>{{ number_format($total, 2) }}</strong></td>
            </tr>
        </tbody>
    </table>
</body>
</html>
