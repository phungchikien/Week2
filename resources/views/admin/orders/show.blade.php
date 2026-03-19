<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Order #{{ $order->id }}</title>
</head>
<body>
    @include('layouts.admin_navbar')
    <h1>Order #{{ $order->id }}</h1>

    <h2>Customer Information</h2>
    <p>Name: {{ $order->user->name }}</p>
    <p>Email: {{ $order->user->email }}</p>
    <p>Phone: {{ $order->phone_number }}</p>
    <p>Address: {{ $order->address }}</p>

    <h2>Order Information</h2>
    <p>Status: {{ $order->status }}</p>
    <p>Date: {{ $order->created_at->format('d/m/Y H:i') }}</p>

    {{-- Form cập nhật trạng thái --}}
    <form action="/admin/orders/{{ $order->id }}" method="POST">
        @csrf
        @method('PUT')

        <select name="status">
            <option value="pending"
                {{ $order->status == 'pending' ? 'selected' : '' }}>
                Pending
            </option>
            <option value="confirmed"
                {{ $order->status == 'confirmed' ? 'selected' : '' }}>
                Confirmed
            </option>
            <option value="delivered"
                {{ $order->status == 'delivered' ? 'selected' : '' }}>
                Delivered
            </option>
            <option value="cancelled"
                {{ $order->status == 'cancelled' ? 'selected' : '' }}>
                Cancelled
            </option>
        </select>

        <button type="submit">Update Status</button>
    </form>

    <h2>Order Items</h2>
    <table border="1">
        <tr>
            <th>Product</th>
            <th>Price</th>
            <th>Quantity</th>
            <th>Subtotal</th>
        </tr>
        @foreach ($order->orderItems as $item)
        <tr>
            <td>{{ $item->product->name }}</td>
            <td>{{ $item->price }}</td>
            <td>{{ $item->quantity }}</td>
            <td>{{ $item->price * $item->quantity }}</td>
        </tr>
        @endforeach
    </table>

    <h3>Total: {{ $order->total_price }}</h3>

</body>
</html>