<nav>
    <a href="/admin/dashboard">Dashboard</a> |
    <a href="/admin/products">Products</a> |
    <a href="/admin/categories">Categories</a> |
    <a href="/admin/orders">Orders</a> |
    <a href="/">Back to Shop</a> |
    <form action="/logout" method="POST" style="display:inline">
        @csrf
        <button type="submit">Logout</button>
    </form>
</nav>
<hr>