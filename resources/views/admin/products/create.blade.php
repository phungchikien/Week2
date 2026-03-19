<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Product</title>
</head>
<body>
    @include('layouts.admin_navbar')
    <h1>Add New Product</h1>

    @if ($errors->any())
        @foreach ($errors->all() as $error)
            <p style="color:red">{{ $error }}</p>
        @endforeach
    @endif

    <form action="/admin/products" method="POST">
        @csrf

        <div>
            <label>Category</label>
            <select name="category_id">
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label>Name</label>
            <input type="text" name="name">
        </div>

        <div>
            <label>Price</label>
            <input type="number" name="price">
        </div>

        <div>
            <label>Stock</label>
            <input type="number" name="stock">
        </div>

        <div>
            <label>Description</label>
            <textarea name="description"></textarea>
        </div>

        <button type="submit">Add Product</button>
    </form>

</body>
</html>