<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (!Auth::attempt($credentials)) {
            return response()->json([
                'message' => 'Credenciales incorrectas',
                'success' => false
            ], 401);
        }

        $user = Auth::user();
        $token = $user->createToken('auth_token')->plainTextToken;

        // Devuelve solo los datos necesarios, no el modelo completo
        return response()->json([
            'data' => [
                'user' => [
                    'id' => $user->id,
                    'nombre_completo' => $user->nombre_completo,
                    'email' => $user->email,
                    // Solo campos básicos, no relaciones
                ],
                'token' => $token,
                'token_type' => 'Bearer'
            ],
            'success' => true,
            'message' => 'Login exitoso'
        ]);
    }

    public function me(Request $request)
    {
        $user = $request->user();

        return response()->json([
            'data' => [
                'id' => $user->id,
                'nombre_completo' => $user->nombre_completo,
                'email' => $user->email,
                'created_at' => $user->created_at,
                // Solo los campos que necesitas
            ],
            'success' => true,
            'message' => 'Información del usuario obtenida'
        ]);
    }

    // ... resto de métodos
}
