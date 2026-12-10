<?php

namespace App\Livewire;

use App\Actions\Webshop\AddProductVariantToCart;
use App\Models\Product as ProductModel;
use Illuminate\Validation\Rule;
use Livewire\Component;

class Product extends Component
{
    public ProductModel $product;

    public ?int $variant = null;

    public function mount(ProductModel $product): void
    {
        $this->product = $product;
    }

    public function addToCart(AddProductVariantToCart $cart): void
    {
        $this->validate([
            'variant' => ['required', Rule::exists('product_variants', 'id')->where('product_id', $this->product->id)],
        ]);

        $cart->add($this->variant);

        $this->dispatch('banner-message', style: 'success', message: 'Your product has been added to your cart.');

        $this->dispatch('product-added-to-cart');
    }

    public function render()
    {
        return view('livewire.product');
    }
}
