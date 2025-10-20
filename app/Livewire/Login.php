<?php

namespace App\Livewire;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\Attributes\Validate;


class Login extends Component
{
    public $openModal = false;

    #[Validate('required|email')]
    public $email;

    #[Validate('required|min:4')]
    public $password;

    public function check()
    {
        $validated = $this->validate();
        if(Auth::attempt($validated)) {
            session()->regenerate();
            $this->openModal = false;
        }else{
            session()->flash('error', 'incorrect username or password');
        }
        
    }

    public function signout()
    {
        Auth::logout();
        session()->invalidate();
    } 

    public function toggleModal()
    {
        $this->openModal = !$this->openModal;
    }

    public function render()
    {
        return view('livewire.login');
    }
}
