<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\SendsPasswordResetEmails;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\User;

class ForgotPasswordController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Password Reset Controller
    |--------------------------------------------------------------------------
    |
    | This controller is responsible for handling password reset emails and
    | includes a trait which assists in sending these notifications from
    | your application to your users. Feel free to explore this trait.
    |
    */

    use SendsPasswordResetEmails;

    public function showVerifyEmailForm()
    {
        return view('auth.passwords.email');
    }

    /**
     * Verifikasi email
     */
    public function verifyEmail(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|exists:users,email',
        ], [
            'email.exists' => 'Email tidak terdaftar dalam sistem.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Simpan email di session untuk step berikutnya
        session(['reset_email' => $request->email]);

        return redirect()->route('password.reset.form');
    }

    /**
     * Menampilkan form reset password
     */
    public function showResetPasswordForm()
    {
        if (!session('reset_email')) {
            return redirect()->route('password.request');
        }
        
        return view('auth.passwords.reset');
    }

    /**
     * Reset password
     */
    public function resetPassword(Request $request)
    {
        if (!session('reset_email')) {
            return redirect()->route('password.request');
        }

        $validator = Validator::make($request->all(), [
            'password' => 'required|min:8|confirmed',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator);
        }

        // Update password user
        $user = User::where('email', session('reset_email'))->first();
        $user->password = bcrypt($request->password);
        $user->save();

        // Hapus session
        session()->forget('reset_email');

        return redirect()->route('login')
            ->with('alert', [
                'icon' => 'success',
                'title' => 'Berhasil!',
                'text' => 'Password berhasil direset. Silakan login dengan password baru.'
            ]);
    }
}
