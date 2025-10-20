<?php

namespace App\Livewire;

use App\Models\Cart;
use Livewire\Attributes\On;
use Livewire\Component;


class ShowCartItems extends Component
{

    public $cartItems;

    #[On('cart-updated')]
    public function refreshCartItems()
    {
        $this->cartItems = Cart::with('user','product')->where('user_id', auth()->id())->get();
    }

    public function mount()
    {
        $this->cartItems = Cart::with('user','product')->where('user_id', auth()->id())->get();
        info("cart items");
        info($this->cartItems);
    }
    public function render()
    {
        return view('livewire.show-cart-items',[
            'items' => $this->cartItems
        ]);
    }
}
