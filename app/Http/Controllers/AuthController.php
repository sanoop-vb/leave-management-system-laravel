<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    //
    public function login()
    {
        if (Auth::guard()->check()) {
            return back();
        }

        return view('auth.login');
    }

    public function signin(LoginRequest $request)
    {
        if (Auth::guard()->check()) {
            return back();
        }

        $remember = $request->remember ? true : false;
        $authUser = Auth::guard()->attempt(['email' => $request->email,  'password' => $request->password], $remember);

        if ($authUser) {

            return redirect(route('dashboard'));
        }

        return back()->with('failure', 'invalid credentials');
    }

    public function logout()
    {
        Auth::guard()->logout();

        return redirect(route('login'));
    }

    public function setPassword($token)
    {
        return view('auth.set-password', ['token' => $token]);
    }

    public function storePassword(Request $request)
    {

        $request->validate([
            'token' => 'required',
            'password' => 'required|min:8|confirmed',
            'password_confirmation' => 'required|min:8',
        ]);

        $user = User::where('set_password_token', $request->token)->first();

        if (!$user) {
            return back()->with('message', 'Token expired');
        }

        $user->update([
            'password' => Hash::make($request->password),
            'set_password_token' => Str::random(40),
        ]);

        return view('auth.login', ['success'=> 'Password set successfully , Please Login ']);
    }
}
