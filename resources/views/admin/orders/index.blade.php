<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Orders</title>
</head>
<body>
    @include('layouts.admin_navbar')
    <h1>Manage Orders</h1>

    <table border="1">
        <tr>
            <th>ID</th>
            <th>Customer</th>
            <th>Total</th>
            <th>Status</th>
            <th>Date</th>
            <th>Actions</th>
        </tr>
        @foreach ($orders as $order)
        <tr>
            <td>{{ $order->id }}</td>
            <td>{{ $order->user->name }}</td>
            <td>{{ $order->total_price }}</td>
            <td>{{ $order->status }}</td>
            <td>{{ $order->created_at->format('d/m/Y') }}</td>
            <td>
                <a href="/admin/orders/{{ $order->id }}">View</a>
            </td>
        </tr>
        @endforeach
    </table>

</body>
</html>