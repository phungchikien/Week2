<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Product</title>
</head>
<body>
    @include('layouts.admin_navbar')
    <h1>Edit Product</h1>

    @if ($errors->any())
        @foreach ($errors->all() as $error)
            <p style="color:red">{{ $error }}</p>
        @endforeach
    @endif

    <form action="/admin/products/{{ $product->id }}" method="POST">
        @csrf
        @method('PUT')

        <div>
            <label>Category</label>
            <select name="category_id">
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}"
                        {{ $product->category_id == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label>Name</label>
            <input type="text" name="name" value="{{ $product->name }}">
        </div>

        <div>
            <label>Price</label>
            <input type="number" name="price" value="{{ $product->price }}">
        </div>

        <div>
            <label>Stock</label>
            <input type="number" name="stock" value="{{ $product->stock }}">
        </div>

        <div>
            <label>Description</label>
            <textarea name="description">{{ $product->description }}</textarea>
        </div>

        <button type="submit">Update Product</button>
    </form>

</body>
</html>