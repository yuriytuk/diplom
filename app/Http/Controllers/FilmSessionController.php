<?php

namespace App\Http\Controllers;

use App\Models\FilmSession;
use App\Models\Film;
use App\Models\Hall;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class FilmSessionController extends Controller
{
    /**
     * Получить список всех сеансов
     */
    public function index(): JsonResponse
    {
        $sessions = FilmSession::with(['film', 'hall'])
            ->where('start_time', '>', now())
            ->orderBy('start_time')
            ->get();
            
        return response()->json($sessions);
    }
}