<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserSession;
use App\Services\AuditService;
use App\Services\TotpService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function __construct(
        private readonly TotpService $totp,
        private readonly AuditService $audit,
    ) {}

    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return view('auth.login');
    }

    public function showRegister(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return view('auth.register');
    }

    public function showPasswordReset(): View
    {
        return view('auth.reset');
    }

    public function showTwoFactorSetup(Request $request): View
    {
        $user = $request->user();
        if ($user->hasTwoFactorEnabled() && ! $request->session()->get('2fa_verified', false)) {
            abort(403, '2FA artıq aktivdir. Dəyişmək üçün əvvəlcə 2FA təsdiqləməlisiniz.');
        }

        $secret = $request->session()->get('pending_totp_secret');
        if (! $secret) {
            $secret = $this->totp->generateSecret();
            $request->session()->put('pending_totp_secret', $secret);
        }

        return view('auth.2fa-setup', [
            'secret' => $secret,
            'otpauthUri' => $this->totp->getProvisioningUri($user->email, $secret),
        ]);
    }

    public function showTwoFactorVerify(): View
    {
        return view('auth.2fa-verify');
    }

    public function showEthics(): View
    {
        return view('auth.ethics');
    }

    public function register(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'email' => ['required', 'string', 'email:rfc', 'max:190', 'unique:users,email'],
            'password' => ['required', 'string', 'confirmed', Password::min(10)->letters()->mixedCase()->numbers()],
            'accept_ethics' => ['sometimes', 'boolean'],
        ], [
            'name.required' => 'Ad sahəsi məcburidir.',
            'email.required' => 'E-poçt ünvanı məcburidir.',
            'email.unique' => 'Bu e-poçt artıq qeydiyyatdan keçib.',
            'password.confirmed' => 'Parollar uyğun gəlmir.',
        ]);

        $acceptEthics = filter_var($validated['accept_ethics'] ?? false, FILTER_VALIDATE_BOOLEAN);

        $user = User::create([
            'name' => $validated['name'],
            'email' => strtolower($validated['email']),
            'password_hash' => Hash::make($validated['password']),
            'role' => User::ROLE_STUDENT,
            'locale' => 'az',
            'theme' => 'dark',
            'ethics_accepted_at' => $acceptEthics ? now() : null,
            'last_seen_at' => now(),
        ]);

        Auth::login($user);
        if ($request->hasSession()) {
            $request->session()->regenerate();
            $request->session()->put('2fa_verified', true);
        }

        $plainToken = $this->createDeviceSession($user, $request);
        $this->audit->record($user->id, 'auth.register', User::class, $user->id, $request);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Qeydiyyat uğurla tamamlandı.',
                'user' => $this->serializeUser($user),
                'token' => $plainToken,
            ], 201);
        }

        return $user->hasAcceptedEthics()
            ? redirect()->route('placement.show')
            : redirect()->route('ethics.view');
    }

    public function login(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $user = User::where('email', strtolower($validated['email']))->first();

        if (! $user || ! Hash::check($validated['password'], $user->password_hash)) {
            $this->audit->record($user?->id, 'auth.login_failed', User::class, $user?->id, $request, [
                'email' => strtolower($validated['email']),
            ]);

            if ($request->expectsJson()) {
                return response()->json(['message' => 'E-poçt və ya parol yanlışdır.'], 401);
            }

            return back()->withErrors(['email' => 'E-poçt və ya parol yanlışdır.'])->onlyInput('email');
        }

        if ($user->isDisabled()) {
            $this->audit->record($user->id, 'auth.login_disabled', User::class, $user->id, $request);

            if ($request->expectsJson()) {
                return response()->json(['message' => 'Hesab deaktiv edilib.'], 403);
            }

            return back()->withErrors(['email' => 'Hesabınız deaktiv edilib.']);
        }

        Auth::login($user);
        if ($request->hasSession()) {
            $request->session()->regenerate();
        }

        $requires2fa = $user->hasTwoFactorEnabled();
        $requires2faSetup = $user->isAdmin() && ! $requires2fa;

        if ($request->hasSession()) {
            $request->session()->put('2fa_verified', ! $requires2fa && ! $requires2faSetup);
        }

        $user->forceFill(['last_seen_at' => now()])->save();

        $token = ($requires2fa || $requires2faSetup) ? null : $this->createDeviceSession($user, $request);
        $this->audit->record($user->id, 'auth.login', User::class, $user->id, $request, [
            'requires_2fa' => $requires2fa,
            'requires_2fa_setup' => $requires2faSetup,
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Giriş qəbul edildi.',
                'user' => $this->serializeUser($user),
                'requires_2fa' => $requires2fa,
                'requires_2fa_setup' => $requires2faSetup,
                'requires_ethics' => ! $user->hasAcceptedEthics(),
                'token' => $token,
            ]);
        }

        if ($requires2faSetup) {
            return redirect()->route('2fa.setup.view');
        }
        if ($requires2fa) {
            return redirect()->route('2fa.verify.view');
        }
        if (! $user->hasAcceptedEthics()) {
            return redirect()->route('ethics.view');
        }

        return redirect()->intended(route('dashboard'));
    }

    public function logout(Request $request): JsonResponse|RedirectResponse
    {
        $user = $request->user();
        $apiSession = $request->attributes->get('api_session');
        if ($apiSession instanceof UserSession) {
            $apiSession->delete();
        }

        if ($user) {
            $this->audit->record($user->id, 'auth.logout', User::class, $user->id, $request);
        }

        Auth::logout();
        if ($request->hasSession()) {
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Çıxış uğurla yerinə yetirildi.']);
        }

        return redirect()->route('home');
    }

    public function resetPassword(Request $request): JsonResponse|RedirectResponse
    {
        if ($request->filled('token')) {
            $validated = $request->validate([
                'email' => ['required', 'email'],
                'token' => ['required', 'string'],
                'password' => ['required', 'string', 'confirmed', Password::min(10)->letters()->mixedCase()->numbers()],
            ]);

            $record = DB::table('password_reset_tokens')
                ->where('email', strtolower($validated['email']))
                ->first();

            if (! $record || ! Hash::check($validated['token'], $record->token) || now()->diffInMinutes($record->created_at) > 60) {
                if ($request->expectsJson()) {
                    return response()->json(['message' => 'Bərpa kodu etibarsızdır və ya vaxtı bitib.'], 422);
                }

                return back()->withErrors(['token' => 'Bərpa kodu etibarsızdır və ya vaxtı bitib.']);
            }

            $user = User::where('email', strtolower($validated['email']))->first();
            if ($user) {
                $user->forceFill(['password_hash' => Hash::make($validated['password'])])->save();
                UserSession::where('user_id', $user->id)->delete();
                $this->audit->record($user->id, 'auth.password_reset_completed', User::class, $user->id, $request);
            }

            DB::table('password_reset_tokens')->where('email', strtolower($validated['email']))->delete();

            if ($request->expectsJson()) {
                return response()->json(['message' => 'Parol uğurla yeniləndi.']);
            }

            return redirect()->route('login')->with('status', 'Parolunuz yeniləndi. Daxil ola bilərsiniz.');
        }

        $validated = $request->validate([
            'email' => ['required', 'email'],
        ]);

        $email = strtolower($validated['email']);
        $user = User::where('email', $email)->first();

        if ($user && ! $user->isDisabled()) {
            $plainResetToken = Str::random(40);
            DB::table('password_reset_tokens')->updateOrInsert(
                ['email' => $email],
                ['token' => Hash::make($plainResetToken), 'created_at' => now()]
            );

            $resetUrl = url('/password/reset?email='.urlencode($email).'&token='.urlencode($plainResetToken));
            try {
                Mail::raw(
                    "CyberLab AZ parol bərpası:\n\nBu birdəfəlik link 60 dəqiqə ərzində etibarlıdır:\n{$resetUrl}\n\nKod: {$plainResetToken}\n",
                    function ($message) use ($email) {
                        $message->to($email)->subject('CyberLab AZ — Parol Bərpası');
                    }
                );
            } catch (\Throwable) {
                // Mail xətası istifadəçiyə sızdırılmır (user enumeration qoruması)
            }

            $this->audit->record($user->id, 'auth.password_reset_requested', User::class, $user->id, $request);
        }

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Əgər e-poçt qeydiyyatdadırsa, parol bərpası təlimatı göndərildi.',
            ]);
        }

        return back()->with('status', 'Əgər e-poçt qeydiyyatdadırsa, parol bərpası təlimatı göndərildi.');
    }

    public function enableTwoFactor(Request $request): JsonResponse|RedirectResponse
    {
        $user = $request->user();
        $isBearer = $request->attributes->has('api_session');

        // CRITICAL: Block 2FA setup/overwrite when 2FA is already enabled and session is unverified.
        if ($user->hasTwoFactorEnabled() && ! $isBearer && ! $request->session()->get('2fa_verified', false)) {
            $this->audit->record($user->id, 'auth.2fa_bypass_blocked', User::class, $user->id, $request);

            return response()->json([
                'message' => '2FA artıq aktivdir. Dəyişmək üçün əvvəlcə cari 2FA təsdiqləməlisiniz.',
            ], 403);
        }

        // If user already has 2FA enabled and wants to rotate/change it, require password + current TOTP.
        if ($user->hasTwoFactorEnabled() && $request->filled('code')) {
            $reauth = $request->validate([
                'current_password' => ['required', 'string'],
                'current_code' => ['required', 'string', 'regex:/^\d{6}$/'],
            ]);

            if (! Hash::check($reauth['current_password'], $user->password_hash)) {
                return response()->json(['message' => 'Cari parol yanlışdır.'], 403);
            }

            $curSlice = $this->totp->verifyCodeWithSlice($user->totp_secret, $reauth['current_code']);
            if ($curSlice === null || ($user->totp_last_used_slice !== null && $curSlice <= $user->totp_last_used_slice)) {
                return response()->json(['message' => 'Cari 2FA kodu yanlışdır və ya artıq istifadə edilib.'], 422);
            }
        }

        if (! $request->filled('code')) {
            $secret = $this->totp->generateSecret();
            if ($request->hasSession()) {
                $request->session()->put('pending_totp_secret', $secret);
            } else {
                cache()->put('pending_totp_'.$user->id, $secret, now()->addMinutes(10));
            }

            return response()->json([
                'secret' => $secret,
                'otpauth_uri' => $this->totp->getProvisioningUri($user->email, $secret),
            ]);
        }

        // Never accept client-supplied `secret` — only use server-stored pending secret.
        $validated = $request->validate([
            'code' => ['required', 'string', 'regex:/^\d{6}$/'],
        ]);

        $secret = ($request->hasSession() ? $request->session()->get('pending_totp_secret') : null)
            ?? cache()->get('pending_totp_'.$user->id);

        $matchedSlice = $secret ? $this->totp->verifyCodeWithSlice($secret, $validated['code']) : null;
        if (! $secret || $matchedSlice === null) {
            $this->audit->record($user->id, 'auth.2fa_enable_failed', User::class, $user->id, $request);

            if ($request->expectsJson()) {
                return response()->json(['message' => 'TOTP kodu yanlışdır.'], 422);
            }

            return back()->withErrors(['code' => 'TOTP kodu yanlışdır.']);
        }

        $plainRecovery = $this->totp->generateRecoveryCodes(8);
        $hashedRecovery = array_map(fn (string $c) => Hash::make($c), $plainRecovery);

        $user->forceFill([
            'totp_secret' => $secret,
            'totp_last_used_slice' => $matchedSlice,
            'totp_recovery_codes' => $hashedRecovery,
        ])->save();

        if ($request->hasSession()) {
            $request->session()->forget('pending_totp_secret');
            $request->session()->put('2fa_verified', true);
            $request->session()->flash('recovery_codes', $plainRecovery);
        }
        cache()->forget('pending_totp_'.$user->id);

        $token = $this->createDeviceSession($user, $request);
        $this->audit->record($user->id, 'auth.2fa_enabled', User::class, $user->id, $request);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => '2FA uğurla aktivləşdirildi.',
                'token' => $token,
                'recovery_codes' => $plainRecovery,
            ]);
        }

        return redirect()->route('dashboard')->with('status', '2FA uğurla aktivləşdirildi. Bərpa kodlarınızı təhlükəsiz yerdə saxlayın.');
    }

    public function verifyTwoFactor(Request $request): JsonResponse|RedirectResponse
    {
        $user = $request->user();
        $validated = $request->validate([
            'code' => ['required', 'string', 'min:6', 'max:16'],
        ]);

        if (! $user->totp_secret) {
            return response()->json(['message' => '2FA aktiv deyil.'], 422);
        }

        $rawCode = strtoupper(trim($validated['code']));
        $verified = false;
        $usedRecovery = false;

        if (preg_match('/^\d{6}$/', $rawCode)) {
            $matchedSlice = $this->totp->verifyCodeWithSlice($user->totp_secret, $rawCode);
            if ($matchedSlice !== null && ($user->totp_last_used_slice === null || $matchedSlice > $user->totp_last_used_slice)) {
                $user->forceFill(['totp_last_used_slice' => $matchedSlice])->save();
                $verified = true;
            }
        } else {
            // Single-use recovery code check
            $codes = $user->totp_recovery_codes ?? [];
            foreach ($codes as $idx => $hashed) {
                if (Hash::check($rawCode, $hashed)) {
                    unset($codes[$idx]);
                    $user->forceFill(['totp_recovery_codes' => array_values($codes)])->save();
                    $verified = true;
                    $usedRecovery = true;
                    break;
                }
            }
        }

        if (! $verified) {
            $this->audit->record($user->id, 'auth.2fa_verify_failed', User::class, $user->id, $request);

            if ($request->expectsJson()) {
                return response()->json(['message' => '2FA kodu yanlışdır və ya artıq istifadə edilib.'], 422);
            }

            return back()->withErrors(['code' => '2FA kodu yanlışdır və ya artıq istifadə edilib.']);
        }

        if ($request->hasSession()) {
            $request->session()->put('2fa_verified', true);
        }

        $token = $this->createDeviceSession($user, $request);
        $this->audit->record($user->id, $usedRecovery ? 'auth.2fa_recovery_used' : 'auth.2fa_verified', User::class, $user->id, $request);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => $usedRecovery ? 'Bərpa kodu ilə 2FA təsdiqləndi.' : '2FA təsdiqləndi.',
                'token' => $token,
            ]);
        }

        return $user->hasAcceptedEthics()
            ? redirect()->route('dashboard')
            : redirect()->route('ethics.view');
    }

    public function acceptEthics(Request $request): JsonResponse|RedirectResponse
    {
        $request->validate([
            'accept' => ['required', 'accepted'],
        ]);

        $user = $request->user();
        $user->forceFill(['ethics_accepted_at' => now()])->save();
        $this->audit->record($user->id, 'auth.ethics_accepted', User::class, $user->id, $request);

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Etik qaydalar qəbul edildi.']);
        }

        return redirect()->route('placement.show');
    }

    public function updatePreferences(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'theme' => ['required', 'in:dark,light'],
            'name' => ['sometimes', 'string', 'min:2', 'max:120'],
        ]);

        $user = $request->user();
        $user->forceFill([
            'theme' => $validated['theme'],
            'name' => $validated['name'] ?? $user->name,
        ])->save();

        if ($request->expectsJson()) {
            return response()->json(['user' => $this->serializeUser($user)]);
        }

        return back()->with('status', 'Tənzimləmələr yeniləndi.');
    }

    private function createDeviceSession(User $user, Request $request): string
    {
        $plain = Str::random(64);
        UserSession::create([
            'user_id' => $user->id,
            'token_hash' => hash('sha256', $plain),
            'ip' => $request->ip(),
            'user_agent' => Str::limit((string) $request->userAgent(), 500),
            'expires_at' => now()->addHours(12),
        ]);

        return $plain;
    }

    private function serializeUser(User $user): array
    {
        return [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'role' => $user->role,
            'theme' => $user->theme,
            'locale' => $user->locale,
            'has_2fa' => $user->hasTwoFactorEnabled(),
            'ethics_accepted' => $user->hasAcceptedEthics(),
        ];
    }
}
