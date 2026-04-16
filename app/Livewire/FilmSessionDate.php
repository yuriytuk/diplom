<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Film;
use App\Models\FilmSession;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Livewire\Attributes\On;

class FilmSessionDate extends Component
{
    public Collection $films;
    public string $selectedDate;
    public bool $loading = false;
    private bool $isUpdating = false;

    public function mount($selectedDate = null)
    {
        $this->selectedDate = $selectedDate ?: now()->format('Y-m-d');
        $this->films = collect();
        $this->loadFilmsWithSessions();
    }

    #[On('update-date')]
    public function updateSelectedDate(string $date): void
    {        
        if (!$date || !\Carbon\Carbon::hasFormat($date, 'Y-m-d')) {
            return;
        }
        
        if ($this->selectedDate === $date) {
            return;
        }
        
        $this->selectedDate = $date;
        $this->films = collect();
        $this->loadFilmsWithSessions();
    }

    #[On('refreshSessions')]
    #[On('hallActivityChanged')]
    public function refresh()
    {
        if ($this->isUpdating) return;
        $this->isUpdating = true;
        $this->films = collect();
        $this->loadFilmsWithSessions();
        $this->isUpdating = false;
    }

    public function loadFilmsWithSessions()
    {
        $timezone = config('app.timezone', 'UTC');
        $selectedDateObj = Carbon::parse($this->selectedDate, $timezone)->startOfDay();
        $now = now($timezone);
        
        // Получаем сеансы за выбранную дату
        $sessions = FilmSession::with(['film', 'hall.seats', 'reserves'])
            ->whereDate('start_time', $selectedDateObj->toDateString())
            ->whereHas('hall', fn($q) => $q->where('is_active', true))
            ->whereHas('hall.seats')
            ->orderBy('start_time')
            ->get();

        // Фильтруем сеансы
        $sessions = $sessions->filter(function ($session) use ($selectedDateObj) {
            if ($selectedDateObj->isPast() && !$selectedDateObj->isToday()) {
                return false;
            }
            return $session->isAvailableForBooking();
        });

        // Группировка по фильмам
        $filmsData = [];
        foreach ($sessions as $session) {
            $filmId = $session->film_id;
            if (!isset($filmsData[$filmId])) {
                $filmsData[$filmId] = ['film' => $session->film, 'sessions' => collect()];
            }
            $filmsData[$filmId]['sessions']->push($session);
        }

        $this->films = collect($filmsData)->map(function ($item) {
            $film = $item['film'];
            $film->setRelation('sessions', $item['sessions']);
            return $film;
        })->values();
    }

    public function render()
    {
        return view('livewire.film-session-date');
    }
}