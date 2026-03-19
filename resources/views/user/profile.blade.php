<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Profile</title>
</head>
<body>
    @include('layouts.navbar')
    <h1>My Profile</h1>

    @if ($errors->any())
        @foreach ($errors->all() as $error)
            <p style="color:red">{{ $error }}</p>
        @endforeach
    @endif

    <form action="/profile" method="POST">
        @csrf
        @method('PUT')

        <div>
            <label>Full Name</label>
            <input type="text" name="name" value="{{ $user->name }}">
        </div>

        <div>
            <label>Email</label>
            <input type="email" value="{{ $user->email }}" disabled>
        </div>

        <div>
            <label>Phone Number</label>
            <input type="text" name="phone_number" value="{{ $user->phone_number }}">
        </div>

        <div>
            <label>Address</label>
            <input type="text" name="address" value="{{ $user->address }}">
        </div>

        <button type="submit">Update Profile</button>
    </form>

    <hr>

</body>
</html>