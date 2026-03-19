<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Cart</title>
</head>
<body>
    @include('layouts.navbar')
    <h1>Your Cart</h1>

    @if ($cartItems->isEmpty())
        <p>Your cart is empty!</p>
    @else
        @foreach ($cartItems as $item)
            <div>
                <h3>{{ $item->product->name }}</h3>
                <p>Price: {{ $item->product->price }}</p>

                {{-- Cập nhật số lượng --}}
                <form action="/cart/{{ $item->id }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <input type="number" name="quantity" value="{{ $item->quantity }}" min="1">
                    <button type="submit">Update</button>
                </form>

                {{-- Xóa sản phẩm --}}
                <form action="/cart/{{ $item->id }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Remove</button>
                </form>
            </div>
            <hr>
        @endforeach

        <h3>Total: {{ $cartItems->sum(fn($item) => $item->product->price * $item->quantity) }}</h3>

        <a href="/orders/create">Checkout</a>
    @endif

</body>
</html>