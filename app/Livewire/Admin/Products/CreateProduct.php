<?php

namespace App\Livewire\Admin\Products;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Str;

class CreateProduct extends Component
{
    use WithFileUploads;

    public $category_id;
    public $name;
    public $slug;
    public $description;
    public $price;
    public $image;
    public $active = true;

    protected $rules = [
        'category_id' => 'required|exists:categories,id',
        'name' => 'required|string|max:255',
        'slug' => 'nullable|string|max:255|unique:products,slug',
        'description' => 'nullable|string',
        'price' => 'required|numeric|min:0',
        'image' => 'nullable|image|max:2048',
        'active' => 'boolean',
    ];

    public function updatedName($value)
    {
        if (! $this->slug) {
            $this->slug = Str::slug($value);
        }
    }

    public function store()
    {
        $this->validate();

        $slug = $this->slug ?: Str::slug($this->name);

        $path = null;
        if ($this->image) {
            $path = $this->image->store('products', 'public');
        }

        $product = Product::create([
            'category_id' => $this->category_id,
            'name' => $this->name,
            'slug' => $slug,
            'description' => $this->description,
            'price' => $this->price,
            'image' => $path,
            'active' => $this->active,
        ]);

        $this->reset(['category_id','name','slug','description','price','image','active']);

        $this->emit('productCreated');

        session()->flash('message', 'Produto criado com sucesso.');

        return redirect()->route('admin.products.index');
    }
    public function render()
    {
        $categories = Category::where('active', true)->orderBy('name')->get();
        return view('livewire.admin.products.create-product', compact('categories'));
    }
}
