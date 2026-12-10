<?php

namespace App\Livewire;

use App\Models\Product as ProductModel;
use Illuminate\Validation\Rule;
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

    public function addToCart(): void
    {
        $this->validate([
            'variant' => ['required', Rule::exists('product_variants', 'id')->where('product_id', $this->product->id)],
            'quantity' => ['required', 'integer', 'min:1'],
        ]);
    }

    public function render()
    {
        return view('livewire.product');
    }
}
