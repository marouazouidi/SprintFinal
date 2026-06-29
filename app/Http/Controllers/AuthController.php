<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function register(RegisterRequest $request)
    {
        $user = User::create(
            $request->validated()
        );

        $token = $user->createToken('api_token')->plainTextToken;

        return response()->json([ 'user' => $user, 'token' => $token ], 201);
    }

    public function login(LoginRequest $request)
    {
        if(! Auth::attempt($request->only('email', 'password'))){
            return response()->json(['message' => 'invalid credetials']);
        }

        $user = User::where(
            'email',
            $request->email
        )->first();

        $token = $user->createToken('api_token')->plainTextToken;

        return response()->json(['token' => $token]);
    }

    public function logout(Request $request)
    {
        $request->user()
            ->currentAccessToken()
            ->delete();

        return response()->json([
            'message' => 'Logged out successfully'
        ]);
    }
}
