<?php

namespace App\Livewire;

use App\Factories\CartFactory;
use Livewire\Component;

class Cart extends Component
{
    public function getItemsProperty()
    {
        return CartFactory::make()->items()->with('variant.product')->get();
    }

    public function getTotalProperty()
    {
        return CartFactory::make()->total;
    }

    public function increment(int $itemId): void
    {
        CartFactory::make()->items()->where('id', $itemId)->increment('quantity');

        $this->dispatch('productAddedToCart');
    }

    public function decrement(int $itemId): void
    {
        CartFactory::make()->items()->where('id', $itemId)->where('quantity', '>', 1)->decrement('quantity');

        $this->dispatch('productAddedToCart');
    }

    public function deleteItem(int $itemId): void
    {
        CartFactory::make()->items()->where('id', $itemId)->delete();

        $this->dispatch('productAddedToCart');
        $this->dispatch('banner-message', style: 'success', message: 'Item removed from your cart.');
    }

    public function render()
    {
        return view('livewire.cart');
    }
}
