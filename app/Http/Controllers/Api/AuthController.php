<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Inicio de sesion mediante API

    public function login(Request $request)
    {
        $datos = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $user = User::where('email', $datos['email'])
            ->first();

        if (!$user || !Hash::check(
            $datos['password'],
            $user->password
        )) {
            return response()->json([
                'message' => 'Credenciales incorrectas.',
            ], 401);
        }

        if (!$user->usuario || !$user->usuario->estado) {
            return response()->json([
                'message' => 'Usuario no disponible.',
            ], 403);
        }

        $token = $user->createToken(
            'taskcash-api',
            ['*'],
            now()->addDays(7)
        )->plainTextToken;

        return response()->json([
            'message' => 'Inicio de sesion exitoso.',
            'token_type' => 'Bearer',
            'token' => $token,
            'usuario' => [
                'id' => $user->id,
                'id_usuario' => $user->id_usuario,
                'nombre' => $user->name,
                'email' => $user->email,
            ],
        ], 200);
    }

    // Consultar usuario autenticado

    public function perfil(Request $request)
    {
        $user = $request->user();

        return response()->json([
            'usuario' => [
                'id' => $user->id,
                'id_usuario' => $user->id_usuario,
                'nombre' => $user->name,
                'email' => $user->email,
            ],
        ], 200);
    }

    // Cerrar sesion y eliminar el token actual

    public function logout(Request $request)
    {
        $request->user()
            ->currentAccessToken()
            ->delete();

        return response()->json([
            'message' => 'Sesion cerrada correctamente.',
        ], 200);
    }
}
