<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'login' => 'required|string',
            'password' => 'required',
        ]);

        $login = $data['login'];
        if (Str::contains($login, '@')) {
            $credentials = ['email' => $login, 'password' => $data['password']];
        } else {
            $credentials = ['cpf' => $login, 'password' => $data['password']];
        }

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            
            // Log successful login
            Log::info('User logged in successfully', [
                'user_id' => Auth::id(),
                'email' => Auth::user()->email,
                'role' => Auth::user()->role,
                'ip' => $request->ip(),
            ]);
            
            return redirect()->intended(route('dashboard'));
        }

        // Log failed login attempt (security audit)
        Log::warning('Failed login attempt', [
            'login' => $login,
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return back()->withErrors(['login' => 'Credenciais inválidas'])->withInput(['login' => $login]);
    }

    public function logout(Request $request)
    {
        $user = Auth::user();
        
        Log::info('User logged out', [
            'user_id' => $user?->id,
            'email' => $user?->email,
            'ip' => $request->ip(),
        ]);
        
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}
