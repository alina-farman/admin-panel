<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Requests\AuthRequest;
use App\Http\Requests\LoginRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Http\Requests\RegisterRequest;

class AuthController extends Controller
{
     public function register(){
        return view('admin.pages.auth.register');
    }
    public function postRegister(RegisterRequest $request)
    {

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);
        return redirect()->route('login');
    }
    public function login(){
        return view('admin.pages.auth.login');
    }

    public function postLogin(LoginRequest $request)
    {
        if ( Auth::attempt($request->only('email', 'password'))) {

            $request->session()->regenerate();
            return redirect()->route('admin.dashboard');
        }
     return back()
                ->withInput($request->only('email'))
                ->withErrors([
                    'email' => 'Invalid email or password.',
                ]);

    }

    public function logout(){
        Auth::logout();

        return redirect()->route('login');
    }

     public function forgetPass()
    {
        return view('admin.pages.auth.forgetPass');
    }
}
