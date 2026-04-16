<?php

namespace App\Http\Controllers;

use App\Models\Hall;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class HallController extends Controller
{
    /**
     * Получить список всех залов
     */
    public function index(): JsonResponse
    {
        $halls = Hall::with(['seats', 'sessions.film'])->get();
        return response()->json($halls);
    }




    /**
     * Отобразить страницу настроек залов
     */
    public function showSettingsPage()
    {
        $halls = Hall::with(['seats', 'sessions.film'])->get();
        
        return view('settings', [
            'halls' => $halls
        ]);
    }




    
    /**
     * Получить информацию о зале
     */
    public function show($id): JsonResponse
    {
        $hall = Hall::with(['seats', 'sessions' => function($query) {
            $query->where('start_time', '>', now())->orderBy('start_time');
        }, 'sessions.film'])->findOrFail($id);
        
        return response()->json($hall);
    }

    /**
     * Создать новый зал с местами (админ)
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title_hall' => 'required|string|max:255',
            'rows' => 'required|integer|min:1|max:20',
            'seats_per_row' => 'required|integer|min:1|max:30',
            'vip_price' => 'required|numeric|min:0',
            'prime_price' => 'required|numeric|min:0',
        ]);

        $hall = Hall::createWithSeats(
            $validated['title_hall'],
            $validated['rows'],
            $validated['seats_per_row'],
            $validated['vip_price'],
            $validated['prime_price']
        );

        return response()->json($hall, 201);
    }

    /**
     * Обновить информацию о зале (админ)
     */
    public function update(Request $request, $id): JsonResponse
    {
        $hall = Hall::findOrFail($id);

        $validated = $request->validate([
            'title_hall' => 'sometimes|string|max:255',
            'vip_price' => 'sometimes|numeric|min:0',
            'prime_price' => 'sometimes|numeric|min:0',
        ]);

        $hall->update($validated);

        return response()->json($hall);
    }

    /**
     * Удалить зал (админ)
     */
    public function destroy($id): JsonResponse
    {
        $hall = Hall::findOrFail($id);
        
        // Проверяем, есть ли активные сеансы
        $activeSessions = $hall->sessions()
            ->where('start_time', '>', now())
            ->exists();
            
        if ($activeSessions) {
            return response()->json(['error' => 'Нельзя удалить зал с активными сеансами'], 422);
        }

        $hall->delete();

        //return response()->json(['message' => 'Зал удален']);
    }

    /**
     * Получить схему расположения мест зала
     */
    public function seatingLayout($id): JsonResponse
    {
        $hall = Hall::findOrFail($id);
        $layout = $hall->getSeatingLayout();

        return response()->json([
            'hall' => $hall,
            'layout' => $layout
        ]);
    }




    
    /**
     * Активировать зал (админ)
     */
    public function activate($id): JsonResponse
    {
        $hall = Hall::findOrFail($id);
        $hall->activate();

        return response()->json([
            'message' => 'Зал успешно активирован',
            'hall' => $hall
        ]);
    }

    /**
     * Деактивировать зал (админ)
     */
    public function deactivate($id): JsonResponse
    {
        $hall = Hall::findOrFail($id);
        $hall->deactivate();

        return response()->json([
            'message' => 'Зал успешно деактивирован',
            'hall' => $hall
        ]);
    }

    /**
     * Получить только активные залы
     */
    public function activeHalls(): JsonResponse
    {
        $halls = Hall::with(['seats', 'sessions.film'])
            ->where('is_active', true)
            ->get();

        return response()->json($halls);
    }

    /**
     * Получить только неактивные залы
     */
    public function inactiveHalls(): JsonResponse
    {
        $halls = Hall::with(['seats', 'sessions.film'])
            ->where('is_active', false)
            ->get();

        return response()->json($halls);
    }

    /**
     * Переключить статус активности зала
     */
    public function toggleStatus($id): JsonResponse
    {
        $hall = Hall::findOrFail($id);
        
        if ($hall->is_active) {
            $hall->deactivate();
            $message = 'Зал деактивирован';
        } else {
            $hall->activate();
            $message = 'Зал активирован';
        }

        return response()->json([
            'message' => $message,
            'hall' => $hall
        ]);
    }

    /**
    * Отобразить страницу зала для клиента (HTML)
    */
    public function showClient(Hall $hall)
    {
        // Подгружаем места, отсортированные по ряду и месту
        $hall->load(['seats' => function ($query) {
            $query->orderBy('row')->orderBy('seat');
        }]);

        // Возвращаем Blade-шаблон
        return view('livewire.client.hall', compact('hall'));
    }
}