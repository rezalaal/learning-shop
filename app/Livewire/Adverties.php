<?php

namespace App\Livewire;

use App\Models\Adverties as ModelsAdverties;
use Livewire\Component;

class Adverties extends Component
{
    public $adverties;
    public function mount()
    {
        $this->adverties = ModelsAdverties::all();
        
    }

    public function render()
    {
        return view('livewire.adverties');
    }
}
