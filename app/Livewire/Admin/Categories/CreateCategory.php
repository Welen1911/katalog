<?php

namespace App\Livewire\Admin\Categories;

use Livewire\Component;
use App\Models\Category;
use Illuminate\Support\Str;

class CreateCategory extends Component
{
    public $name;
    public $slug;
    public $description;
    public $active = true;

    protected $rules = [
        'name' => 'required|string|max:255',
        'slug' => 'nullable|string|max:255|unique:categories,slug',
        'description' => 'nullable|string',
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

        $category = Category::create([
            'name' => $this->name,
            'slug' => $slug,
            'description' => $this->description,
            'active' => $this->active,
        ]);

        $this->reset(['name','slug','description','active']);

        $this->emit('categoryCreated');

        session()->flash('message', 'Categoria criada com sucesso.');

        return redirect()->route('admin.categories.index');
    }
    public function render()
    {
        return view('livewire.admin.categories.create-category');
    }
}
