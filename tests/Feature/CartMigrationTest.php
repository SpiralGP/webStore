<?php

use App\Actions\Webshop\MigrateSessionCart;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;

it('merges session cart items into the user cart', function () {
    $product = Product::factory()->create();
    $variantA = ProductVariant::factory()->create(['product_id' => $product->id]);
    $variantB = ProductVariant::factory()->create(['product_id' => $product->id]);
    $sessionCart = Cart::factory()->create(['session_id' => 'guest-session']);
    $userCart = Cart::factory()->create(['user_id' => User::factory()->create()->id]);

    CartItem::factory()->create(['cart_id' => $sessionCart->id, 'product_variant_id' => $variantA->id, 'quantity' => 2]);
    CartItem::factory()->create(['cart_id' => $sessionCart->id, 'product_variant_id' => $variantB->id, 'quantity' => 1]);
    CartItem::factory()->create(['cart_id' => $userCart->id, 'product_variant_id' => $variantA->id, 'quantity' => 3]);

    (new MigrateSessionCart)->migrate($sessionCart, $userCart);

    expect($userCart->fresh()->items)->toHaveCount(2)
        ->and($userCart->items()->where('product_variant_id', $variantA->id)->first()->quantity)->toBe(5)
        ->and($userCart->items()->where('product_variant_id', $variantB->id)->first()->quantity)->toBe(1)
        ->and(Cart::find($sessionCart->id))->toBeNull()
        ->and(CartItem::where('cart_id', $sessionCart->id)->count())->toBe(0);
});

it('authenticates valid credentials through the custom fortify callback', function () {
    $user = User::factory()->create();

    $this->post('/login', ['email' => $user->email, 'password' => 'password'])
        ->assertRedirect('/cart');

    $this->assertAuthenticatedAs($user);
});

it('rejects invalid credentials through the custom fortify callback', function () {
    $user = User::factory()->create();

    $this->post('/login', ['email' => $user->email, 'password' => 'wrong-password']);

    $this->assertGuest();
});
