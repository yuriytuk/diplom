<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Hall;
use App\Models\Film;
use App\Models\FilmSession;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\On;

class FilmSessions extends Component
{
    public $halls;
    public $displaySessions = [];
    
    // Массивы для отслеживания изменений на странице
    public array $addedSessions = [];      // Новые сеансы, добавленные на странице
    public array $deletedSessionIds = [];  // ID сеансов, удалённых на странице
    
    // Временное хранилище оригинальных сеансов (для отмены)
    private array $backupSessions = [];

    private const WEEK_DAYS = 7;

    public function mount()
    {
        $this->refresh();
    }

    #[On('hallCreated')]
    #[On('hallDeleted')]
    public function onHallChanged()
    {
        $this->halls = Hall::all();
        $this->loadTodaySessions();
        $this->resetChanges();
        $this->updateDisplay();
    }

    #[On('filmCreated')]
    public function onFilmCreated()
    {
        $this->halls = Hall::all();
        $this->loadTodaySessions();
        $this->updateDisplay();
    }

    #[On('filmDeleted')]
    public function onFilmDeleted()
    {
        $this->halls = Hall::all();
        $this->loadTodaySessions();
        
        // Удаляем черновики удалённого фильма
        foreach ($this->addedSessions as $id => $draft) {
            $film = Film::find($draft['film_id']);
            if (!$film) {
                unset($this->addedSessions[$id]);
            }
        }
        
        $this->updateDisplay();
    }
    
    public function refresh()
    {
        $this->halls = Hall::all();
        $this->loadTodaySessions();
        $this->resetChanges();
        $this->updateDisplay();
    }
    
    /**
     * Загружает сеансы на сегодня
     */
    private function loadTodaySessions()
    {
        $sessions = FilmSession::with('film')
            ->whereDate('start_time', Carbon::today())
            ->get();
        
        $this->backupSessions = [];
        foreach ($sessions as $session) {
            $this->backupSessions[$session->id] = [
                'id' => $session->id,
                'film_id' => $session->film_id,
                'hall_id' => $session->hall_id,
                'start_time' => $session->start_time->toDateTimeString(),
                'end_time' => $session->end_time->toDateTimeString(),
                'film' => [
                    'title' => $session->film->title,
                    'duration' => $session->film->duration,
                ],
            ];
        }
    }
    
    /**
     * Сбрасывает все изменения на странице
     */
    private function resetChanges()
    {
        $this->addedSessions = [];
        $this->deletedSessionIds = [];
    }

    /**
     * Проверка конфликта сеансов
     */
    private function hasConflict($hallId, $startDateTime, $endDateTime, $ignoreSessionId = null)
    {
        // Проверяем существующие сеансы в БД
        $query = FilmSession::where('hall_id', $hallId);
        
        if ($ignoreSessionId && is_numeric($ignoreSessionId)) {
            $query->where('id', '!=', $ignoreSessionId);
        }
        
        // Проверка на точное совпадение времени
        if ($query->where('start_time', $startDateTime)->exists()) {
            return true;
        }
        
        // Проверка на пересечение
        $conflictQuery = clone $query;
        $conflictQuery->where(function ($q) use ($startDateTime, $endDateTime) {
            $q->whereBetween('start_time', [$startDateTime, $endDateTime])
              ->orWhereBetween('end_time', [$startDateTime, $endDateTime])
              ->orWhere(function ($sq) use ($startDateTime, $endDateTime) {
                  $sq->where('start_time', '<=', $startDateTime)
                     ->where('end_time', '>=', $endDateTime);
              });
        });
        
        if ($conflictQuery->exists()) {
            return true;
        }
        
        // Проверка конфликтов с черновиками на странице
        foreach ($this->addedSessions as $id => $draft) {
            if ($ignoreSessionId && $id == $ignoreSessionId) continue;
            if ($draft['hall_id'] == $hallId) {
                $draftStart = Carbon::parse($draft['start_time']);
                $draftEnd = Carbon::parse($draft['end_time']);
                if ($startDateTime->eq($draftStart) || 
                    ($startDateTime->lt($draftEnd) && $endDateTime->gt($draftStart))) {
                    return true;
                }
            }
        }
        
        return false;
    }

