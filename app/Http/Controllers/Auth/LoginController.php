<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    /** Tampilkan form login + generate CAPTCHA */
    public function showLoginForm()
    {
        // Generate soal matematika acak
        $a = rand(1, 9);
        $b = rand(1, 9);
        session(['captcha_answer' => $a + $b]);
        session(['captcha_question' => "$a + $b"]);

        return view('auth.login', [
            'captcha_question' => "$a + $b",
        ]);
    }

    /** Proses login dengan validasi CAPTCHA */
    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
            'captcha'  => 'required|integer',
        ], [
            'captcha.required' => 'Jawaban CAPTCHA wajib diisi.',
            'captcha.integer'  => 'Jawaban CAPTCHA harus berupa angka.',
        ]);

        // Validasi CAPTCHA
        if ((int) $request->captcha !== (int) session('captcha_answer')) {
            // Regenerate soal baru
            $a = rand(1, 9);
            $b = rand(1, 9);
            session(['captcha_answer' => $a + $b]);
            session(['captcha_question' => "$a + $b"]);

            return back()
                ->withInput($request->only('email', 'remember'))
                ->withErrors(['captcha' => 'Jawaban CAPTCHA salah. Coba lagi.']);
        }

        // Attempt login
        $credentials = $request->only('email', 'password');
        $remember    = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();
            session()->forget(['captcha_answer', 'captcha_question']);
            return redirect()->intended(route('dashboard'));
        }

        return back()
            ->withInput($request->only('email', 'remember'))
            ->withErrors(['email' => 'Email atau password salah.']);
    }

    /** Logout */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}
