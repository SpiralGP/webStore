<?php

namespace App\Livewire;

use App\Factories\CartFactory;
use Livewire\Component;

class Cart extends Component
{
    public function getCartProperty()
    {
        return CartFactory::make()->loadMissing(['items', 'items.product', 'items.variant']);
    }

    public function getItemsProperty()
    {
        return $this->cart->items;
    }

    public function getTotalProperty()
    {
        return $this->cart->total;
    }

    public function increment(int $itemId): void
    {
        $this->cart->items()->where('id', $itemId)->increment('quantity');

        $this->cart->load(['items', 'items.product', 'items.variant']);

        $this->dispatch('productAddedToCart');
    }

    public function decrement(int $itemId): void
    {
        $this->cart->items()->where('id', $itemId)->where('quantity', '>', 1)->decrement('quantity');

        $this->cart->load(['items', 'items.product', 'items.variant']);

        $this->dispatch('productAddedToCart');
    }

    public function deleteItem(int $itemId): void
    {
        $this->cart->items()->where('id', $itemId)->delete();

        $this->cart->load(['items', 'items.product', 'items.variant']);

        $this->dispatch('productAddedToCart');
        $this->dispatch('banner-message', style: 'success', message: 'Item removed from your cart.');
    }

    public function render()
    {
        return view('livewire.cart');
    }
}
