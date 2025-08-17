@include('products.header')
<body>
    <div class="text-black text-center pt-10">
        <h1 class="text-2xl font-bold mb-5">Laravel 12 Crud</h1>
        <ul>
            <table class="table-auto w-full">
                <!-- Table Header -->
                <thead class="bg-gray-200">
                    <tr>
                        <th class="px-4 py-2">Name</th>
                        <th class="px-4 py-2">SKU</th>
                        <th class="px-4 py-2">Price</th>
                        <th class="px-4 py-2">Status</th>
                        <th class="px-4 py-2">Actions</th>
                    </tr>
                </thead>
                <!-- End of Table Header -->

                <tbody>
                <!-- Loop through products -->
                @foreach($products as $product)
            <tr class="border-solid border-2 border-gray-300">
                <td class="px-4 py-2">{{ $product->name }}</td>
                <td class="px-4 py-2">{{ $product->sku }}</td>
                <td class="px-4 py-2">${{ $product->price }}</td>
                <td class="px-4 py-2">{{ $product->status }}</td>
                <td class="px-4 py-2">
                    <a href="{{ route('products.edit', $product->id) }}" class="text-blue-500 hover:underline">Edit</a>
                    <form action="{{ route('products.destroy', $product->id) }}" method="POST" style="display:inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-500 hover:underline ml-2" onclick="return confirm('Are you sure?')">Delete</button>
                    </form>
                    <a href="{{ route('products.show', $product->id) }}" class="text-yellow-500 hover:underline ml-2">View</a>
                </td>
            </tr>
            @endforeach
                </tbody>
                <!-- End Loop -->
               
            </table>
        </ul>
    </div>    
</body>
</html>