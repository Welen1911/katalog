<?php

namespace App\Livewire\Admin\Categories;

use Livewire\Component;
use App\Models\Category;
use Illuminate\Support\Str;

class EditCategory extends Component
{
    public Category $category;

    public $name;
    public $slug;
    public $description;
    public $active = true;

    protected function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:categories,slug,' . $this->category->id,
            'description' => 'nullable|string',
            'active' => 'boolean',
        ];
    }

    public function mount(Category $category)
    {
        $this->category = $category;
        $this->name = $category->name;
        $this->slug = $category->slug;
        $this->description = $category->description;
        $this->active = $category->active;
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

        $this->category->update([
            'name' => $this->name,
            'slug' => $this->slug,
            'description' => $this->description,
            'active' => $this->active,
        ]);

        $this->emit('categoryUpdated');

        session()->flash('message', 'Categoria atualizada.');

        return redirect()->route('admin.categories.index');
    }

    public function render()
    {
        return view('livewire.admin.categories.edit-category');
    }
}
