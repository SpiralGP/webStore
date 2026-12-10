<div class="py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 bg-white rounded-lg shadow-sm p-6">
                @if ($this->items->isEmpty())
                    <p class="text-gray-500">Your cart is empty.</p>
                @else
                    <div class="grid grid-cols-[repeat(6,1fr)_auto] gap-x-4 gap-y-4 items-center">
                        <div class="font-semibold">Product</div>
                        <div class="font-semibold">Price</div>
                        <div class="font-semibold">Color</div>
                        <div class="font-semibold">Size</div>
                        <div class="font-semibold">Quantity</div>
                        <div class="font-semibold">Total</div>
                        <div></div>

                        @foreach ($this->items as $item)
                            <div>{{ $item->product->name }}</div>
                            <div>{{ $item->product->price }}</div>
                            <div>{{ $item->variant->colour }}</div>
                            <div>{{ $item->variant->size }}</div>
                            <div class="flex items-center gap-2">
                                <button type="button" wire:click="decrement({{ $item->id }})" {{ $item->quantity === 1 ? 'disabled' : '' }} class="text-gray-500 hover:text-gray-800 disabled:opacity-30 disabled:cursor-not-allowed" aria-label="Decrease quantity">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14" />
                                    </svg>
                                </button>
                                <span>{{ $item->quantity }}</span>
                                <button type="button" wire:click="increment({{ $item->id }})" class="text-gray-500 hover:text-gray-800" aria-label="Increase quantity">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                                    </svg>
                                </button>
                            </div>
                            <div>{{ $item->total }}</div>
                            <div>
                                <button type="button" wire:click="deleteItem({{ $item->id }})" class="text-gray-500 hover:text-red-600" aria-label="Remove item">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                    </svg>
                                </button>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="bg-white rounded-lg shadow-sm p-6 self-start space-y-4">
                <div class="flex justify-between font-semibold">
                    <span>Total</span>
                    <span>{{ $this->total }}</span>
                </div>
                @auth
                    <x-button class="w-full justify-center">Checkout</x-button>
                @else
                    <p class="text-sm text-gray-600">
                        <a href="{{ route('login') }}" class="text-indigo-600 hover:underline">Login</a> or
                        <a href="{{ route('register') }}" class="text-indigo-600 hover:underline">register</a> to continue
                    </p>
                @endauth
            </div>
        </div>
    </div>
</div>
