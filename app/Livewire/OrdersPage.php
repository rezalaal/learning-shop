<?php

namespace App\Livewire;

use App\Models\Order;
use Livewire\Component;

class OrdersPage extends Component
{
    public $isModalOpen = false;
    public $orders;

    public function mount()
    {
        $this->orders = Order::where('user_id', auth()->id())->orderBy('id', 'DESC')->get();
    }

    public function toggleOrdersModal()
    {
        $this->isModalOpen = !$this->isModalOpen;
    }


    public function render()
    {
        return view('livewire.orders-page',[
            'items' => $this->orders
        ]);
    }
}
