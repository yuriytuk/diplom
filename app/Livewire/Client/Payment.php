<?php

namespace App\Livewire\Client;

use Livewire\Component;
use App\Models\Reserve;

class Payment extends Component
{
    public $bookingData;
    
    public function mount()
    {
        $this->bookingData = session('booking_data');
        
        if (!$this->bookingData) {
            return redirect()->route('home');
        }
    }
    
    public function getTicket()
    {
        if (!$this->bookingData) {
            return redirect()->route('home');
        }
        
        Reserve::where('ticket_code', $this->bookingData['ticket_code'])
            ->update(['status' => 'confirmed']);
        
        return redirect()->route('ticket');
    }
    
    public function render()
    {
        return view('livewire.client.payment')->layout('layouts.app_index');
    }
}