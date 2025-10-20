<?php

namespace App\Livewire;

use App\Enums\OrderStatus;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use Livewire\Component;

class RegisterCart extends Component
{

    public $step = 1;
    public $address;


    public function stepTwo()
    {
        $this->address = auth()->user()->address;
        $this->step = 2;
    }

    public function saveAddress()
    {
        $user = auth()->user();
        $user->address = $this->address;
        $user->save();

    }

    public function editAddress()
    {
        $user = auth()->user();
        $user->address = null;
        $user->save();
        $this->address = null;
    }

    public function stepThree()
    {
        $this->step = 3;
    }

    public function addCartToOrder()
    {
        $carts = Cart::with('product')->where('user_id', auth()->id())->get();
        $sum_items = 0;
        $sum_prices = 0;
        foreach($carts as $cart) {
            $sum_items += $cart->quantity;
            $sum_prices += $cart->product->price;
        }


        $order = new Order();
        $order->payment_type = 'offline'; // پس پرداخت
        $order->user_id = auth()->id();
        $order->items_count = $sum_items;
        $order->sum_price = $sum_prices;
        $order->status = OrderStatus::Pending->value;
        if($order->save()) {
            
            foreach($carts as $cart) {
                $orderItem = new OrderItem();
                $orderItem->order_id = $order->id;
                $orderItem->product_id = $cart->product_id;
                $orderItem->quantity = $cart->quantity;
                if($orderItem->save())
                {
                    $cart->delete();
                }else{
                    info('could not delete cart');
                }
                
            }
        }else{
            info('could not create new order');
        }
        $this->dispatch('order-created');
    }

    public function render()
    {
        return view('livewire.register-cart', [
            'step' => $this->step
        ]);
    }
}
