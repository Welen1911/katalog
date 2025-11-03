<?php

namespace App\Livewire\Admin\Products;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class EditProduct extends Component
{
    use WithFileUploads;

    public Product $product;

    public $category_id;
    public $name;
    public $slug;
    public $description;
    public $price;
    public $image;
    public $active = true;

    protected function rules()
    {
        return [
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:products,slug,' . $this->product->id,
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|max:2048',
            'active' => 'boolean',
        ];
    }

    public function mount(Product $product)
    {
        $this->product = $product;
        $this->category_id = $product->category_id;
        $this->name = $product->name;
        $this->slug = $product->slug;
        $this->description = $product->description;
        $this->price = $product->price;
        $this->active = $product->active;
    }

    public function updatedName($value)
    {
        if (! $this->slug) {
            $this->slug = Str::slug($value);
        }
    }

    public function update()
    {
        $this->validate();

        if ($this->image) {
            // store new image and delete old
            $path = $this->image->store('products', 'public');
            if ($this->product->image) {
                Storage::disk('public')->delete($this->product->image);
            }
            $this->product->image = $path;
        }

        $this->product->update([
            'category_id' => $this->category_id,
            'name' => $this->name,
            'slug' => $this->slug,
            'description' => $this->description,
            'price' => $this->price,
            'active' => $this->active,
        ]);

        $this->emit('productUpdated');

        session()->flash('message', 'Produto atualizado.');

        return redirect()->route('admin.products.index');
    }

    public function render()
    {
        $categories = Category::where('active', true)->orderBy('name')->get();
        return view('livewire.admin.products.edit-product', compact('categories'));
    }
}
