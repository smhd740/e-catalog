<?php

namespace App\Http\Controllers;

use Illuminate\Auth\Events\Registered;
use App\Http\Requests\AuthRequest;
use App\Mail\WelcomEmail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class AuthController extends Controller
{


    public function login()
    {
        return view('Auth.login');
    }

    public function authenticate(Request $request)
{
    $credentials = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required'],
    ]);

    if (Auth::attempt($credentials, $request->boolean('remember'))) {
        $request->session()->regenerate();

        if (strtolower(Auth::user()->type) === 'admin') {
        return redirect()->route('dashboard');
    }

        return redirect('/');
    }

    return back()->withErrors([
        'email' => 'The provided credentials do not match our records.',
    ])->onlyInput('email');
}

    public function register()
    {
        return view('auth.register');
    }
    public function store(AuthRequest $request)
    {
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        Auth::login($user);

        // Mail::to($user->email)->send(new WelcomEmail());
        // return redirect('/');
        event(new Registered($user));


        return redirect()->route('verification.notice');
    }

public function logout(Request $request)
    {
        Auth::logout();

        return Redirect('login');
    }
}
