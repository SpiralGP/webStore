<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mt-12 px-4 sm:px-6 lg:px-8">
    @foreach ($this->products as $product)
        <div class="bg-white rounded-lg shadow-sm overflow-hidden">
            <a href="{{ route('product.show', $product) }}">
                <img src="{{ asset($product->image?->path) }}" alt="{{ $product->name }}" class="w-full aspect-square object-cover">
            </a>
            <div class="p-4">
                <h2 class="text-lg font-medium">{{ $product->name }}</h2>
                <p class="mt-1 text-sm text-gray-500 line-clamp-2">{{ $product->description }}</p>
                <p class="mt-2 font-semibold">{{ $product->price }}</p>
            </div>
        </div>
    @endforeach
</div>
