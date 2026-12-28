<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\CampusSsoService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CampusSsoController extends Controller
{
    public function __construct(
        private readonly CampusSsoService $campusSso,
    ) {}

    /**
     * Arahkan browser mahasiswa LANGSUNG ke website SSO resmi kampus masing-masing (OAuth2 / OIDC).
     */
    public function redirect(Request $request): RedirectResponse
    {
        $intent = $request->query('intent') === 'login' ? 'login' : 'register';
        $fallbackRoute = $intent === 'login' ? 'login' : 'register';

        $campusInput = trim((string) $request->query('campus', ''));
        $emailInput = mb_strtolower(trim((string) $request->query('email', '')));

        $emailHint = null;
        $targetDomain = '';

        if ($emailInput !== '') {
            if (! $this->campusSso->isAllowedCampusEmail($emailInput)) {
                return redirect()
                    ->route($fallbackRoute)
                    ->withErrors([
                        'sso' => 'Gunakan email kampus resmi berdomain akademik (seperti @student.telkomuniversity.ac.id, .ac.id, atau .edu).',
                    ])
                    ->withInput();
            }

            $emailHint = $emailInput;
            $targetDomain = $this->campusSso->extractRootDomain($emailInput);
        } elseif ($campusInput !== '') {
            $normalizedDomain = $this->campusSso->extractRootDomain($campusInput);
            if (! $this->campusSso->isAllowedCampusDomain($normalizedDomain)) {
                return redirect()
                    ->route($fallbackRoute)
                    ->withErrors([
                        'sso' => 'Domain kampus yang dipilih tidak valid.',
                    ]);
            }

            $targetDomain = $normalizedDomain;
        } elseif (filled(config('services.campus_sso.authorize_url'))) {
            $targetDomain = '';
        } else {
            return redirect()
                ->route($fallbackRoute)
                ->withErrors([
                    'sso' => 'Pilih kampus atau masukkan email kampus resmi Anda untuk diarahkan ke website SSO resmi kampus.',
                ]);
        }

        $state = Str::random(40);
        $request->session()->put(CampusSsoService::SESSION_STATE_KEY, $state);
        $request->session()->put(CampusSsoService::SESSION_INTENT_KEY, $intent);
        $request->session()->put(CampusSsoService::SESSION_CAMPUS_DOMAIN_KEY, $targetDomain);

        $officialUrl = $this->campusSso->buildOfficialCampusRedirectUrl($state, $targetDomain, $emailHint);

        return redirect()->away($officialUrl);
    }

    /**
     * Callback resmi OAuth2 / OIDC setelah mahasiswa menyelesaikan verifikasi di website resmi kampus.
     */
    public function callback(Request $request): RedirectResponse
    {
        $state = (string) $request->query('state', '');
        $code = (string) $request->query('code', '');
        $expectedState = (string) $request->session()->pull(CampusSsoService::SESSION_STATE_KEY, '');
        $intent = (string) $request->session()->pull(CampusSsoService::SESSION_INTENT_KEY, 'register');
        $campusDomain = (string) $request->session()->pull(CampusSsoService::SESSION_CAMPUS_DOMAIN_KEY, '');

        $fallbackRoute = $intent === 'login' ? 'login' : 'register';

        if ($request->filled('error')) {
            return redirect()
                ->route($fallbackRoute)
                ->withErrors(['sso' => 'Autentikasi di website resmi SSO Kampus dibatalkan atau ditolak.']);
        }

        if ($state === '' || $expectedState === '' || ! hash_equals($expectedState, $state) || $code === '') {
            return redirect()
                ->route($fallbackRoute)
                ->withErrors(['sso' => 'Token state atau authorization code dari SSO Kampus tidak valid. Silakan ulangi verifikasi.']);
        }

        try {
            $identity = $this->campusSso->exchangeCodeForIdentity($code, $campusDomain ?: null);
        } catch (ValidationException $e) {
            return redirect()
                ->route($fallbackRoute)
                ->withErrors($e->errors());
        }

        $existingUser = User::query()
            ->where('campus_sso_id', $identity['sso_id'])
            ->orWhere('email', $identity['email'])
            ->first();

        if ($intent === 'login') {
            if ($existingUser !== null) {
                if (! $existingUser->isJobseeker()) {
                    return redirect()
                        ->route('login')
                        ->withErrors(['email' => 'Akun dengan email ini bukan akun mahasiswa. Silakan masuk menggunakan form login standar.']);
                }

                $this->syncUserCampusSsoData($existingUser, $identity);

                if (Auth::check()) {
                    Auth::guard('web')->logout();
                    $request->session()->invalidate();
                    $request->session()->regenerateToken();
                }

                Auth::login($existingUser, remember: true);
                $request->session()->regenerate();
                $request->session()->forget('url.intended');

                return redirect($existingUser->dashboardRoute())
                    ->with('success', "Berhasil masuk melalui website resmi SSO {$identity['campus']}!");
            }

            $this->campusSso->storeVerifiedIdentity($request, $identity);

            return redirect()
                ->route('register')
                ->with('success', "Mahasiswa berhasil diverifikasi oleh website resmi SSO {$identity['campus']}! Silakan lengkapi pendaftaran akun MABU di bawah.");
        }

        // Intent = register
        if ($existingUser !== null) {
            return redirect()
                ->route('login')
                ->with('success', "Email kampus {$identity['email']} sudah terdaftar di MABU. Silakan masuk melalui SSO Kampus atau kata sandi Anda.");
        }

        $this->campusSso->storeVerifiedIdentity($request, $identity);

        return redirect()
            ->route('register')
            ->with('success', "Mahasiswa berhasil diverifikasi melalui website resmi SSO {$identity['campus']}!");
    }

    /**
     * Hapus sesi verifikasi SSO Kampus agar pendaftar dapat mengganti akun kampus.
     */
    public function reset(Request $request): RedirectResponse
    {
        $this->campusSso->clearVerifiedIdentity($request);

        return redirect()
            ->route('register')
            ->with('success', 'Sesi verifikasi SSO Kampus telah direset. Silakan verifikasi ulang di website resmi kampus Anda.');
    }

    /**
     * @param  array<string, mixed>  $identity
     */
    private function syncUserCampusSsoData(User $user, array $identity): void
    {
        $user->forceFill([
            'campus_sso_provider' => $identity['provider'],
            'campus_sso_id'       => $user->campus_sso_id ?: $identity['sso_id'],
            'campus_name'         => $identity['campus'] ?? $user->campus_name,
            'student_nim'         => $identity['nim'] ?: $user->student_nim,
            'campus_verified_at'  => $user->campus_verified_at ?? now(),
            'email_verified_at'   => $user->email_verified_at ?? now(),
        ])->save();
    }
}
