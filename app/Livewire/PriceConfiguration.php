<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Hall;
use Livewire\Attributes\On;

class PriceConfiguration extends Component
{
    public $halls;
    public $selectedHallId;
    public $primePrice = 0;
    public $vipPrice = 350;
    public $successMessage = '';

    public function mount()
    {
        $this->refreshHalls();
    }

    #[On('hallCreated')]
    public function onHallCreated($hallId, $hallName)
    {
        $this->refreshHalls();
        $this->selectedHallId = $hallId;
        $this->loadHallPrices();
        $this->sendSelectedHall();
    }

    #[On('hallDeleted')]
    public function refreshHalls()
    {
        $this->halls = Hall::all();

        if ($this->halls->count() > 0) {
            if (!$this->selectedHallId || !$this->halls->contains('id', $this->selectedHallId)) {
                $this->selectedHallId = $this->halls->first()->id;
                $this->loadHallPrices();
            }
            $this->sendSelectedHall();
        } else {
            $this->selectedHallId = null;
            $this->sendSelectedHall();
        }
    }

    public function updatedSelectedHallId()
    {
        $this->loadHallPrices();
        $this->sendSelectedHall();
    }

    public function loadHallPrices()
    {
        if ($this->selectedHallId) {
            $hall = Hall::find($this->selectedHallId);
            if ($hall) {
                $this->primePrice = $hall->prime_price ?? config('cinema.default_prime_price');
                $this->vipPrice = $hall->vip_price ?? config('cinema.default_vip_price');
            }
        }
    }

    public function updatePrices()
    {
        $this->validate([
            'primePrice' => 'required|integer|min:0',
            'vipPrice' => 'required|integer|min:0',
        ]);

        if ($this->selectedHallId) {
            $hall = Hall::find($this->selectedHallId);
            if ($hall) {
                $hall->update([
                    'prime_price' => $this->primePrice,
                    'vip_price' => $this->vipPrice,
                ]);

                $this->successMessage = "Цены установлены!";
                $this->dispatch('clearSuccessMessage');
            }
        }
    }

    #[On('clearSuccessMessage')]
    public function clearSuccessMessage()
    {
        $this->successMessage = '';
    }

    #[On('requestSelectedHall')]
    public function sendSelectedHall()
    {
        if ($this->selectedHallId) {
            $hall = Hall::find($this->selectedHallId);
            if ($hall) {
                $this->dispatch('selectedHallChanged', hallId: $hall->id, isActive: $hall->is_active);
            }
        } else {
            $this->dispatch('selectedHallChanged', hallId: null, isActive: false);
        }
    }

    public function render()
    {
        return view('livewire.price-configuration');
    }
}