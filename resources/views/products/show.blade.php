@include('products.header')
<body>
	<div class="max-w-xl mx-auto mt-10 bg-white p-8 rounded shadow">
		<h1 class="text-2xl font-bold mb-5">Product Details</h1>
		<div class="mb-4">
			<strong>Name:</strong> {{ $product->name }}
		</div>
		<div class="mb-4">
			<strong>SKU:</strong> {{ $product->sku }}
		</div>
		<div class="mb-4">
			<strong>Price:</strong> ${{ $product->price }}
		</div>
		<div class="mb-4">
			<strong>Status:</strong> {{ $product->status }}
		</div>
		<div class="flex gap-4 mt-6">
			<a href="{{ route('products.edit', $product->id) }}" class="bg-yellow-500 text-white px-4 py-2 rounded hover:bg-yellow-600">Edit</a>
			<form action="{{ route('products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this product?');">
				@csrf
				@method('DELETE')
				<button type="submit" class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600">Delete</button>
			</form>
			<a href="{{ route('products.index') }}" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Back</a>
		</div>
	</div>
</body>
</html>
