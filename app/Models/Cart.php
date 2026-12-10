<?php

namespace App\Models;

use Database\Factories\CartFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Money\Currency;
use Money\Money;

class Cart extends Model
{
    /** @use HasFactory<CartFactory> */
    use HasFactory;

    protected function total(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->items->reduce(
                fn (Money $carry, CartItem $item) => $carry->add($item->total),
                new Money(0, new Currency('GBP')),
            ),
        );
    }

    public function items(): HasMany
    {
        return $this->hasMany(CartItem::class);
    }
}
