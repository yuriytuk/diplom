<?php

namespace App\Livewire\Client;

use Livewire\Component;
use App\Models\FilmSession;
use App\Models\Seat;
use App\Models\Reserve;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class Hall extends Component
{
    public $sessionId;
    public $session;
    public $hall;
    public $film;
    public $seatsByRow = [];
    public $selectedSeats = [];
    public $primePrice = 0;
    public $vipPrice = 0;
    
    public function mount($sessionId)
    {
        $this->sessionId = $sessionId;
        $this->loadSessionData();
        $this->loadSeats();
    }
    
    public function loadSessionData()
    {
        $this->session = FilmSession::with(['film', 'hall'])->findOrFail($this->sessionId);
        $this->film = $this->session->film;
        $this->hall = $this->session->hall;
        
        $this->primePrice = $this->hall->prime_price ?? config('cinema.default_prime_price');
        $this->vipPrice = $this->hall->vip_price ?? config('cinema.default_vip_price');
    }
    
    public function loadSeats()
    {
        $allSeats = Seat::where('hall_id', $this->hall->id)
            ->orderBy('row')
            ->orderBy('seat')
            ->get();
        
        $reservedSeats = Reserve::where('film_session_id', $this->sessionId)
            ->whereIn('status', ['reserved', 'confirmed'])
            ->pluck('seat_id')
            ->toArray();
        
        $this->seatsByRow = [];
        
        foreach ($allSeats as $seat) {
            $row = $seat->row;
            if (!isset($this->seatsByRow[$row])) {
                $this->seatsByRow[$row] = [];
            }
            
            $isReserved = in_array($seat->id, $reservedSeats);
            $isSelected = in_array($seat->id, $this->selectedSeats);
            
            $this->seatsByRow[$row][] = [
                'id' => $seat->id,
                'row' => $seat->row,
                'number' => $seat->seat,
                'type' => $seat->type,
                'is_reserved' => $isReserved,
                'is_selected' => $isSelected,
                'price' => $seat->type === 'vip' ? $this->vipPrice : $this->primePrice,
            ];
        }
    }
    
    public function toggleSeat($seatId)
    {
        try {
            $seat = Seat::findOrFail($seatId);  // ✅ Вернет 404 если не найдено
            
            if ($seat->type === 'no_chair') {
                session()->flash('error', 'Это место невозможно выбрать');
                return;
            }
            
            $isReserved = Reserve::where('film_session_id', $this->sessionId)
                ->where('seat_id', $seatId)
                ->whereIn('status', ['reserved', 'confirmed'])
                ->exists();
            
            if ($isReserved) {
                session()->flash('error', 'Место уже забронировано');
                return;
            }
            
            if (in_array($seatId, $this->selectedSeats)) {
                $this->selectedSeats = array_diff($this->selectedSeats, [$seatId]);
            } else {
                if (count($this->selectedSeats) >= config('cinema.max_seats_per_booking')) {
                    session()->flash('error', 'Максимум ' . config('cinema.max_seats_per_booking') . ' мест за раз');
                    return;
                }
                $this->selectedSeats[] = $seatId;
            }
            
            $this->loadSeats();
            } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            session()->flash('error', 'Место не найдено');
        }
    }
    
    public function goToPayment()
    {
        if (empty($this->selectedSeats)) {
            return;
        }
        
        $ticketCode = strtoupper(Str::random(10));
        
        foreach ($this->selectedSeats as $seatId) {
            $seat = Seat::find($seatId);
            
            Reserve::create([
                'user_id' => Auth::id(),
                'film_session_id' => $this->sessionId,
                'seat_id' => $seatId,
                'price' => $seat->type === 'vip' ? $this->vipPrice : $this->primePrice,
                'status' => 'reserved',
                'ticket_code' => $ticketCode,
            ]);
        }
        
        session([
            'booking_data' => [
                'ticket_code' => $ticketCode,
                'session_id' => $this->sessionId,
                'film_title' => $this->film->title,
                'hall_title' => $this->hall->title_hall,
                'start_time' => $this->session->start_time->format('H:i'),
                'selected_seats' => $this->getSelectedSeatsList(),
                'total_price' => $this->getTotalPrice()
            ]
        ]);

        return redirect()->route('payment');
    }
    
    public function getTotalPrice()
    {
        if (empty($this->selectedSeats)) {
        return 0;
        }

        // ✅ Один запрос вместо 10!
        $seats = Seat::whereIn('id', $this->selectedSeats)->get();
        
        return $seats->sum(function ($seat) {
            return $seat->getPrice();
        });
    }

    public function getSelectedSeatsList()
    {
        // ✅ Один запрос вместо 10!
        $seats = Seat::whereIn('id', $this->selectedSeats)
            ->orderBy('row')
            ->orderBy('seat')
            ->get();
        
        return $seats->map(function ($seat) {
            return [
                'id' => $seat->id,
                'row' => $seat->row,
                'seat' => $seat->seat,
                'price' => $seat->getPrice(), // используем метод модели
                'identifier' => $seat->getSeatIdentifier() // строковое представление
            ];
        })->toArray();
    }
    
    public function render()
    {        
        return view('livewire.client.hall')->layout('layouts.app_index');
    }
}