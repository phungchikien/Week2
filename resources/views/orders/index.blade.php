<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Orders</title>
</head>
<body>
    @include('layouts.navbar')
    <h1>My Orders</h1>
    <a href="/products">← Continue Shopping</a>

    @if ($orders->isEmpty())
        <p>You have no orders yet!</p>
    @else
        @foreach ($orders as $order)
            <div>
                <p>Order #{{ $order->id }}</p>
                <p>Total: {{ $order->total_price }}</p>
                <p>Status: {{ $order->status }}</p>
                <p>Date: {{ $order->created_at->format('d/m/Y') }}</p>
                <a href="/orders/{{ $order->id }}">View Detail</a>
            </div>
            <hr>
        @endforeach
    @endif

</body>
</html>