    /**
     * Добавление черновика сеанса на страницу
     */
    #[On('addSessionDraft')]
    public function addDraftSession($filmId, $filmTitle, $hallId, $hallName, $startTime)
    {
        $film = Film::find($filmId);
        if (!$film) {
            session()->flash('error', 'Фильм не найден');
            return;
        }

        $startDateTime = Carbon::today()->setTimeFromTimeString($startTime);
        $endDateTime = $startDateTime->copy()->addMinutes($film->duration + 15);

        if ($this->hasConflict($hallId, $startDateTime, $endDateTime)) {
            session()->flash('error', 'Пересечение с другим сеансом в этом зале');
            return;
        }

        $tempId = -time() - rand(1, 10000);
        $this->addedSessions[$tempId] = [
            'id'          => $tempId,
            'film_id'     => $filmId,
            'film'        => ['title' => $filmTitle, 'duration' => $film->duration],
            'hall_id'     => $hallId,
            'start_time'  => $startDateTime->toDateTimeString(),
            'end_time'    => $endDateTime->toDateTimeString(),
            'is_draft'    => true,
        ];
        
        // Немедленно сохраняем в БД на сегодня
        $this->saveSingleSessionToDB($this->addedSessions[$tempId], Carbon::today());
        
        $this->updateDisplay();
    }

    /**
     * Сохранение одного сеанса в БД на конкретную дату
     */
    private function saveSingleSessionToDB($session, $date)
    {
        $startDateTime = $date->copy()->setTimeFromTimeString(Carbon::parse($session['start_time'])->format('H:i:s'));
        $endDateTime = $date->copy()->setTimeFromTimeString(Carbon::parse($session['end_time'])->format('H:i:s'));
        
        // Проверяем конфликт перед сохранением
        $conflict = FilmSession::where('hall_id', $session['hall_id'])
            ->whereDate('start_time', $date)
            ->where(function($q) use ($startDateTime, $endDateTime) {
                $q->whereBetween('start_time', [$startDateTime, $endDateTime])
                  ->orWhereBetween('end_time', [$startDateTime, $endDateTime]);
            })->exists();
        
        if (!$conflict) {
            FilmSession::create([
                'film_id'    => $session['film_id'],
                'hall_id'    => $session['hall_id'],
                'start_time' => $startDateTime,
                'end_time'   => $endDateTime,
            ]);
        }
    }

    /**
     * Удаление черновика или существующего сеанса
     */
    #[On('deleteSessionDraft')]
    public function markSessionForDeletion($sessionId)
    {
        if (isset($this->addedSessions[$sessionId])) {
            // Удаляем черновик
            unset($this->addedSessions[$sessionId]);
        } elseif (!in_array($sessionId, $this->deletedSessionIds)) {
            // Удаляем существующий сеанс из БД
            $this->deletedSessionIds[] = $sessionId;
            
            // Немедленно удаляем из БД на сегодня
            $session = FilmSession::find($sessionId);
            if ($session && $session->start_time->isToday()) {
                $session->delete();
            }
        }
        $this->updateDisplay();
    }

    /**
     * Обновление отображения сеансов на странице
     */
    private function updateDisplay()
    {
        // Загружаем актуальные сеансы из БД на сегодня
        $currentSessions = FilmSession::with('film')
            ->whereDate('start_time', Carbon::today())
            ->get();
        
        $display = [];
        
        // Добавляем сеансы из БД
        foreach ($currentSessions as $session) {
            // Пропускаем сеансы, которые помечены на удаление
            if (in_array($session->id, $this->deletedSessionIds)) {
                continue;
            }
            
            $display[$session->id] = [
                'id' => $session->id,
                'film_id' => $session->film_id,
                'hall_id' => $session->hall_id,
                'start_time' => $session->start_time->toDateTimeString(),
                'end_time' => $session->end_time->toDateTimeString(),
                'film' => [
                    'title' => $session->film->title,
                    'duration' => $session->film->duration,
                ],
            ];
        }
        
        // Добавляем только те черновики, которых ещё нет в БД
        foreach ($this->addedSessions as $id => $draft) {
            // Проверяем, существует ли уже такой сеанс в БД
            $existsInDB = false;
            foreach ($currentSessions as $session) {
                if ($session->hall_id == $draft['hall_id'] && 
                    $session->start_time->format('H:i') == Carbon::parse($draft['start_time'])->format('H:i')) {
                    $existsInDB = true;
                    break;
                }
            }
            
            // Если сеанса нет в БД, добавляем черновик
            if (!$existsInDB) {
                $display[$id] = $draft;
            }
        }
        
        // Группируем по залам
        $grouped = [];
        foreach ($display as $session) {
            $grouped[$session['hall_id']][] = $session;
        }
        
        // Сортируем по времени
        foreach ($grouped as &$sessions) {
            usort($sessions, fn($a, $b) => strtotime($a['start_time']) - strtotime($b['start_time']));
        }
        
        $this->displaySessions = $grouped;
    }

