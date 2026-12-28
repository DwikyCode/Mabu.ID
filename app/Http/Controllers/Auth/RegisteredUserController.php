<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Rules\CampusEmailDomain;
use App\Services\CampusOtpService;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function __construct(
        private readonly CampusOtpService $campusOtp,
    ) {}

    /**
     * Display the registration view.
     */
    public function create(Request $request): View
    {
        return view('auth.register', [
            'verifiedCampus' => $this->campusOtp->getVerifiedCampus($request),
            'pendingOtp'     => $this->campusOtp->getPendingEmail($request),
            'allowedDomains' => $this->campusOtp->allowedDomains(),
        ]);
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $roleInput = $request->input('role', User::ROLE_JOBSEEKER);
        $verifiedCampus = $this->campusOtp->getVerifiedCampus($request);

        // Jika pendaftar mahasiswa sudah verifikasi OTP email kampus, kunci email sesuai hasil verifikasi OTP
        if ($roleInput === User::ROLE_JOBSEEKER && $verifiedCampus !== null) {
            $request->merge([
                'email' => $verifiedCampus['email'],
            ]);
        }

        $emailRules = ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class];
        if ($roleInput === User::ROLE_JOBSEEKER) {
            $emailRules[] = new CampusEmailDomain();
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => $emailRules,
            'phone' => [
                'required',
                'string',
                'max:20',
                'regex:/^[0-9]{10,14}$/',
                'unique:'.User::class,
            ],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role' => ['required', 'string', 'in:jobseeker,employer'],
            'terms' => ['accepted'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email ini sudah terdaftar.',
            'phone.required' => 'Nomor WhatsApp / HP wajib diisi.',
            'phone.unique' => 'Nomor HP ini sudah terdaftar.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        $role = $validated['role'] === User::ROLE_EMPLOYER
            ? User::ROLE_EMPLOYER
            : User::ROLE_JOBSEEKER;

        $userAttributes = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'role' => $role,
            'password' => Hash::make($validated['password']),
        ];

        // Pendaftaran mahasiswa (jobseeker) wajib terverifikasi lewat OTP email akun kampus resmi
        if ($role === User::ROLE_JOBSEEKER) {
            if ($verifiedCampus === null) {
                throw ValidationException::withMessages([
                    'campus_email' => 'Pendaftaran mahasiswa wajib diverifikasi menggunakan kode OTP yang dikirim ke email akun kampus resmi terlebih dahulu.',
                ]);
            }

            if (! $this->campusOtp->isAllowedCampusEmail($validated['email']) || $validated['email'] !== $verifiedCampus['email']) {
                throw ValidationException::withMessages([
                    'email' => 'Email pendaftaran harus sesuai dengan email akun kampus resmi yang telah diverifikasi melalui OTP.',
                ]);
            }

            $userAttributes = array_merge($userAttributes, [
                'campus_sso_provider' => 'campus_email_otp',
                'campus_sso_id'       => 'otp:' . hash('sha256', $validated['email']),
                'campus_name'         => $verifiedCampus['campus'] ?? $this->campusOtp->detectCampusFromEmail($validated['email']),
                'campus_verified_at'  => now(),
                'email_verified_at'   => now(),
            ]);
        }

        $user = User::create($userAttributes);

        if ($role === User::ROLE_JOBSEEKER && $verifiedCampus !== null) {
            $user->dataDiri()->updateOrCreate(
                ['user_id' => $user->id],
                array_filter([
                    'education_level' => 'mahasiswa',
                    'campus'          => $verifiedCampus['campus'] ?? null,
                ], fn ($v) => filled($v))
            );

            $this->campusOtp->clearVerificationSession($request);
        }

        if (Auth::check()) {
            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        event(new Registered($user));

        Auth::login($user);
        $request->session()->regenerate();
        $request->session()->forget('url.intended');

        $redirectTo = $user->isEmployer()
            ? route('perusahaan.dashboard', absolute: false)
            : route('mabu.profil', absolute: false);

        return redirect($redirectTo)
            ->with('success', $user->isJobseeker()
                ? 'Pendaftaran akun mahasiswa terverifikasi OTP email kampus berhasil! Selamat datang di MABU.'
                : 'Pendaftaran akun berhasil! Selamat datang di MABU.');
    }
}
