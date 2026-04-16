<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Film;
use Livewire\Attributes\On;

class FilmListSettings extends Component
{
    public $films;
    
    #[On('filmCreated')]
    #[On('filmDeleted')]
    public function refreshFilms()
    {
        $this->films = Film::all();
    }

    public function mount()
    {
        $this->refreshFilms();
    }

    public function render()
    {
        return view('livewire.film-list-settings');
    }
}