    /**
     * Сохранение всех изменений на 7 дней
     */
    public function saveAllSessions()
    {
        $today = Carbon::today();
        $dates = [];
        for ($i = 0; $i < self::WEEK_DAYS; $i++) {
            $dates[] = $today->copy()->addDays($i);
        }

        DB::beginTransaction();
        try {
            // 1. Удаляем помеченные сеансы на все даты
            foreach ($this->deletedSessionIds as $id) {
                $originalSession = $this->backupSessions[$id] ?? null;
                if ($originalSession) {
                    $time = Carbon::parse($originalSession['start_time'])->format('H:i:s');
                    FilmSession::where('film_id', $originalSession['film_id'])
                        ->where('hall_id', $originalSession['hall_id'])
                        ->whereTime('start_time', $time)
                        ->whereIn(DB::raw('DATE(start_time)'), $dates)
                        ->delete();
                }
            }

            // 2. Добавляем новые сеансы на все даты
            foreach ($this->addedSessions as $draft) {
                foreach ($dates as $date) {
                    $newStart = $date->copy()->setTimeFromTimeString(Carbon::parse($draft['start_time'])->format('H:i:s'));
                    $newEnd = $date->copy()->setTimeFromTimeString(Carbon::parse($draft['end_time'])->format('H:i:s'));
                    
                    // Проверяем конфликт
                    $conflict = FilmSession::where('hall_id', $draft['hall_id'])
                        ->whereDate('start_time', $date)
                        ->where(function($q) use ($newStart, $newEnd) {
                            $q->whereBetween('start_time', [$newStart, $newEnd])
                              ->orWhereBetween('end_time', [$newStart, $newEnd]);
                        })->exists();
                    
                    if (!$conflict) {
                        FilmSession::create([
                            'film_id'    => $draft['film_id'],
                            'hall_id'    => $draft['hall_id'],
                            'start_time' => $newStart,
                            'end_time'   => $newEnd,
                        ]);
                    }
                }
            }

            DB::commit();
            
            // Перезагружаем всё
            $this->refresh();
            session()->flash('message', 'Изменения сохранены на ' . self::WEEK_DAYS . ' дней');
        } catch (\Exception $e) {
            DB::rollBack();
            session()->flash('error', $e->getMessage());
        }
        $this->hideMessage();
    }

    /**
     * Отмена всех изменений - восстановление из бэкапа
     */
    public function cancelAllSessions()
    {
        DB::beginTransaction();
        try {
            // Удаляем все текущие сеансы на сегодня
            FilmSession::whereDate('start_time', Carbon::today())->delete();
            
            // Восстанавливаем из бэкапа
            foreach ($this->backupSessions as $session) {
                FilmSession::create([
                    'film_id'    => $session['film_id'],
                    'hall_id'    => $session['hall_id'],
                    'start_time' => $session['start_time'],
                    'end_time'   => $session['end_time'],
                ]);
            }
            
            DB::commit();
            
            $this->resetChanges();
            $this->updateDisplay();
            session()->flash('message', 'Изменения отменены, данные восстановлены');
        } catch (\Exception $e) {
            DB::rollBack();
            session()->flash('error', 'Ошибка при отмене: ' . $e->getMessage());
        }
        $this->hideMessage();
    }

    /**
     * Проверка наличия изменений
     */
    public function hasChanges(): bool
    {
        return !empty($this->addedSessions) || !empty($this->deletedSessionIds);
    }

    public function hideMessage()
    {
        $this->dispatch('hideMessage');
    }

    public function render()
    {
        return view('livewire.film-sessions');
    }
}