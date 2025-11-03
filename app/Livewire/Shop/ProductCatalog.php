<?php

namespace App\Livewire\Shop;

use Livewire\Component;
use App\Models\Product;
use App\Models\Category;

class ProductCatalog extends Component
{
    public $category;

    public function mount()
    {
        $this->category = request()->query('category');
    }

    public function render()
    {
        $categories = Category::where('active', true)->orderBy('name')->get();

        $query = Product::where('active', true)->with('category');

        if ($this->category) {
            $query->whereHas('category', function ($q) {
                $q->where('slug', $this->category);
            });
        }

        $products = $query->orderBy('created_at', 'desc')->get();

        return view('livewire.shop.product-catalog', compact('categories','products'));
    }
}
