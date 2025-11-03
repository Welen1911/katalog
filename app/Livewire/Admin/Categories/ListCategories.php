<?php

namespace App\Livewire\Admin\Categories;

use Livewire\Component;
use App\Models\Category;
use Livewire\WithPagination;

class ListCategories extends Component
{
    use WithPagination;

    protected $paginationTheme = 'tailwind';

    public $search = '';

    protected $listeners = ['categoryCreated' => '$refresh', 'categoryUpdated' => '$refresh'];

    public function render()
    {
        $query = Category::query();

        if ($this->search) {
            $query->where('name', 'like', "%{$this->search}%");
        }

        $categories = $query->orderBy('created_at', 'desc')->paginate(10);

        return view('livewire.admin.categories.list-categories', compact('categories'));
    }

    public function toggleActive($id)
    {
        $category = Category::findOrFail($id);
        $category->active = !$category->active;
        $category->save();
    }

    public function delete($id)
    {
        $category = Category::findOrFail($id);
        $category->delete();
        $this->resetPage();
    }
}
