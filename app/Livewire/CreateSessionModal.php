<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Hall;
use App\Models\Film;
use Livewire\Attributes\On;

class CreateSessionModal extends Component
{
    public $showModal = false;
    public $filmId;
    public $filmTitle;
    public $halls;
    public $hallId;
    public $hallName;
    public $startTime = '00:00';
    public $filmList;

    #[On('openCreateSessionDraft')]
    public function openModalWithData($filmId = null, $filmTitle = null, $hallId = null, $hallName = null)
    {
        $this->refreshHalls();
        $this->refreshFilms();

        if ($filmId !== null) {
            $this->filmId = (int) $filmId;
            $this->filmTitle = $filmTitle;
        }

        if ($hallId !== null) {
            $this->hallId = (int) $hallId;
            $this->hallName = $hallName;
        }

        $this->showModal = true;
    }

    public function mount()
    {
        $this->refreshHalls();
        $this->refreshFilms();
    }

    public function refreshHalls()
    {
        $this->halls = Hall::all();
    }

    public function refreshFilms()
    {
        $this->filmList = Film::all();
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->reset(['filmId', 'filmTitle', 'hallId', 'hallName', 'startTime']);
    }

    public function updatedHallId($value)
    {
        $hall = Hall::find($value);
        $this->hallName = $hall ? $hall->title_hall : null;
    }

    public function addSeanseDraft()
    {
        $this->validate([
            'hallId' => 'required|exists:halls,id',
            'filmId' => 'required|exists:films,id',
            'startTime' => 'required|date_format:H:i'
        ]);

        $this->dispatch('addSessionDraft',
            filmId: $this->filmId,
            filmTitle: $this->filmTitle,
            hallId: $this->hallId,
            hallName: $this->hallName,
            startTime: $this->startTime
        );

        $this->closeModal();
    }

    public function render()
    {
        return view('livewire.create-session-modal');
    }
}