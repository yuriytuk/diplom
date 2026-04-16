<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Hall;
use Livewire\Attributes\On;

class CreateHall extends Component
{
    public $showModal = false;
    public $name = '';
    public $errorMessage = '';
    public $successMessage = '';

    protected $rules = [
        'name' => 'required|string|max:255|unique:halls,title_hall',
    ];

    protected $messages = [
        'name.required' => 'Пожалуйста, заполните это поле',
        'name.unique' => 'Зал с таким названием уже существует',
    ];

    #[On('openCreateHallModal')]
    public function openCreateHallModal()
    {
        $this->resetForm();
        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->resetForm();
    }

    public function resetForm()
    {
        $this->reset('name', 'errorMessage', 'successMessage');
        $this->resetValidation();
    }
    
    public function saveHall()
    {
        $this->validate();

        try {
            $hall = Hall::create([
                'title_hall' => $this->name,
                'rows' => 10,
                'seats_per_row' => 8,
                'vip_price' => 300,
                'prime_price' => 100,
                'is_active' => false,
            ]);

            $this->successMessage = 'Зал "' . $this->name . '" успешно создан!';
            $this->name = '';

            $this->dispatch('hallCreated', hallId: $hall->id, hallName: $hall->title_hall);
            $this->dispatch('hallIsActive', hallId: $hall->id, hallActive: $hall->is_active);
            
        } catch (\Exception $e) {
            $this->errorMessage = 'Ошибка при создании зала: ' . $e->getMessage();
        }

        $this->closeModal();
    }

    public function render()
    {
        return view('livewire.modal.create-hall');
    }
}