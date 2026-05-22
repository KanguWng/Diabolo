<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class RegisterController extends Controller
{
    /**
     * Registrar un nuevo usuario vía API
     */
    public function register(Request $request)
    {
        // Validación de datos
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', 'unique:users,username'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'], // requiere password_confirmation
            'role' => ['required', 'string', 'in:worker,business'], // roles válidos
        ]);

        // Crear el usuario
        $user = User::create([
            'name' => $validated['name'],
            'username' => $validated['username'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
        ]);

        // Generar token de API usando Sanctum
        $token = $user->createToken('api_token')->plainTextToken;

        // Devolver JSON con éxito
        return response()->json([
            'success' => true,
            'message' => 'Cuenta creada correctamente',
            'user' => $user,
            'token' => $token
        ], 201);
    }
}