<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Film;
use Livewire\WithPagination;
use Livewire\Attributes\On;

class FilmList extends Component
{
    use WithPagination;
    
    public $films;
    public $search = '';
    public $perPage = 10;
    public $sortField = 'title';
    public $sortDirection = 'asc';
    
    protected $queryString = ['search', 'sortField', 'sortDirection'];

    #[On('createFilm')]
    #[On('deleteFilm')]
    public function refreshFilm()
    {
        $this->films = Film::all();
    }

    public function sortBy($field)
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $field;
            $this->sortDirection = 'asc';
        }
    }
    
    public function deleteFilm($id)
    {
        $film = Film::findOrFail($id);
        $film->delete();
        session()->flash('message', 'Фильм успешно удален');
    }
    
    public function render()
    {
        return view('livewire.film-list', [
            'films' => Film::when($this->search, function ($query) {
                $query->where('title', 'like', '%' . $this->search . '%')
                    ->orWhere('description', 'like', '%' . $this->search . '%')
                    ->orWhere('country', 'like', '%' . $this->search . '%');
            })
            ->orderBy($this->sortField, $this->sortDirection)
            ->paginate($this->perPage)
        ]);
    }
}