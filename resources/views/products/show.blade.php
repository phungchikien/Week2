<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $product->name }}</title>
</head>
<body>
    @include('layouts.navbar')

    <h1>{{ $product->name }}</h1>
    <p>Category: {{ $product->category->name }}</p>
    <p>Price: {{ $product->price }}</p>
    <p>Stock: {{ $product->stock }}</p>
    <p>Description: {{ $product->description }}</p>

    @auth
        <form action="/cart" method="POST">
            @csrf
            <input type="hidden" name="product_id" value="{{ $product->id }}">
            <input type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}">
            <button type="submit">Add to Cart</button>
        </form>
    @else
        <a href="/login">Login to buy</a>
    @endauth

</body>
</html>