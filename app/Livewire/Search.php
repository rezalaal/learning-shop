<?php

namespace App\Livewire;

use Livewire\Component;

class Search extends Component
{

    public $query;

    public function updatedQuery()
    {
        $this->dispatch('searching', query: $this->query)->to(Products::class);
    }

    public function render()
    {
        return view('livewire.search');
    }
}
