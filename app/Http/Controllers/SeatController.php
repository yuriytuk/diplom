<?php

namespace App\Http\Controllers;

use App\Models\Seat;
use App\Models\Hall;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class SeatController extends Controller
{
    /**
     * Изменить тип места (админ)
     */
    public function changeType($id): JsonResponse
    {
        $seat = Seat::findOrFail($id);
        $seat->cycleSeatType();

        return response()->json($seat);
    }

    /**
     * Массовое изменение типа мест (админ)
     */
    public function bulkChangeType(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'seat_ids' => 'required|array',
            'seat_ids.*' => 'exists:seats,id',
            'type' => 'required|in:prime,vip,no_chair'
        ]);

        Seat::whereIn('id', $validated['seat_ids'])
            ->update(['type' => $validated['type']]);

        return response()->json(['message' => 'Типы мест обновлены']);
    }

    /**
     * Проверить доступность места для сеанса
     */
    public function checkAvailability($id, Request $request): JsonResponse
    {
        $request->validate([
            'session_id' => 'required|exists:film_session,id'
        ]);

        $seat = Seat::findOrFail($id);
        $isAvailable = $seat->isAvailableForSession($request->session_id);

        return response()->json([
            'seat' => $seat,
            'is_available' => $isAvailable
        ]);
    }

    /**
     * Получить информацию о месте
     */
    public function show($id): JsonResponse
    {
        $seat = Seat::with(['hall', 'reserves.session'])->findOrFail($id);
        return response()->json($seat);
    }
}