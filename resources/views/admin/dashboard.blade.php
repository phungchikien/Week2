<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
</head>
<body>
    @include('layouts.admin_navbar')
    <h1>Admin Dashboard</h1>

    <div>
        <h3>Total Users: {{ $totalUsers }}</h3>
        <h3>Total Products: {{ $totalProducts }}</h3>
        <h3>Total Orders: {{ $totalOrders }}</h3>
        <h3>Total Revenue: {{ $totalRevenue }}</h3>
    </div>

    <hr>

</body>
</html>
