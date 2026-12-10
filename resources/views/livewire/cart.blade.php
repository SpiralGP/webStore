<div>
    @foreach ($this->items as $item)
        <div>
            {{ $item->id }} {{ $item->product_variant_id }} - {{ $item->quantity }}
        </div>
    @endforeach
</div>
