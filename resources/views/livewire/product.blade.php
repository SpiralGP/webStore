<div class="py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-10">
    <div class="space-y-4" x-data="{ image: '{{ asset($this->product->image?->path) }}' }">
        <div class="bg-white p-5 rounded-lg shadow">
            <img x-bind:src="image" class="w-full" alt="{{ $this->product->name }}">
        </div>

        <div class="grid grid-cols-4 gap-4">
            @foreach ($this->product->images as $image)
                <div class="bg-white p-2 rounded shadow">
                    <img src="{{ asset($image->path) }}" class="w-full cursor-pointer" @click="image = '{{ asset($image->path) }}'" alt="{{ $this->product->name }}">
                </div>
            @endforeach
        </div>
    </div>

    <div>
        <h1 class="text-3xl font-medium">{{ $this->product->name }}</h1>
        <div class="text-xl text-gray-700">{{ $this->product->price }}</div>

        <div class="mt-4">
            {{ $this->product->description }}
        </div>
        <div class="mt-4">
            <label for="variant" class="text-sm font-medium text-gray-700">Variant</label>
            <select id="variant" wire:model.live="variant" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                <option value="">Choose a variant</option>
                @foreach ($this->product->variants as $variant)
                    <option value="{{ $variant->id }}">{{ $variant->size }} / {{ $variant->colour }}</option>
                @endforeach
            </select>
        </div>
        <div class="mt-4">
            <label for="quantity">Quantity</label>
            <input type="number" id="quantity" wire:model="quantity" value="1" min="1">
        </div>

        @error('variant')
            <div class="mt-4 text-red-500">{{ $message }}</div>
        @enderror
        @error('quantity')
            <div class="mt-4 text-red-500">{{ $message }}</div>
        @enderror
        
        <div class="mt-4">
            <x-button wire:click="addToCart" class="bg-blue-500 text-white px-4 py-2 rounded">Add to Cart</x-button>
        </div>
    </div>
        </div>
    </div>
</div>
