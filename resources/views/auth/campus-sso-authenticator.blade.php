@extends('layouts.user.auth')
@section('title', 'Verifikasi Google Authenticator - MABU')

@section('content')
    <div class="flex flex-col w-full min-w-0">
        <div class="relative w-full py-6 sm:py-space-xl px-4 sm:px-margin flex items-center justify-center overflow-hidden">
            <div
                class="absolute -top-32 -left-20 w-64 h-64 sm:w-96 sm:h-96 rounded-full bg-brand-100 opacity-60 dark:opacity-20 blur-3xl pointer-events-none">
            </div>
            <div
                class="absolute -bottom-24 -right-16 w-56 h-56 sm:w-80 sm:h-80 rounded-full bg-primary-fixed opacity-40 dark:opacity-20 blur-3xl pointer-events-none">
            </div>

            <div class="relative w-full max-w-[480px] mx-auto min-w-0">
                <div class="mb-space-sm flex items-center justify-center gap-1.5 bg-surface-container px-3.5 py-1.5 rounded-full w-fit max-w-full mx-auto shadow-sm border border-border-light text-center">
                    <span class="material-symbols-outlined text-[16px] text-primary shrink-0">security</span>
                    <span class="font-label-sm text-label-sm text-on-surface">Website SSO Kampus • Tahap 2 dari 2 (Google Authenticator)</span>
                </div>

                <div class="auth-card rounded-xl shadow-xl p-5 sm:p-space-xl md:p-space-2xl transition-all border border-border-light">
                    <div class="text-center mb-space-md">
                        <div class="w-12 h-12 mx-auto mb-3 rounded-2xl bg-brand-50 text-primary border border-brand-100 flex items-center justify-center">
                            <span class="material-symbols-outlined text-[26px]">qr_code_2</span>
                        </div>
                        <h1 class="font-headline-xl text-headline-xl text-on-surface tracking-tight">
                            Verifikasi Google Authenticator
                        </h1>
                        <p class="font-body-sm text-body-sm text-on-surface-variant mt-space-xxs">
                            @if ($requiresSetup)
                                Pindai QR Code di bawah menggunakan aplikasi <strong>Google Authenticator</strong>, lalu masukkan 6 digit kode OTP yang muncul.
                            @else
                                Buka aplikasi <strong>Google Authenticator</strong> Anda dan masukkan 6 digit kode verifikasi untuk akun kampus ini.
                            @endif
                        </p>
                    </div>

                    <!-- Identitas SSO Kampus yang sedang diverifikasi -->
                    <div class="mb-space-md p-3 rounded-xl bg-surface-container-low border border-border-light flex items-center gap-3">
                        <div class="w-9 h-9 rounded-lg bg-brand-600/10 text-primary flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-[20px]">school</span>
                        </div>
                        <div class="min-w-0">
                            <p class="font-label-sm text-label-sm font-bold text-on-surface truncate">
                                {{ $identity['name'] ?? 'Mahasiswa' }} • {{ $identity['campus'] ?? 'Kampus' }}
                            </p>
                            <p class="font-body-xs text-body-xs text-on-surface-variant truncate">
                                {{ $identity['email'] ?? '' }}
                                @if (! empty($identity['nim']))
                                    (NIM: {{ $identity['nim'] }})
                                @endif
                            </p>
                        </div>
                    </div>

                    @if ($errors->any())
                        <div class="mb-space-md p-3.5 rounded-xl bg-error/10 border border-error/20 text-error font-body-sm text-body-sm flex items-start gap-2.5">
                            <span class="material-symbols-outlined text-[20px] shrink-0 mt-0.5">error</span>
                            <div class="flex-1 min-w-0 break-words">
                                @foreach ($errors->all() as $error)
                                    <p>{{ $error }}</p>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @if ($requiresSetup)
                        <!-- Setup QR Code & Secret Key Google Authenticator -->
                        <div class="mb-space-md p-4 rounded-xl bg-surface-container-low border border-border-light text-center space-y-3">
                            <div class="inline-block p-3 bg-white rounded-xl border border-slate-200 shadow-2xs">
                                <img src="{{ $qrImageUrl }}"
                                     alt="QR Code Google Authenticator"
                                     width="184"
                                     height="184"
                                     class="w-[184px] h-[184px] mx-auto rounded-md">
                            </div>

                            <div class="space-y-1">
                                <p class="font-body-xs text-body-xs text-on-surface-variant">
                                    Tidak bisa scan QR? Masukkan <strong>Setup Key</strong> ini secara manual di Google Authenticator:
                                </p>
                                <div class="flex items-center justify-center gap-2">
                                    <code id="totp-secret-display"
                                          class="px-3 py-1.5 rounded-lg bg-surface-container-lowest border border-border-light font-mono text-xs font-bold tracking-wider text-on-surface select-all">
                                        {{ $formattedSecret }}
                                    </code>
                                    <button type="button"
                                            onclick="copyTotpSecret()"
                                            class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg border border-border-light bg-surface-container-lowest hover:bg-surface-container text-xs font-semibold text-primary transition-colors">
                                        <span class="material-symbols-outlined text-[15px]">content_copy</span>
                                        <span id="copy-secret-label">Salin</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('sso.campus.portal.authenticator.verify') }}" class="space-y-space-md">
                        @csrf

                        <div>
                            <label class="block font-label-sm text-label-sm text-on-surface mb-1.5 text-center" for="otp_code">
                                Kode 6 Digit Google Authenticator
                            </label>
                            <input
                                id="otp_code"
                                name="otp_code"
                                type="text"
                                inputmode="numeric"
                                autocomplete="one-time-code"
                                pattern="[0-9]{6}"
                                maxlength="6"
                                required
                                autofocus
                                value="{{ old('otp_code') }}"
                                placeholder="000000"
                                class="w-full py-3 px-4 rounded-xl bg-surface-container-low text-on-surface text-center font-mono text-2xl font-bold tracking-[0.45em] placeholder:tracking-[0.45em] placeholder:text-text-faint-light focus:outline-none focus:bg-surface-container-lowest focus:ring-2 focus:ring-brand-500 transition-all border border-border-light">
                            <p class="font-body-xs text-body-xs text-text-faint-light text-center mt-1.5">
                                Kode berganti setiap 30 detik di aplikasi Google Authenticator.
                            </p>
                        </div>

                        <div class="flex flex-col gap-2 pt-1">
                            <button
                                type="submit"
                                class="w-full py-3 px-space-lg rounded-full bg-brand-600 text-white font-label-md text-label-md hover:bg-brand-700 active:scale-[0.99] transition-all shadow-md flex items-center justify-center gap-2">
                                <span class="material-symbols-outlined text-[18px] shrink-0">verified_user</span>
                                <span>Verifikasi OTP &amp; Kirim Hasil ke MABU</span>
                            </button>

                            <a href="{{ ($intent ?? 'register') === 'login' ? route('login') : route('register') }}"
                               class="w-full py-2.5 px-space-lg rounded-full text-center font-label-md text-label-md text-on-surface-variant hover:text-on-surface hover:bg-surface-container-low transition-colors">
                                Batal &amp; Kembali
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    function copyTotpSecret() {
        const raw = @js($rawSecret ?? '');
        if (!raw) return;
        navigator.clipboard?.writeText(raw).then(() => {
            const label = document.getElementById('copy-secret-label');
            if (label) label.textContent = 'Tersalin!';
        });
    }
</script>
@endpush
