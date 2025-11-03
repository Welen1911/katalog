<?php

namespace App\Livewire\Shop;

use Livewire\Component;
use App\Models\Product;

class ProductDetails extends Component
{
    public Product $product;

    public function mount(Product $product)
    {
        $this->product = $product;
    }

    public function render()
    {
        return view('livewire.shop.product-details', ['product' => $this->product]);
    }
}
