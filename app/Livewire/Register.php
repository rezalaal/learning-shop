<?php

namespace App\Livewire;

use Livewire\Attributes\Validate;
use Livewire\Component;
use App\Models\User;
use Exception;

class Register extends Component
{

    public $registered = false;
    public $openModal = false;

    #[Validate('required|min:4')]
    public $name;

    #[Validate('required|email')]
    public $email;

    #[Validate('required|min:4')]
    public $password;

    #[Validate('required|min:4|confirmed:password')]
    public $confirm;
    public function register()
    {
        $validated = $this->validate();
        try {
            User::firstOrCreate($validated);
            $this->registered = true;
        }catch(Exception $e) {
            throw new Exception($e->getMessage());
        }
        
    }

    public function toggleModal()
    {
        $this->openModal = !$this->openModal;
    }

    
    public function render()
    {
        return view('livewire.register');
    }
}
