<?php

use App\Livewire\Cart as CartComponent;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use Livewire\Livewire;

it('removes the item from the rendered cart immediately when deleted', function () {
    $user = User::factory()->create();
    $cart = Cart::factory()->create(['user_id' => $user->id]);
    $variant = ProductVariant::factory()->create(['product_id' => Product::factory()->create()->id]);
    $item = CartItem::factory()->create([
        'cart_id' => $cart->id,
        'product_variant_id' => $variant->id,
        'quantity' => 1,
    ]);

    Livewire::actingAs($user)
        ->test(CartComponent::class)
        ->assertSee($variant->product->name)
        ->call('deleteItem', $item->id)
        ->assertDontSee($variant->product->name);
});

it('shows the updated quantity immediately after increment', function () {
    $user = User::factory()->create();
    $cart = Cart::factory()->create(['user_id' => $user->id]);
    $variant = ProductVariant::factory()->create(['product_id' => Product::factory()->create()->id]);
    $item = CartItem::factory()->create([
        'cart_id' => $cart->id,
        'product_variant_id' => $variant->id,
        'quantity' => 5,
    ]);

    Livewire::actingAs($user)
        ->test(CartComponent::class)
        ->assertSeeHtml('<span>5</span>')
        ->call('increment', $item->id)
        ->assertSeeHtml('<span>6</span>');
});
