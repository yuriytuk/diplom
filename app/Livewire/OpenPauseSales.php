<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Hall;
use Livewire\Attributes\On;

class OpenPauseSales extends Component
{
    public $hallId = null;
    public $isActive = false;
    public $hasHalls = false;
    public $errorMessage = '';

    public function mount()
    {
        $this->refresh();
    }

    #[On('hallCreated')]
    #[On('hallDeleted')]
    public function refresh()
    {
        $this->hasHalls = Hall::exists();

        if (!$this->hasHalls) {
            $this->hallId = null;
            $this->isActive = false;
            $this->errorMessage = '';
        } else {
            $this->dispatch('requestSelectedHall');
        }
    }

    #[On('selectedHallChanged')]
    public function updateSelectedHall($hallId, $isActive)
    {
        $this->hallId = $hallId;
        $this->isActive = $isActive;
        $this->errorMessage = '';
    }

    public function toggleSales()
    {
        if (!$this->hallId) {
            $this->errorMessage = 'Выберите зал в разделе "Конфигурация цен"';
            return;
        }

        $hall = Hall::find($this->hallId);
        if (!$hall) {
            $this->errorMessage = 'Зал не найден';
            return;
        }

        if ($hall->is_active) {
            $hall->deactivate();
            $this->isActive = false;
        } else {
            $hall->activate();
            $this->isActive = true;
        }

        $this->dispatch('hallActivityToggled', hallId: $hall->id, isActive: $hall->is_active);
        $this->dispatch('selectedHallChanged', hallId: $hall->id, isActive: $hall->is_active);
        $this->dispatch('refreshSessions')->to('film-session-date');
    }

    public function render()
    {
        return view('livewire.open-pause-sales');
    }
}