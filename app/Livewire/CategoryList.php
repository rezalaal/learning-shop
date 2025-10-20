<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Category;

class CategoryList extends Component
{

    public $categories;

    public function showProducts($categoryId)
    {
        $this->categories = Category::all();
        $this->dispatch('show-category-items', id: $categoryId)->to(Products::class);
    }

    public function mount()
    {
        $this->categories = Category::all();
    }
    public function render()
    {
        return view('livewire.category-list',[
            'items' => $this->categories
        ]);
    }
}
