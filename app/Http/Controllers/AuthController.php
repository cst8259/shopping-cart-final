<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        // validate data
        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required']
        ]);

        // check email/password
        if (!Auth::attempt($request->only('email', 'password'))) {
            return response()->json(['message' => 'Invalid credentials'], 401);
        }

        $user = User::where('email', '=', $request->email, false)->first();
        $token = $user->createToken('api-token-' . $user->email);
        return response()->json([
            'message' => 'Authenticated', 
            'token' => $token->plainTextToken
        ]);
    }

    public function logout()
    {   
        $user = User::findOrFail(Auth::id());
        $user->tokens()->delete();
        return response()->json(['message' => 'Token Revoked']);
    }
}
