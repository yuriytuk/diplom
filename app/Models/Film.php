<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Film extends Model
{
    use HasFactory;

    protected $fillable = [
        'poster', // постер фильма
        'title', // название фильма
        'description', // описание фильма
        'country', // страна производства
        'duration' // продолжительность фильма
    ];

    // Связь с сеансами
    public function sessions()
    {
        return $this->hasMany(FilmSession::class);
    }

    // Получить ближайшие сеансы на сегодня
    public function movieSessions()
    {
        return $this->sessions()
            ->where('start_time', '>', now())
            ->orderBy('start_time')
            ->get();
    }

    // Получить сеансы на выбранный день
    public function sessionsForDate($date)
    {
        return $this->sessions()
            ->whereDate('start_time', $date)
            ->orderBy('start_time')
            ->get();
    }

    public function getSessionsGroupedByHallAttribute()
    {
        // Кэширование результата
        if ($this->sessionsGroupedByHallCache !== null) {
            return $this->sessionsGroupedByHallCache;
        }

        $sessions = $this->relationLoaded('sessions') 
            ? $this->sessions->whereNotNull('hall_id')
            : $this->sessions()
                ->whereNotNull('hall_id')
                ->with('hall')
                ->orderBy('start_time')
                ->get();

        return $this->sessionsGroupedByHallCache = $sessions
            ->groupBy('hall_id')
            ->map(function ($sessions, $hallId) {
                return [
                    'hall' => $sessions->first()?->hall,
                    'sessions' => $sessions->sortBy('start_time')->values()
                ];
            });
    }
}