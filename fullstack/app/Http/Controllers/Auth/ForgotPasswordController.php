<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Password;

class ForgotPasswordController extends Controller
{
    /** Menampilkan formulir permintaan tautan reset kata sandi. */
    public function showLinkRequestForm(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return view('auth.forgot-password');
    }

    /** Mengirim tautan reset kata sandi ke alamat email pengguna dengan aman. */
    public function sendResetLinkEmail(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'email'],
        ]);

        $status = Password::broker()->sendResetLink(
            $request->only('email')
        );

        // Jika terhambat batasan frekuensi (throttled), beritahu pengguna
        if ($status === Password::RESET_THROTTLED) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => trans($status)]);
        }

        // Demi keamanan dan pencegahan user enumeration, tampilkan respon generik yang sama
        return back()->with('status', __('auth.reset_link_sent_notice'));
    }
}
