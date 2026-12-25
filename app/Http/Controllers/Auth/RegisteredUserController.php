<?php

namespace App\Http\Controllers\Auth;

use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class RegisteredUserController extends Controller
{
    public function store(Request $request)
    {
        // VALIDAR lo que llega (nombres del JSON)
        $validated = $request->validate([
            'firstname' => 'required|string|max:255',
            'lastname'  => 'required|string|max:255',
            'email'     => 'required|string|email|max:255|unique:users,email',
            'dni'       => 'required|string|size:9|unique:users,dni',
            'phone'     => 'nullable|string|max:20',
            'password'  => 'required|string|min:8|confirmed',
        ]);

        // CREAR el usuario (columnas ⇐ JSON)
        $user = User::create([
            'first_name'   => $validated['firstname'],
            'last_name'    => $validated['lastname'],
            'email'        => $validated['email'],
            'dni'          => $validated['dni'],
            'phone' => $validated['phone'] ?? null,
            'password'     => Hash::make($validated['password']),
            'role_id'      => Role::where('name', 'visitant')->value('id'),
        ]);

        //  DARLE SU TOKEN
        $token = $user->createToken('auth_token')->plainTextToken;

        // RESPONDER
        return response()->json([
            'access_token' => $token,
            'token_type'   => 'Bearer',
            'user'         => $user,
        ], 201);
    }
}
