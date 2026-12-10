<x-nav-link href="{{ route('home') }}" :active="request()->routeIs('home')">
    {{ 'Your Cart' }} ({{ $this->cartCount }})
</x-nav-link>