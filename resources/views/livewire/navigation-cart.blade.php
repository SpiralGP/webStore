<x-nav-link href="{{ route('cart') }}" :active="request()->routeIs('cart')">
    {{ 'Your Cart' }} ({{ $this->cartCount }})
</x-nav-link>