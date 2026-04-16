<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Hall;
use Livewire\Attributes\On;

class HallList extends Component
{
    public $halls;
    
    public function mount()
    {
        $this->refreshHalls();
    }
    
    #[On('hallCreated')]
    #[On('hallDeleted')]
    public function refreshHalls()
    {
        $this->halls = Hall::all();
    }

    public function render()
    {
        return view('livewire.hall-list');
    }
}