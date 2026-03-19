<nav>
    <a href="/">Home</a> |
    <a href="/products">Products</a> |

    @auth
        <a href="/cart">Cart</a> |
        <a href="/orders">My Orders</a> |
        <a href="/profile">Profile</a> |

        @if(Auth::user()->role === 'admin')
            <a href="/admin/dashboard">Admin</a> |
        @endif

        <form action="/logout" method="POST" style="display:inline">
            @csrf
            <button type="submit">Logout</button>
        </form>
    @else
        <a href="/login">Login</a> |
        <a href="/register">Register</a>
    @endauth
</nav>
<hr>