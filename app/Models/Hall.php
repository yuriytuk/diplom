<?php

namespace App\Models;

use Livewire\Livewire;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Hall extends Model
{
    use HasFactory;

    protected $fillable = [
        'title_hall', // название зала
        'vip_price', // цена за vip место
        'prime_price', // цена за обычное место
        'is_active' // активен ли зал
    ];

    public function seats()
    {
        return $this->hasMany(Seat::class); // один ко многим. Зал имеет много мест.
    }

    public function sessions()
    {
        return $this->hasMany(FilmSession::class); // один ко многим. Зал имеет много сеансов фильмов.
    }

    public static function createWithSeats($title, $rows, $seatsPerRow, $vipPrice, $primePrice, $isActive = false)
    {
        $hall = self::create([
            'title_hall' => $title, // залу присваивается название
            'vip_price' => $vipPrice, // vip место получает цену
            'prime_price' => $primePrice, // обычно место получает цену
            'is_active' => $isActive // активность зала
        ]);

        $hall->generateSeats($rows, $seatsPerRow); // создаётся зал с рядами и местами в рядах.
        return $hall;
    }

    // Создание мест для зала
    // app/Models/Hall.php
    public function generateSeats($rows = null, $seatsPerRow = null)
    {
        $rows = $rows ?? $this->rows;
        $seatsPerRow = $seatsPerRow ?? $this->seats_per_row;
        
        $seatsData = [];
        for ($row = 1; $row <= $rows; $row++) {
            for ($seatNumber = 1; $seatNumber <= $seatsPerRow; $seatNumber++) {
                // Проверяем, существует ли уже это место
                $existingSeat = Seat::where('hall_id', $this->id)
                    ->where('row', $row)
                    ->where('seat', $seatNumber)
                    ->first();
                
                if (!$existingSeat) {
                    $seatsData[] = [
                        'hall_id' => $this->id,
                        'row' => $row,
                        'seat' => $seatNumber,
                        'type' => 'prime', // По умолчанию обычное место
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }
            }
        }
        
        if (!empty($seatsData)) {
            Seat::insert($seatsData);
        }
        
        // Удаляем лишние места, если уменьшили размеры
        Seat::where('hall_id', $this->id)
            ->where(function($query) use ($rows, $seatsPerRow) {
                $query->where('row', '>', $rows)
                    ->orWhere('seat', '>', $seatsPerRow);
            })->delete();
    }

    public function getSeatingLayout()
    {
        $seats = $this->seats()
            ->orderBy('row') // сортировка рядов
            ->orderBy('seat') // сортировка мест в ряду
            ->get();
            
        $layout = []; // массив для отображения схемы мест зала
        foreach ($seats as $seat) {
            $layout[$seat->row][$seat->seat] = $seat;
        }
        
        return $layout;
    }

    public function getRowsCount()
    {
        return $this->seats()->max('row'); // количество рядов
    }

    public function getSeatsPerRow()
    {
        return $this->seats()->where('row', 1)->count(); // количество мест в ряду
    }

    public function getPriceForType($type)
    {
        return $type === 'vip' ? $this->vip_price : $this->prime_price; // получение цены за место
    }

    public function activate()
    {
        $this->update(['is_active' => true]); // активация зала
        //Livewire::dispatch('hallActivityToggled'); // отправка в шаблон
        return $this;
    }

    public function deactivate()
    {
        $this->update(['is_active' => false]); // деактивация зала
        //Livewire::dispatch('hallActivityToggled'); // отправка в шаблон
        return $this;
    }

    public function isActive()
    {
        return $this->is_active === true; // проверка активности
    }

    public function isInactive()
    {
        return $this->is_active === false; // проверка неактивности
    }
}