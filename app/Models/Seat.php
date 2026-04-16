<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Seat extends Model
{
    use HasFactory;

    protected $fillable = [
        'hall_id', // id зала
        'row', // ряд
        'seat', // место
        'type' // тип места
    ];

    protected $attributes = [
        'type' => 'prime',
    ];

    public function hall()
    {
        return $this->belongsTo(Hall::class); // один к одному. Зал может иметь только свои места
    }

    public function reserves()
    {
        return $this->hasMany(Reserve::class); // бронирование мест.
    }

    // Циклическое изменение типа места
    public function cycleSeatType()
    {
        $nextType = match($this->type) {
            'prime' => 'vip',
            'vip' => 'no_chair',
            'no_chair' => 'prime',
            default => 'prime'
        };
        
        $this->update(['type' => $nextType]);
        return $this;
    }

    // Цвет места в зависимости от его типа
    public function getColor()
    {
        return match($this->type) {
            'prime' => 'gray',
            'vip' => 'green',
            'no_chair' => 'transparent',
            default => 'gray'
        };
    }

    public function getCssClass()
    {
        return 'seat-' . $this->type; // Получить CSS класс места
    }

    public function getPrice()
    {
        return $this->type === 'vip' ? $this->hall->vip_price : $this->hall->prime_price; // цена места
    }

    public function isBookable()
    {
        return $this->type !== 'no_chair'; // проверка места на бронирование
    }

    // Проверка доступности места для сеанса
    public function isAvailableForSession($sessionId)
    {
        return !$this->reserves()
            ->where('film_session_id', $sessionId)
            ->whereIn('status', ['reserved', 'confirmed'])
            ->where(function($q) {
                $q->whereNull('expires_at')
                ->orWhere('expires_at', '>', now());
            })
            ->exists();
    }

    public function getSeatIdentifier()
    {
        return "Ряд {$this->row}, Место {$this->seat}"; // идентификация места для отображения
    }
}