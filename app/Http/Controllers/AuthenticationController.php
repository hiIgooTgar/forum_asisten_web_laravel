<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Events\Verified;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\Rules\Password as PasswordRule;

class AuthenticationController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $messages = [
            'email.required'    => 'Alamat email wajib diisi.',
            'email.email'       => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ];

        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ], $messages);

        if (Auth::guard('administrator')->attempt($credentials, $request->boolean('remember'))) {
            $admin = Auth::guard('administrator')->user();

            if (!$admin->is_active) {
                Auth::guard('administrator')->logout();
                return back()->withErrors(['email' => 'Akun administrator Anda sedang non-aktif.']);
            }

            $request->session()->regenerate();
            return redirect()->intended(route('admin.dashboard'))->with('success', 'Login berhasil sebagai Administrator!');
        }

        if (Auth::guard('web')->attempt($credentials, $request->boolean('remember'))) {
            /** @var \App\Models\User $user */
            $user = Auth::guard('web')->user();
            if (!$user->hasVerifiedEmail()) {
                Auth::guard('web')->logout();
                return back()->withErrors([
                    'email' => 'Email Anda belum diverifikasi. Silakan periksa kotak masuk atau folder spam email Anda.',
                ])->onlyInput('email');
            }

            if ($user->status_account === 'inactive') {
                Auth::guard('web')->logout();
                return back()->withErrors(['email' => 'Akun Anda sedang ditangguhkan / non-aktif.']);
            }

            $request->session()->regenerate();
            if ($request->boolean('remember')) {
                Cookie::queue('e-asset_remember_email', $request->email, 60 * 24 * 30);
            } else {
                Cookie::queue(Cookie::forget('e-asset_remember_email'));
            }

            return redirect()->intended(route('user.dashboard'))->with('success', 'Login berhasil! Selamat datang kembali.');
        }

        return back()->withErrors([
            'email' => 'Email atau password yang Anda masukkan salah.',
        ])->onlyInput('email');
    }

    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $messages = [
            'student_number.required' => 'Nomor Induk Mahasiswa (NIM) wajib diisi.',
            'student_number.unique'   => 'NIM sudah terdaftar dalam sistem.',
            'student_number.min'      => 'NIM minimal :min karakter.',
            'student_number.max'      => 'NIM maksimal :max karakter.',
            'full_name.required'      => 'Nama lengkap wajib diisi.',
            'full_name.max'           => 'Nama maksimal :max karakter.',
            'email.required'          => 'Alamat email wajib diisi.',
            'email.email'             => 'Format email tidak valid.',
            'email.unique'            => 'Alamat email sudah terdaftar.',
            'password.required'       => 'Password wajib diisi.',
            'password.min'            => 'Password minimal harus :min karakter.',
            'password.confirmed'      => 'Konfirmasi password tidak cocok.',
            'password.mixed'          => 'Password harus mengandung setidaknya satu huruf kapital (besar).',
            'password.numbers'        => 'Password harus mengandung setidaknya satu angka.',
            'password.symbols'        => 'Password harus mengandung setidaknya satu karakter simbol (misal: %, #, $).',
        ];

        $validated = $request->validate([
            'student_number' => ['required', 'string', 'min:10', 'max:20', 'unique:users,student_number'],
            'full_name'      => ['required', 'string', 'max:255'],
            'email'          => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password'       => [
                'required',
                'string',
                'confirmed',
                PasswordRule::min(8)->mixedCase()->numbers()->symbols()
            ],
        ], $messages);

        $user = User::create([
            'student_number' => $validated['student_number'],
            'full_name'      => $validated['full_name'],
            'email'          => $validated['email'],
            'password'       => Hash::make($validated['password']),
            'status_account' => 'active',
        ]);

        event(new Registered($user));

        return redirect()->route('login')->with('success', 'Pendaftaran berhasil! Tautan verifikasi telah dikirim ke email Anda. Silakan cek Inbox/Spam sebelum login.');
    }

    public function showVerifyNotice()
    {
        return view('auth.verify-email');
    }

    public function verifyEmail(Request $request, $id, $hash)
    {
        $user = User::findOrFail($id);
        if (! hash_equals((string) $hash, sha1($user->getEmailForVerification()))) {
            return redirect()->route('login')->withErrors(['email' => 'Tautan verifikasi tidak valid atau telah usang.']);
        }

        if (! $user->hasVerifiedEmail()) {
            $user->markEmailAsVerified();
            event(new Verified($user));
        }

        return redirect()->route('login')->with('success', 'Email Anda berhasil diverifikasi! Silakan login untuk masuk ke portal.');
    }

    public function resendVerificationEmail(Request $request)
    {
        $request->validate(['email' => 'required|email']);
        $user = User::where('email', $request->email)->first();

        if (! $user) {
            return back()->withErrors(['email' => 'Email tidak ditemukan dalam sistem.']);
        }

        if ($user->hasVerifiedEmail()) {
            return redirect()->route('login')->with('success', 'Email Anda sudah terverifikasi sebelumnya. Silakan login.');
        }

        $user->sendEmailVerificationNotification();

        return back()->with('success', 'Tautan verifikasi baru telah dikirimkan! Mohon cek Inbox/Spam email Anda.');
    }

    public function showLinkRequestForm()
    {
        return view('auth.forget-password');
    }

    public function sendResetLinkEmail(Request $request)
    {
        $messages = [
            'email.required' => 'Alamat email wajib diisi.',
            'email.email'    => 'Format email tidak valid.',
        ];

        $request->validate(['email' => 'required|email'], $messages);

        $status = Password::sendResetLink($request->only('email'));

        return $status === Password::RESET_LINK_SENT
            ? back()->with('success', 'Tautan reset password telah dikirim ke email Anda. Cek Inbox/Spam!')
            : back()->withErrors(['email' => 'Email tidak ditemukan dalam sistem kami.']);
    }

    public function showResetPasswordForm(Request $request, $token = null)
    {
        return view('auth.reset-password', ['token' => $token, 'email' => $request->email]);
    }

    public function resetPassword(Request $request)
    {
        $messages = [
            'email.required'     => 'Alamat email wajib diisi.',
            'email.email'        => 'Format email tidak valid.',
            'password.required'  => 'Password baru wajib diisi.',
            'password.min'       => 'Password minimal harus :min karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'password.mixed'     => 'Password harus mengandung setidaknya satu huruf kapital (besar).',
            'password.numbers'   => 'Password harus mengandung setidaknya satu angka.',
            'password.symbols'   => 'Password harus mengandung setidaknya satu karakter simbol (misal: %, #, $).',
        ];

        $request->validate([
            'token'    => ['required'],
            'email'    => ['required', 'email'],
            'password' => [
                'required',
                'confirmed',
                PasswordRule::min(8)->mixedCase()->numbers()->symbols()
            ],
        ], $messages);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, $password) {
                $user->forceFill([
                    'password' => Hash::make($password)
                ])->save();
            }
        );

        return $status === Password::PASSWORD_RESET
            ? redirect()->route('login')->with('success', 'Password Anda berhasil diperbarui! Silakan login.')
            : back()->withErrors(['email' => __($status)]);
    }

    public function logout(Request $request)
    {
        if (Auth::guard('administrator')->check()) {
            Auth::guard('administrator')->logout();
        }

        if (Auth::guard('web')->check()) {
            Auth::guard('web')->logout();
        }

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda telah berhasil keluar dari akun.');
    }
}
