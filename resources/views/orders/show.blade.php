<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Order #{{ $order->id }}</title>
</head>
<body>
    @include('layouts.navbar')
    <h1>Order #{{ $order->id }}</h1>
    
    <h2>Order Information</h2>
    <p>Status: {{ $order->status }}</p>
    <p>Address: {{ $order->address }}</p>
    <p>Phone: {{ $order->phone_number }}</p>
    <p>Date: {{ $order->created_at->format('d/m/Y H:i') }}</p>

    @if ($order->status === 'pending')
        <form action="/orders/{{ $order->id }}/cancel" method="POST">
            @csrf
            @method('PATCH')
            <button type="submit">Cancel Order</button>
        </form>
    @endif

    <h2>Order Items</h2>
    @foreach ($order->orderItems as $item)
        <div>
            <p>{{ $item->product->name }}</p>
            <p>Price: {{ $item->price }}</p>
            <p>Quantity: {{ $item->quantity }}</p>
            <p>Subtotal: {{ $item->price * $item->quantity }}</p>
        </div>
        <hr>
    @endforeach

    <h3>Total: {{ $order->total_price }}</h3>

</body>
</html>
