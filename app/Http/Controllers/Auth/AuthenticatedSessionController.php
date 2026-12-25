<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AuthenticatedSessionController extends Controller
{
    public function store(Request $request)
    {
        // ① VALIDAR
        $request->validate([
            'email'    => 'required|string|email',
            'password' => 'required|string',
        ]);

        // ② COMPROBAR email + contraseña
        if (!Auth::attempt($request->only('email', 'password'))) {
            return response()->json(['message' => 'Credencials d\'accés invàlides'], 401);
        }

        // ③ COGER el usuario que acaba de entrar
        $user = Auth::guard('sanctum')->user();

        // ④ DARLE UN TOKEN NUEVO
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'access_token' => $token,
            'token_type'   => 'Bearer',
            'user'         => $user,
        ], 200);
    }

    public function destroy(Request $request)
    {
        $token = Auth::guard('sanctum')->user()->currentAccessToken();
        $token->delete();

        return response()->json(['message' => 'Logout OK successful']);
    }
}
