<?php

namespace App\Livewire\Admin\Products;

use Livewire\Component;
use App\Models\Product;
use Livewire\WithPagination;

class ListProducts extends Component
{
    use WithPagination;

    protected $paginationTheme = 'tailwind';

    public $search = '';

    protected $listeners = ['productCreated' => '$refresh', 'productUpdated' => '$refresh'];

    public function render()
    {
        $query = Product::with('category');

        if ($this->search) {
            $query->where('name', 'like', "%{$this->search}%");
        }

        $products = $query->orderBy('created_at', 'desc')->paginate(12);

        return view('livewire.admin.products.list-products', compact('products'));
    }

    public function toggleActive($id)
    {
        $product = Product::findOrFail($id);
        $product->active = !$product->active;
        $product->save();
    }

    public function delete($id)
    {
        $product = Product::findOrFail($id);
        if ($product->image) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($product->image);
        }
        $product->delete();
        $this->resetPage();
    }
}
