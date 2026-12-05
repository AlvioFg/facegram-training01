<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $request->validate([
            'full_name' => 'required',
            'bio' => 'required|max:100',
            'username' => ['required', 'min:3', 'unique:users', 'regex:/^[a-zA-Z0-9_.*$/'],
            'password' => 'required|min:6',
            'is_private' => 'boolean|nullable'
        ]);

        $user = User::create($request->only(
            'full_name',
            'bio',
            'username',
            'password',
            'is_private'
        ));

        $token = $user->createToken('register')->plainTextToken;

        return response()->json([
            'message' => 'Register success',
            'token' => $token,
            'user' => $user->only([
                'full_name',
                'bio',
                'username',
                'is_private',
                'id'
            ])
        ], 201);
    }
}
