<?php

namespace App\Livewire;

use App\Models\Product;
use Livewire\Component;

class StoreFront extends Component
{
    public function getProductsProperty()
    {
        return Product::query()->with('image')->get();
    }

    public function render()
    {
        return view('livewire.store-front');
    }
}
