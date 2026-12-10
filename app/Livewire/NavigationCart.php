<?php

namespace App\Livewire;

use App\Factories\CartFactory;
use Livewire\Attributes\On;
use Livewire\Component;

class NavigationCart extends Component
{
    #[On('product-added-to-cart')]
    public function refresh(): void {}

    public function getCartCountProperty()
    {
        return CartFactory::make()->items()->sum('quantity');
    }

    public function render()
    {
        return view('livewire.navigation-cart');
    }
}
