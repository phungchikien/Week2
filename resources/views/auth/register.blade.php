<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <h1>Account Registery</h1>

    <form action="/register" method="POST">

        @csrf

        <div>
            <label>Full Name</label>
            <input type="text" name = "name">
        </div>

        <div>
            <label>Email</label>
            <input type="email" name = "email">
        </div>

        <div>
            <label>Password</label>
            <input type="password" name = "password">
        </div>

        <div>
            <label>Confirm Password</label>
            <input type="text" name = "password_confirmation">
        </div>

        <button type = "submit"> Register </button>
    </form>

    @if ($errors->any())
        <div>
            @foreach ($errors->all() as $error)
                <p style="color:red">{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <a href="/login">You already have an accout? Login</a>
</body>
</html>