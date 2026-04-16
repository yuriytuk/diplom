<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Hall;
use App\Models\Film;
use App\Models\FilmSession;
use Carbon\Carbon;
use Exception;
use Livewire\Attributes\On;

class DeleteModal extends Component
{
    public $showModal = false;
    public $modalType; // 'hall', 'film', 'session'
    public $itemId;
    public $itemName;
    public $sessionTime;

    #[On('openDeleteHallModal')]
    public function openModalHall($hallId, $hallName)
    {
        $this->modalType = 'hall';
        $this->itemId = $hallId;
        $this->itemName = $hallName;
        $this->sessionTime = null;
        $this->showModal = true;
    }

    #[On('openDeleteFilmModal')]
    public function openModalFilm($filmId, $filmTitle)
    {
        $this->modalType = 'film';
        $this->itemId = $filmId;
        $this->itemName = $filmTitle;
        $this->sessionTime = null;
        $this->showModal = true;
    }

    #[On('openDeleteSessionDraft')]
    public function openModalSession($sessionId, $filmTitle, $sessionTime)
    {
        $this->modalType = 'session';
        $this->itemId = $sessionId;
        $this->itemName = $filmTitle;
        $this->sessionTime = $sessionTime;
        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->reset(['modalType', 'itemId', 'itemName', 'sessionTime']);
    }

    public function deleteItem()
    {
        try {
            if ($this->modalType === 'hall') {
                $hall = Hall::findOrFail($this->itemId);
                $hall->delete();
                $this->dispatch('hallDeleted');
                $message = 'Зал "' . $this->itemName . '" успешно удалён!';
            } elseif ($this->modalType === 'film') {
                $film = Film::findOrFail($this->itemId);
                
                // Удаляем все сеансы этого фильма на сегодня
                FilmSession::where('film_id', $film->id)
                    ->whereDate('start_time', Carbon::today())
                    ->delete();
                
                $film->delete();
                $this->dispatch('filmDeleted');
                $message = 'Фильм "' . $this->itemName . '" и его сеансы на сегодня успешно удалены!';
            } elseif ($this->modalType === 'session') {
                $this->dispatch('deleteSessionDraft', sessionId: $this->itemId);
                $message = 'Сеанс "' . $this->itemName . '" в ' . $this->sessionTime . ' будет удалён';
            }

            $this->closeModal();
            $this->dispatch('showMessage', type: 'success', message: $message);
        } catch (Exception $e) {
            $this->dispatch('showMessage', type: 'error', message: 'Ошибка: ' . $e->getMessage());
        }
    }

    public function render()
    {
        return view('livewire.modal.delete-modal');
    }
}