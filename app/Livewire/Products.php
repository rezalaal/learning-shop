<?php

namespace App\Livewire;

use App\Models\Product;
use Livewire\Attributes\On;
use Livewire\Component;
use phpDocumentor\Reflection\Types\Null_;

class Products extends Component
{

    public $products;

    #[On('show-category-items')]
    public function showCategoryItems($id)
    {
        info('products sensed a click'. $id);
        $this->products = Product::with('media', 'category')->where('category_id', $id)->get();
    }

    #[On('searching')]
    public function updateProductList($query)
    {
        $this->products = Product::with('media', 'category')
            ->where('title', 'LIKE', '%'.$query.'%')
            ->get();
    }
    


    public function mount()
    {
        $this->products = Product::with('media', 'category')->get();
    }

    public function render()
    {
        info('rendered');
        return view('livewire.products',[
            'items' => $this->products,
        ]);
    }
}
