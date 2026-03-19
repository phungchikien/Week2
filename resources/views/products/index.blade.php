<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products</title>
</head>
<body>
    @include('layouts.navbar')
    <h1>Fruit Shop</h1>

    <hr>

    <h2>Products</h2>

    @foreach ($products as $product)
        <div>
            <h3>{{ $product->name }}</h3>
            <p>Price: {{ $product->price }}</p>
            <p>Stock: {{ $product->stock }}</p>
            <p>Category: {{ $product->category->name }}</p>
            <a href="/products/{{ $product->id }}">View Detail</a>
        </div>
        <hr>
    @endforeach

</body>
</html>