<?php

namespace App\Livewire;

use App\Models\Cart;
use Livewire\Component;
use Livewire\Attributes\Validate;

class AddToCart extends Component
{
    #[Validate('required|integer|exists:products,id')]
    public $productId;

    public $has_product = false;

    public $quantity;

    public function mount()
    {
        $cart = $this->currentProduct();

        if($cart) {
            $this->has_product = true;
            $this->quantity = $cart->quantity;
        }
    }

    public function currentProduct()
    {
        return Cart::where([
            'product_id'=> $this->productId,
            'user_id' => auth()->id()            
        ])->first();
    }

    public function add()
    {
        $this->validate();
        if(auth()->check()) {
            Cart::firstOrCreate([
                'product_id' => $this->productId,
                'user_id' => auth()->id()
            ]);
            $this->has_product = true;
            $this->quantity = 1;
            $this->dispatch('cart-updated');
        }else{
            session()->flash('error', 'جهت ثبت سفارش لاگین کنید');
        }
    }

    public function up()
    {
        $cart = $this->currentProduct();
        if($cart) {
            $cart->quantity++;
            $this->quantity = $cart->quantity;
            $cart->save();
        }
        $this->dispatch(event: 'cart-updated');

    }

    public function down()
    {
        $cart = $this->currentProduct();
        if($cart) {
            $cart->quantity--;
            if($cart->quantity<=0) {
                $cart->delete();
                $this->has_product = false;
                $this->dispatch('cart-updated');
            }else{
                $this->quantity = $cart->quantity;
                $cart->save();
                $this->dispatch(event: 'cart-updated');
            }
            
        }
    }

    public function render()
    {
        return view('livewire.add-to-cart');
    }
}
