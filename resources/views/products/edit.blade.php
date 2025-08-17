@include('products.header')
<body>
    <div class="text-black text-center pt-10">
        <h1 class="text-2xl font-bold mb-5">Edit Product</h1>

        <form action="{{ route('products.update', $product->id) }}" method="POST" class="mb-8">
            @csrf
            @method('PUT')
            <div class="mb-4">
                <label for="name" class="block text-gray-700">Name</label>
                <input type="text" name="name" id="name" value="{{ $product->name }}" class="border rounded w-md py-2 px-3" required>
            </div>
            <div class="mb-4">
                <label for="sku" class="block text-gray-700">SKU</label>
                <input type="text" name="sku" id="sku" value="{{ $product->sku }}" class="border rounded w-md py-2 px-3" required>
            </div>
            <div class="mb-4">
                <label for="price" class="block text-gray-700">Price</label>
                <input type="number" name="price" id="price" value="{{ $product->price }}" class="border rounded w-md py-2 px-3" step="0.01" required>
            </div>
            <div class="mb-4">
                <label for="status" class="block text-gray-700">Status</label>
                <select name="status" id="status" class="border rounded w-md py-2 px-3" required>
                    <option value="active" {{ $product->status == 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ $product->status == 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>
            <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Update Product</button>
            </form>
        </div>
    </body>
</html>

