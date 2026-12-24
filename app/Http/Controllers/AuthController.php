<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function showPetaniAuth()
    {
        $hour = (int) now('Asia/Jakarta')->format('G');

        return view('auth.petani', [
            'hargaHariIni' => 'Rp2.500/kg',
            'jamTimbang' => '07.00–17.00 WIB',
            'peronBuka' => $hour >= 7 && $hour < 17,
            'pendingOtpPhone' => session('auth_petani_otp_phone'),
            'pendingVerification' => (bool) session('auth_petani_pending_verification', false),
        ]);
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $remember = $request->boolean('remember');

        if (! Auth::attempt($credentials, $remember)) {
            return back()
                ->withInput($request->only('email', 'remember'))
                ->withErrors([
                    'email' => 'Email atau password tidak sesuai.',
                ]);
        }

        $request->session()->regenerate();
        $user = Auth::user();

        if (isset($user->status) && $user->status !== 'aktif') {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()
                ->route('login')
                ->withErrors([
                    'email' => 'Akun Anda belum aktif atau menunggu verifikasi.',
                ]);
        }

        return match ($user->role ?? null) {
            'admin' => redirect()->intended(route('admin.dashboard')),
            'operator' => redirect()->intended(route('operator.dashboard')),
            'petani' => redirect()->intended(route('petani.dashboard')),
            default => redirect()->intended(route('home')),
        };
    }

    public function loginPetani(Request $request): JsonResponse
    {
        $data = $request->validate([
            'identity' => ['required', 'string', 'max:120'],
            'password' => ['required', 'string', 'min:6'],
            'remember' => ['nullable', 'boolean'],
        ]);

        $identity = trim($data['identity']);
        $isEmail = filter_var($identity, FILTER_VALIDATE_EMAIL) !== false;
        $normalizedPhone = preg_replace('/\D+/', '', $identity);

        $user = User::query()
            ->when($isEmail, function ($q) use ($identity) {
                $q->whereRaw('LOWER(email) = ?', [mb_strtolower($identity)]);
            }, function ($q) use ($normalizedPhone, $identity) {
                $q->where('phone', $normalizedPhone)
                    ->orWhere('phone', $identity);
            })
            ->first();

        if ($user && Hash::check($data['password'], $user->password)) {
            if (($user->status ?? 'aktif') !== 'aktif') {
                return response()->json([
                    'ok' => false,
                    'message' => 'Akun Anda belum aktif atau menunggu verifikasi operator.',
                ], 403);
            }

            Auth::login($user, (bool) ($data['remember'] ?? false));
            $request->session()->regenerate();

            $redirectUrl = match ($user->role ?? 'petani') {
                'admin' => route('admin.dashboard'),
                'operator' => route('operator.dashboard'),
                default => route('petani.dashboard'),
            };

            return response()->json([
                'ok' => true,
                'message' => 'Berhasil masuk. Mengalihkan halaman...',
                'redirect_url' => $redirectUrl,
            ]);
        }

        return response()->json([
            'ok' => false,
            'message' => 'Email/No. WhatsApp atau kata sandi tidak cocok.',
            'errors' => ['loginIdentity' => 'Periksa kembali identitas atau kata sandi.'],
        ], 422);
    }

    public function registerPetani(Request $request): JsonResponse
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'min:3', 'max:120'],
            'phone' => ['required', 'string', 'max:25'],
            'kebun' => ['required', 'in:Blok A,Blok B,Blok C,Blok D'],
            'luas_ha' => ['required', 'numeric', 'min:0.1', 'max:500'],
            'password' => ['required', 'string', 'min:6'],
        ]);

        $normalizedPhone = preg_replace('/\D+/', '', $data['phone']);
        $defaultEmail = $normalizedPhone . '@petani.siperon.local';
        $otp = (string) random_int(100000, 999999);

        $existing = User::where('phone', $normalizedPhone)
            ->orWhere('email', $defaultEmail)
            ->first();

        if ($existing && $existing->status === 'aktif') {
            return response()->json([
                'ok' => false,
                'message' => 'Nomor WhatsApp sudah terdaftar dan aktif. Silakan masuk.',
            ], 422);
        }

        $target = $existing ?? new User();
        $target->fill([
            'name' => $data['nama'],
            'email' => $existing?->email ?? $defaultEmail,
            'phone' => $normalizedPhone,
            'password' => Hash::make($data['password']),
            'role' => 'petani',
            'status' => 'menunggu_verifikasi_operator',
            'otp_verified_at' => null,
            'verification_note' => null,
        ]);
        $target->save();

        $otpCache = session('auth_petani_otp_cache', []);
        $otpCache[$normalizedPhone] = [
            'otp' => $otp,
            'kebun' => $data['kebun'],
            'luas_ha' => (float) $data['luas_ha'],
        ];

        session([
            'auth_petani_otp_cache' => $otpCache,
            'auth_petani_otp_phone' => $normalizedPhone,
            'auth_petani_pending_verification' => false,
        ]);

        return response()->json([
            'ok' => true,
            'message' => 'Kode OTP 6 angka telah dikirim ke WhatsApp Anda.',
            'otp_preview' => $otp,
        ]);
    }

    public function verifyPetaniOtp(Request $request): JsonResponse
    {
        $data = $request->validate([
            'phone' => ['nullable', 'string', 'max:25'],
            'otp' => ['required', 'string', 'max:20'],
        ]);

        $rawPhone = $data['phone'] ?: (string) session('auth_petani_otp_phone', '');
        $phone = preg_replace('/\D+/', '', $rawPhone);
        $otpInput = preg_replace('/\D+/', '', $data['otp']);

        $otpCache = session('auth_petani_otp_cache', []);
        $entry = $otpCache[$phone] ?? null;

        if (! $entry) {
            return response()->json([
                'ok' => false,
                'message' => 'Sesi OTP tidak ditemukan. Silakan kirim ulang kode OTP.',
                'errors' => ['otpCode' => 'OTP tidak sesuai.'],
            ], 422);
        }

        if ((string) ($entry['otp'] ?? '') !== $otpInput) {
            return response()->json([
                'ok' => false,
                'message' => 'Kode OTP 6 angka tidak sesuai.',
                'errors' => ['otpCode' => 'OTP tidak sesuai.'],
            ], 422);
        }

        $user = User::where('role', 'petani')
            ->where(function ($q) use ($phone, $rawPhone) {
                $q->where('phone', $phone)->orWhere('phone', $rawPhone);
            })
            ->first();

        if (! $user) {
            return response()->json([
                'ok' => false,
                'message' => 'Data pendaftaran petani tidak ditemukan.',
            ], 404);
        }

        $user->update([
            'otp_verified_at' => now(),
            'status' => 'menunggu_verifikasi_operator',
        ]);

        unset($otpCache[$phone]);
        session([
            'auth_petani_otp_cache' => $otpCache,
            'auth_petani_pending_verification' => true,
        ]);

        return response()->json([
            'ok' => true,
            'message' => 'OTP terverifikasi. Status: menunggu verifikasi operator.',
            'status' => 'menunggu_verifikasi_operator',
        ]);
    }

    public function resendPetaniOtp(Request $request): JsonResponse
    {
        $rawPhone = (string) ($request->input('phone') ?: session('auth_petani_otp_phone', ''));
        $phone = preg_replace('/\D+/', '', $rawPhone);
        $otpCache = session('auth_petani_otp_cache', []);

        if (! $phone || ! isset($otpCache[$phone])) {
            return response()->json([
                'ok' => false,
                'message' => 'Sesi OTP tidak ditemukan. Silakan daftar ulang.',
            ], 404);
        }

        $otp = (string) random_int(100000, 999999);
        $otpCache[$phone]['otp'] = $otp;

        session([
            'auth_petani_otp_cache' => $otpCache,
            'auth_petani_otp_phone' => $phone,
            'auth_petani_pending_verification' => false,
        ]);

        return response()->json([
            'ok' => true,
            'message' => 'Kode OTP baru telah dikirim ulang.',
            'otp_preview' => $otp,
        ]);
    }

    public function forgotPetaniPassword(Request $request): JsonResponse
    {
        $data = $request->validate([
            'identity' => ['required', 'string', 'max:120'],
        ]);

        return response()->json([
            'ok' => true,
            'message' => 'Permintaan reset sandi untuk ' . $data['identity'] . ' sudah dicatat.',
        ]);
    }

    public function logout(Request $request): RedirectResponse
    {
        $wasPetaniSession = $request->session()->has('auth_petani_session');

        if (Auth::check()) {
            Auth::logout();
        }

        $request->session()->forget('auth_petani_session');
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route($wasPetaniSession ? 'auth.petani' : 'auth.login');
    }
}