<?php

namespace App\Livewire;

use App\Models\Product as ProductModel;
use Livewire\Component;

class Product extends Component
{
    public ProductModel $product;

    public ?int $variant = null;

    public int $quantity = 1;

    public function mount(ProductModel $product): void
    {
        $this->product = $product;
    }

    public function render()
    {
        return view('livewire.product');
    }
}
