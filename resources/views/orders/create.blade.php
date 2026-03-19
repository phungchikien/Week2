<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Checkout</title>
</head>
<body>
    @include('layouts.navbar')
    <h1>Checkout</h1>

    @if ($errors->any())
        @foreach ($errors->all() as $error)
            <p style="color:red">{{ $error }}</p>
        @endforeach
    @endif

    {{-- Tóm tắt đơn hàng --}}
    <h2>Order Summary</h2>
    @foreach ($cartItems as $item)
        <p>
            {{ $item->product->name }}
            × {{ $item->quantity }}
            = {{ $item->product->price * $item->quantity }}
        </p>
    @endforeach
    <h3>Total: {{ $cartItems->sum(fn($item) => $item->product->price * $item->quantity) }}</h3>

    <hr>

    {{-- Form thông tin giao hàng --}}
    <h2>Delivery Information</h2>
    <form action="/orders" method="POST">
        @csrf

        <div>
            <label>Phone Number</label>
            <input type="text" name="phone_number" value="{{ $user->phone_number }}">
        </div>

        <div>
            <label>Address</label>
            <input type="text" name="address" value="{{ $user->address }}">
        </div>

        <button type="submit">Place Order</button>
    </form>

</body>
</html>