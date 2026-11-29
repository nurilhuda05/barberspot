<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\EmailVerificationCodeMail;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;
use Throwable;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        $code = str_pad((string) random_int(100000, 999999), 6, '0', STR_PAD_LEFT);

        $user = User::create([
            'name' => $validated['name'],
            'email' => strtolower(trim($validated['email'])),
            'password' => Hash::make($validated['password']),
            'role' => 'user',
            'verification_code' => $code,
            'verification_code_expires_at' => now()->addMinutes(10),
            'email_verified_at' => null,
        ]);

        try {
            Mail::to($user->email)->send(new EmailVerificationCodeMail($code, 10));
        } catch (Throwable $e) {
            Log::error('Failed to send verification email: '.$e->getMessage());
        }

        $request->session()->put('verification_email', $user->email);

        return redirect()->route('verification.notice')->with('status', 'Pendaftaran berhasil. Silakan cek email Anda untuk mendapatkan kode verifikasi OTP.');
    }

    public function showVerifyForm(Request $request): View
    {
        $email = $request->session()->get('verification_email', $request->query('email'));

        return view('auth.verify-email', [
            'email' => $email,
        ]);
    }

    public function verifyCode(Request $request): View|RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'email'],
            'code' => ['required', 'string', 'size:6'],
        ]);

        $email = strtolower(trim($request->input('email')));
        $code = trim($request->input('code'));

        $user = User::where('email', $email)->first();

        if (! $user) {
            return back()->withErrors([
                'code' => 'Akun dengan email tersebut tidak ditemukan.',
            ])->withInput();
        }

        if ($user->email_verified_at !== null) {
            return redirect()->route('login')->with('status', 'Akun Anda sudah diverifikasi sebelumnya. Silakan masuk.');
        }

        if ($user->verification_code !== $code) {
            return back()->withErrors([
                'code' => 'Kode verifikasi yang Anda masukkan salah.',
            ])->withInput();
        }

        if (! $user->verification_code_expires_at || $user->verification_code_expires_at->isPast()) {
            return back()->withErrors([
                'code' => 'Kode verifikasi sudah kedaluwarsa. Silakan klik tombol kirim ulang kode.',
            ])->withInput();
        }

        $user->forceFill([
            'email_verified_at' => now(),
            'verification_code' => null,
            'verification_code_expires_at' => null,
        ])->save();

        $request->session()->forget('verification_email');

        return view('auth.verify-email', [
            'email' => $user->email,
            'verifiedSuccess' => true,
        ]);
    }

    public function resendCode(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'email'],
        ]);

        $email = strtolower(trim($request->input('email')));
        $user = User::where('email', $email)->first();

        if (! $user) {
            return back()->withErrors([
                'email' => 'Akun dengan email tersebut tidak ditemukan.',
            ]);
        }

        if ($user->email_verified_at !== null) {
            return redirect()->route('login')->with('status', 'Akun Anda sudah diverifikasi sebelumnya. Silakan masuk.');
        }

        $code = str_pad((string) random_int(100000, 999999), 6, '0', STR_PAD_LEFT);

        $user->update([
            'verification_code' => $code,
            'verification_code_expires_at' => now()->addMinutes(10),
        ]);

        try {
            Mail::to($user->email)->send(new EmailVerificationCodeMail($code, 10));
        } catch (Throwable $e) {
            Log::error('Failed to resend verification email: '.$e->getMessage());
        }

        $request->session()->put('verification_email', $user->email);

        return back()->with('status', 'Kode verifikasi baru berhasil dikirim ke email Anda.');
    }
}
