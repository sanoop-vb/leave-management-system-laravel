<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    //
    public function login(LoginRequest $request)
    {
        $user = User::where('email', $request->email)->first();

        $getUser = Hash::check($request->password, $user->password);
        if ($getUser) {
            $token = $user->createToken('auth_token')->plainTextToken;

            return response()->json([
                'message' => 'login successfull',
                'token' => $token,

            ], 200);
        }

        return response()->json([
            'status' => false,
            'message' => 'invalid credentials',
        ], 400);
    }

    public function logout()
    {
        $user = User::find(Auth::user()->id);
        if ($user->tokens()->delete()) {

            return response()->json(['message' => 'logged out successfully'], 200);
        }

        return response()->json(['message' => 'unable to logout'], 400);
    }
}
