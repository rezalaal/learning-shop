<?php

namespace App\Livewire;

use App\Models\Cart;
use Livewire\Attributes\On;
use Livewire\Component;

class UserCart extends Component
{
    public $counter = 0;
    public $isOpenModal = false;
    
    #[On('order-created')]
    public function closeModal() {
        $this->isOpenModal = false;
    }
    public function toggleCartModal()
    {
        info('close modal called');
        $this->isOpenModal = !$this->isOpenModal;
    }

    #[On('cart-updated')]
    public function refreshCounter()
    {
        $this->counter = Cart::where('user_id', auth()->id())->count();
    }

    public function mount()
    {
        if (auth()->user()) {
            $this->counter = Cart::where('user_id', auth()->id())->count();
        }        
    }

    public function render()
    {
        return view('livewire.user-cart');
    }
}
