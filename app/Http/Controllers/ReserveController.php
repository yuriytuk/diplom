<?php

namespace App\Http\Controllers;

use App\Models\Reserve;
use App\Models\FilmSession;
use App\Models\Seat;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Livewire\Livewire;
use Illuminate\Support\Facades\DB;

class ReserveController extends Controller
{
    /**
     * Получить список всех бронирований (админ)
     */
    public function index(): JsonResponse
    {
        $reserves = Reserve::with(['user', 'session.film', 'seat.hall'])
            ->orderBy('created_at', 'desc')
            ->get();
            
        return response()->json($reserves);
    }

    /**
     * Создать новое бронирование
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'film_session_id' => 'required|exists:film_sessions,id',
            'seat_id' => 'required|exists:seats,id',
        ]);

        try {
            // ✅ Запираем доступ к месту, пока мы его бронируем
            $reserve = DB::transaction(function () use ($validated) {
                $seat = Seat::lockForUpdate()  // Важно! Блокирует строку в БД
                    ->find($validated['seat_id']);

                if (!$seat) {
                    throw new \Exception('Место не найдено');
                }

                // Проверяем доступность места
                if (!$seat->isAvailableForSession($validated['film_session_id'])) {
                    throw new \Exception('Место уже занято');
                }

                // Проверяем, что сеанс еще не начался
                $session = FilmSession::find($validated['film_session_id']);
                if (!$session->isAvailable()) {
                    throw new \Exception('Сеанс уже начался или завершился');
                }

                return Reserve::create([
                    'user_id' => Auth::id(),
                    'film_session_id' => $validated['film_session_id'],
                    'seat_id' => $validated['seat_id'],
                    'price' => $seat->getPrice(),
                    'status' => 'reserved',
                    'reserved_at' => now(),
                    'expires_at' => now()->addMinutes(config('cinema.reserve_expiration_minutes'))
                ]);
            });

            Livewire::dispatch('refreshSessions')->to('film-session-date');

            // ✅ Очищаем кэш
            $session = FilmSession::find($validated['film_session_id']);
            $session->invalidateFullyBookedCache();

            return response()->json($reserve->load(['session.film', 'seat.hall']), 201);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }

    /**
     * Получить информацию о бронировании
     */
    public function show($id): JsonResponse
    {
        $reserve = Reserve::with(['user', 'session.film', 'seat.hall'])
            ->findOrFail($id);

        // Проверяем права доступа
        if (!Auth::user()->isAdmin() && $reserve->user_id !== Auth::id()) {
            return response()->json(['error' => 'Доступ запрещен'], 403);
        }

        return response()->json($reserve);
    }

    /**
     * Подтвердить бронирование (оплата)
     */
    public function confirm($id): JsonResponse
    {
        $reserve = Reserve::findOrFail($id);

        // Проверяем права доступа
        if (!Auth::user()->isAdmin() && $reserve->user_id !== Auth::id()) {
            return response()->json(['error' => 'Доступ запрещен'], 403);
        }

        $reserve->confirm();

        return response()->json(['message' => 'Бронирование подтверждено', 'reserve' => $reserve]);
    }

    /**
     * Отменить бронирование
     */
    public function cancel($id): JsonResponse
    {
        $reserve = Reserve::findOrFail($id);

        // Проверяем права доступа
        if (!Auth::user()->isAdmin() && $reserve->user_id !== Auth::id()) {
            return response()->json(['error' => 'Доступ запрещен'], 403);
        }

        $reserve->cancel();

        return response()->json(['message' => 'Бронирование отменено', 'reserve' => $reserve]);
    }

    /**
     * Отметить билет как использованный
     */
    public function markAsUsed($id): JsonResponse
    {
        $reserve = Reserve::findOrFail($id);
        $reserve->markAsUsed();

        return response()->json(['message' => 'Билет отмечен как использованный', 'reserve' => $reserve]);
    }

    /**
     * Получить бронирования текущего пользователя
     */
    public function myReserves(): JsonResponse
    {
        $reserves = Auth::user()->reserves()
            ->with(['session.film', 'seat.hall'])
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($reserves);
    }

    /**
     * Получить активные бронирования текущего пользователя
     */
    public function myActiveReserves(): JsonResponse
    {
        $reserves = Auth::user()->activeReserves()
            ->load(['session.film', 'seat.hall']);

        return response()->json($reserves);
    }

    /**
     * Получить информацию о бронировании для отображения
     */
    public function getReserveInfo($id): JsonResponse
    {
        $reserve = Reserve::with(['session.film', 'seat.hall'])->findOrFail($id);

        // Проверяем права доступа
        if (!Auth::user()->isAdmin() && $reserve->user_id !== Auth::id()) {
            return response()->json(['error' => 'Доступ запрещен'], 403);
        }

        $info = $reserve->getReserveInfo();

        return response()->json($info);
    }
}