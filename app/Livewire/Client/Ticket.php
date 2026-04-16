<?php

namespace App\Livewire\Client;

use Livewire\Component;
use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Writer\PngWriter;

class Ticket extends Component
{
    public $ticketData;
    public $qrCode;
    
    public function mount()
    {
        $this->ticketData = session('booking_data');
        
        if (!$this->ticketData) {
            return redirect()->route('home');
        }
        
        $result = Builder::create()
            ->writer(new PngWriter())
            ->data($this->ticketData['ticket_code'])
            ->size(200)
            ->build();
        
        $this->qrCode = base64_encode($result->getString());
    }
    
    public function render()
    {
        return view('livewire.client.ticket')->layout('layouts.app_index');
    }
}