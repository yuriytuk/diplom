<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FilmSession extends Model
{
    use HasFactory; 

    protected $fillable = [
        'film_id', // id фильма
        'hall_id', // id зала фильма
        'start_time', // начало фильма
        'end_time' // конец фильма
    ];

    protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime',
    ];

    protected $table = 'film_sessions';

    public function film()
    {
        return $this->belongsTo(Film::class);
    }

    public function hall()
    {
        return $this->belongsTo(Hall::class);
    }

    public function reserves()
    {
        return $this->hasMany(Reserve::class);
    }

    public function scopeForDate($query, $date)
    {
        return $query->whereDate('start_time', $date);
    }

    /**
     * Проверка, доступен ли сеанс по времени (не начался)
     */
    public function isAvailable()
    {
        return $this->start_time > now();
    }

    /**
     * Проверка, начался ли сеанс
     */
    public function hasStarted()
    {
        return $this->start_time <= now();
    }

    /**
     * Проверка, все ли места забронированы
     */
    public function isFullyBooked()
    {
        return cache()->remember(
            "session_{$this->id}_fully_booked",
            now()->addMinutes(5),
            function () {
                $totalBookableSeats = $this->hall->seats()
                    ->where('type', '!=', 'no_chair')
                    ->count();

                if ($totalBookableSeats === 0) {
                    return true;
                }

                $bookedSeatsCount = $this->reserves()
                    ->whereIn('status', ['reserved', 'confirmed'])
                    ->where(function($q) {
                        $q->whereNull('expires_at')
                        ->orWhere('expires_at', '>', now());
                    })
                    ->count();

                return $bookedSeatsCount >= $totalBookableSeats;
            }
        );
    }

    // Когда создается новая бронь, очищаем кэш
    public function invalidateFullyBookedCache()
    {
        cache()->forget("session_{$this->id}_fully_booked");
    }

    /**
     * Проверка, доступен ли сеанс для бронирования
     * (не начался и есть свободные места)
     */
    public function isAvailableForBooking()
    {
        return !$this->hasStarted() && !$this->isFullyBooked();
    }
}