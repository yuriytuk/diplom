<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Получить информацию о текущем пользователе
     */
    public function profile(): JsonResponse
    {
        $user = Auth::user()->load('reserves.session.film');
        return response()->json($user);
    }

    /**
     * Обновить профиль пользователя
     */
    public function updateProfile(Request $request): JsonResponse
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'email' => 'sometimes|email|unique:users,email,' . $user->id,
            'phone' => 'sometimes|string|max:20',
        ]);

        $user->update($validated);

        return response()->json($user);
    }

    /**
     * Сменить пароль
     */
    public function changePassword(Request $request): JsonResponse
    {
        $user = Auth::user();

        $validated = $request->validate([
            'current_password' => 'required|string',
            'new_password' => 'required|string|min:8|confirmed',
        ]);

        if (!Hash::check($validated['current_password'], $user->password)) {
            return response()->json(['error' => 'Текущий пароль неверен'], 422);
        }

        $user->update([
            'password' => Hash::make($validated['new_password'])
        ]);

        return response()->json(['message' => 'Пароль успешно изменен']);
    }

    /**
     * Получить историю бронирований пользователя
     */
    public function reserveHistory(): JsonResponse
    {
        $reserves = Auth::user()->reserveHistory()
            ->load(['session.film', 'seat.hall']);

        return response()->json($reserves);
    }

    /**
     * Получить список всех пользователей (админ)
     */
    public function index(): JsonResponse
    {
        $users = User::withCount('reserves')->get();
        return response()->json($users);
    }

    /**
     * Сделать пользователя администратором (админ)
     */
    public function makeAdmin($id): JsonResponse
    {
        $user = User::findOrFail($id);
        $user->update(['is_admin' => true]);

        return response()->json(['message' => 'Пользователь назначен администратором']);
    }
}