<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Category</title>
</head>
<body>
    @include('layouts.admin_navbar')
    <h1>Add New Category</h1>

    @if ($errors->any())
        @foreach ($errors->all() as $error)
            <p style="color:red">{{ $error }}</p>
        @endforeach
    @endif

    <form action="/admin/categories" method="POST">
        @csrf

        <div>
            <label>Name</label>
            <input type="text" name="name">
        </div>

        <button type="submit">Add Category</button>
    </form>

</body>
</html>