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
        
        $this->primePrice = $this->hall->prime_price ?? 150;
        $this->vipPrice = $this->hall->vip_price;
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
        $seat = Seat::find($seatId);
        
        if ($seat->type === 'no_chair') {
            return;
        }
        
        $isReserved = Reserve::where('film_session_id', $this->sessionId)
            ->where('seat_id', $seatId)
            ->whereIn('status', ['reserved', 'confirmed'])
            ->exists();
        
        if ($isReserved) {
            return;
        }
        
        if (in_array($seatId, $this->selectedSeats)) {
            $this->selectedSeats = array_diff($this->selectedSeats, [$seatId]);
        } else {
            $this->selectedSeats[] = $seatId;
        }
        
        $this->loadSeats();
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
        $total = 0;
        foreach ($this->selectedSeats as $seatId) {
            $seat = Seat::find($seatId);
            if ($seat) {
                $total += $seat->type === 'vip' ? $this->vipPrice : $this->primePrice;
            }
        }
        return $total;
    }
    
    public function getSelectedSeatsList()
    {
        $list = [];
        foreach ($this->selectedSeats as $seatId) {
            $seat = Seat::find($seatId);
            if ($seat) {
                $list[] = [
                    'id' => $seat->id,
                    'row' => $seat->row,
                    'seat' => $seat->seat,
                    'price' => $seat->type === 'vip' ? $this->vipPrice : $this->primePrice
                ];
            }
        }
        return $list;
    }
    
    public function render()
    {        
        return view('livewire.client.hall')->layout('layouts.app_index');
    }
}