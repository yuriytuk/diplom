<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Film;
use Livewire\WithFileUploads;
use Livewire\Attributes\On;

class FilmForm extends Component
{
    use WithFileUploads;
    
    public $showModal = false;
    public $film;
    public $filmId;
    public $title;
    public $description;
    public $country;
    public $duration;
    public $poster;
    public $posterPreview;
    
    protected $rules = [
        'title' => 'required|string|max:255',
        'description' => 'required|string',
        'country' => 'required|string|max:100',
        'duration' => 'required|integer|min:1',
        'poster' => 'nullable|image|max:2048'
    ];
    
    public function mount($filmId = null)
    {
        if ($filmId) {
            $this->loadFilm($filmId);
        }
    }

    #[On('openCreateFilmModal')]
    public function openCreateFilmModal()
    {
        $this->resetForm();
        $this->showModal = true;
    }

    #[On('editFilm')]
    public function loadFilm($data)
    {
        $id = is_array($data) ? $data['id'] : $data;
        $this->film = Film::findOrFail($id);
        $this->filmId = $this->film->id;
        $this->title = $this->film->title;
        $this->description = $this->film->description;
        $this->country = $this->film->country;
        $this->duration = $this->film->duration;
        $this->posterPreview = $this->film->poster ? asset('storage/' . $this->film->poster) : null;
        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->resetForm();
    }
        
    public function saveFilm()
    {
        $this->validate();
        
        $data = [
            'title' => $this->title,
            'description' => $this->description,
            'country' => $this->country,
            'duration' => $this->duration,
        ];
        
        if ($this->poster) {
            if ($this->film && $this->film->poster) {
                \Storage::disk('public')->delete($this->film->poster);
            }
            $path = $this->poster->store('posters', 'public');
            $data['poster'] = $path;
        }
        
        if ($this->film) {
            $this->film->update($data);
            $message = 'Фильм обновлен';
        } else {
            $film = Film::create($data);
            $this->filmId = $film->id;
            $this->film = $film;
            $message = 'Фильм создан';
            $this->dispatch('filmCreated');
        }
        
        $this->reset(['poster']);
        $this->posterPreview = $this->film->poster ? asset('storage/' . $this->film->poster) : null;
        
        session()->flash('message', $message);
        $this->closeModal();
    }
    
    public function resetForm()
    {
        $this->reset([
            'film', 'filmId', 'title', 'description', 
            'country', 'duration', 'poster', 'posterPreview'
        ]);
        $this->resetErrorBag();
    }
    
    public function render()
    {
        return view('livewire.modal.film-form');
    }
}