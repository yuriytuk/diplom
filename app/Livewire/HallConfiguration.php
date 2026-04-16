<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Hall;
use App\Models\Seat;
use Livewire\Attributes\On;

class HallConfiguration extends Component
{
    public $halls;
    public $selectedHallId;
    public $draftRows = 10;
    public $draftSeatsPerRow = 8;
    public $draftLayout = [];
    public $originalRows = 10;
    public $originalSeatsPerRow = 8;
    public $originalLayout = [];
    public $hasChanges = false;
    
    public function mount()
    {
        $this->refreshHalls();
        
        if ($this->halls->count() > 0) {
            $this->selectedHallId = $this->halls->first()->id;
            $this->loadHallData();
        }
    }
    
    #[On('hallCreated')]
    #[On('hallDeleted')]
    public function refreshHalls()
    {
        $this->halls = Hall::all();

        if ($this->halls->count() > 0) {
            $this->selectedHallId = $this->halls->first()->id;
            $this->loadHallData();
        }
    }
    
    public function updatedSelectedHallId()
    {
        $this->loadHallData();
    }
    
    public function loadHallData()
    {        
        if ($this->selectedHallId) {
            $hall = Hall::find($this->selectedHallId);
            if ($hall) {
                $this->originalRows = $hall->rows;
                $this->originalSeatsPerRow = $hall->seats_per_row;
                $this->draftRows = $this->originalRows;
                $this->draftSeatsPerRow = $this->originalSeatsPerRow;
                $this->loadOriginalLayout();
                $this->draftLayout = $this->originalLayout;
                $this->hasChanges = false;
            }
        }
    }
    
    public function loadOriginalLayout()
    {
        if ($this->selectedHallId) {
            $hall = Hall::find($this->selectedHallId);
            if ($hall) {
                $seats = $hall->seats()
                    ->orderBy('row')
                    ->orderBy('seat')
                    ->get();
                
                $this->originalLayout = [];
                foreach ($seats as $seat) {
                    $this->originalLayout[$seat->row][$seat->seat] = $seat->type;
                }
            }
        }
    }
    
    public function updatedDraftRows()
    {
        $this->regenerateDraftLayout();
        $this->checkForChanges();
    }
    
    public function updatedDraftSeatsPerRow()
    {
        $this->regenerateDraftLayout();
        $this->checkForChanges();
    }
    
    public function regenerateDraftLayout()
    {
        $newLayout = [];
        
        if (empty($this->draftRows) || $this->draftRows == 0) {
            return;
        }
        if (empty($this->draftSeatsPerRow) || $this->draftSeatsPerRow == 0) {
            return;
        }

        for ($row = 1; $row <= $this->draftRows; $row++) {
            for ($seat = 1; $seat <= $this->draftSeatsPerRow; $seat++) {
                if (isset($this->originalLayout[$row][$seat])) {
                    $newLayout[$row][$seat] = $this->originalLayout[$row][$seat];
                } elseif (isset($this->draftLayout[$row][$seat])) {
                    $newLayout[$row][$seat] = $this->draftLayout[$row][$seat];
                } else {
                    $newLayout[$row][$seat] = 'prime';
                }
            }
        }
        
        $this->draftLayout = $newLayout;
    }
    
    public function toggleSeatType($row, $seat)
    {
        if (!isset($this->draftLayout[$row][$seat])) {
            return;
        }
        
        $types = ['prime', 'vip', 'no_chair'];
        $currentType = $this->draftLayout[$row][$seat];
        $currentIndex = array_search($currentType, $types);
        $nextIndex = ($currentIndex + 1) % count($types);
        
        $this->draftLayout[$row][$seat] = $types[$nextIndex];
        $this->checkForChanges();
    }
    
    public function checkForChanges()
    {
        $this->hasChanges = false;
        
        if ($this->draftRows != $this->originalRows || 
            $this->draftSeatsPerRow != $this->originalSeatsPerRow) {
            $this->hasChanges = true;
            return;
        }
        
        foreach ($this->draftLayout as $row => $seats) {
            foreach ($seats as $seat => $type) {
                if (!isset($this->originalLayout[$row][$seat]) || 
                    $this->originalLayout[$row][$seat] != $type) {
                    $this->hasChanges = true;
                    return;
                }
            }
        }
    }
    
    public function saveChanges()
    {
        $this->validate([
            'draftRows' => 'required|integer|min:1|max:50',
            'draftSeatsPerRow' => 'required|integer|min:1|max:50',
        ]);
        
        if ($this->selectedHallId) {
            $hall = Hall::find($this->selectedHallId);
            if ($hall) {
                \DB::beginTransaction();
                try {
                    $hall->update([
                        'rows' => $this->draftRows,
                        'seats_per_row' => $this->draftSeatsPerRow,
                    ]);
                    
                    $hall->seats()->delete();
                    
                    $seatsData = [];
                    foreach ($this->draftLayout as $row => $seats) {
                        foreach ($seats as $seatNumber => $type) {
                            $seatsData[] = [
                                'hall_id' => $hall->id,
                                'row' => $row,
                                'seat' => $seatNumber,
                                'type' => $type,
                                'created_at' => now(),
                                'updated_at' => now(),
                            ];
                        }
                    }
                    
                    Seat::insert($seatsData);
                    
                    \DB::commit();
                    
                    $this->originalRows = $this->draftRows;
                    $this->originalSeatsPerRow = $this->draftSeatsPerRow;
                    $this->originalLayout = $this->draftLayout;
                    $this->hasChanges = false;
                    
                    $this->js("console.log('Конфигурация зала сохранена!');");
                    
                } catch (\Exception $e) {
                    \DB::rollback();
                    $this->js("console.log('Ошибка при сохранении: " . addslashes($e->getMessage()) . "');");
                }
            }
        }
    }
    
    public function cancelChanges()
    {
        $this->draftRows = $this->originalRows;
        $this->draftSeatsPerRow = $this->originalSeatsPerRow;
        $this->draftLayout = $this->originalLayout;
        $this->hasChanges = false;
        
        $this->js("console.log('Изменения отменены');");
    }

    public function render()
    {
        return view('livewire.hall-configuration');
    }
}