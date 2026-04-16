<?php

namespace App\Http\Controllers;

use App\Models\Film;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;

class FilmController extends Controller
{
    /**
     * Получить список всех фильмов
     */
    public function index(): JsonResponse
    {
        $films = Film::with('sessions.hall')->get();
        return response()->json($films);
    }

    /**
     * Получить информацию о фильме
     */
    public function show($id): JsonResponse
    {
        $film = Film::with(['sessions' => function($query) {
            $query->where('start_time', '>', now())->orderBy('start_time');
        }, 'sessions.hall'])->findOrFail($id);
        
        return response()->json($film);
    }

    /**
     * Создать новый фильм (админ)
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'country' => 'required|string|max:100',
            'duration' => 'required|integer|min:1',
            'poster' => 'nullable|image|max:2048'
        ]);

        if ($request->hasFile('poster')) {
            $path = $request->file('poster')->store('posters', 'public');
            $validated['poster'] = $path;
        }

        $film = Film::create($validated);

        return response()->json($film, 201);
    }

    /**
     * Обновить информацию о фильме (админ)
     */
    public function update(Request $request, $id): JsonResponse
    {
        $film = Film::findOrFail($id);

        $validated = $request->validate([
            'title' => 'sometimes|string|max:255',
            'description' => 'sometimes|string',
            'country' => 'sometimes|string|max:100',
            'duration' => 'sometimes|integer|min:1',
            'poster' => 'nullable|image|max:2048'
        ]);

        if ($request->hasFile('poster')) {
            // Удалить старый постер
            if ($film->poster) {
                Storage::disk('public')->delete($film->poster);
            }
            $path = $request->file('poster')->store('posters', 'public');
            $validated['poster'] = $path;
        }

        $film->update($validated);

        return response()->json($film);
    }

    /**
     * Удалить фильм (админ)
     */
    public function destroy($id): JsonResponse
    {
        $film = Film::findOrFail($id);
        
        // Удалить постер
        if ($film->poster) {
            Storage::disk('public')->delete($film->poster);
        }
        
        $film->delete();

        return response()->json(['message' => 'Фильм удален']);
    }

    /**
     * Получить сеансы фильма на определенную дату
     */
    public function sessionsByDate($id, Request $request): JsonResponse
    {
        $request->validate([
            'date' => 'required|date'
        ]);

        $film = Film::findOrFail($id);
        $sessions = $film->sessionsForDate($request->date);

        return response()->json($sessions);
    }





    public function homepage()
    {
        $today = now()->format('Y-m-d');
        $films = Film::whereHas('sessions', function($query) use ($today) {
            $query->whereDate('start_time', $today)
                ->where('start_time', '>', now());
        })->with(['sessions' => function($query) use ($today) {
            $query->whereDate('start_time', $today)
                ->where('start_time', '>', now())
                ->orderBy('start_time')
                ->with('hall');
        }])->get();

        return view('index', compact('films'));
    }

    /**
     * Получить фильмы на определенную дату
     */
    public function getFilmsByDate($date)
    {
        $films = Film::whereHas('sessions', function($query) use ($date) {
            $query->whereDate('start_time', $date)
                ->where('start_time', '>', now());
        })->with(['sessions' => function($query) use ($date) {
            $query->whereDate('start_time', $date)
                ->where('start_time', '>', now())
                ->orderBy('start_time')
                ->with('hall');
        }])->get();

        return view('partials.films-list', compact('films'));
    }

    



}