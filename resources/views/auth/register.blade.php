@extends('layouts.user.auth')
@section('title', 'Daftar Akun - MABU')

@section('content')
    @php
        $selectedRole = old('role', in_array(request()->query('role'), ['jobseeker', 'employer'], true) ? request()->query('role') : 'jobseeker');
        $hasVerifiedCampus = ! empty($verifiedCampus) && is_array($verifiedCampus);
        $hasPendingOtp = ! $hasVerifiedCampus && ! empty($pendingOtp) && is_array($pendingOtp);
        $showFormInitially = $selectedRole === 'employer' || $hasVerifiedCampus;
    @endphp

    <div class="flex flex-col w-full min-w-0">
        <div class="relative w-full py-10 sm:py-14 px-4 sm:px-margin flex items-center justify-center overflow-hidden">
            <div class="relative w-full max-w-[470px] mx-auto min-w-0">
                <div class="p-2 rounded-[28px] bg-[#EEF2F8]">
                <!-- Kotak Utama -->
                <div
                    class="auth-card rounded-[20px] p-6 sm:p-8 transition-all border border-[#0B1220]/[0.08]" style="box-shadow:none;"
                    data-has-sso="{{ $hasVerifiedCampus ? 'true' : 'false' }}"
                    data-sso-email="{{ $hasVerifiedCampus ? $verifiedCampus['email'] : '' }}"
                    data-sso-name="">
                    <div class="text-center mb-6 space-y-2">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#EEF2F8] text-xs font-medium text-on-surface">
                            <span class="w-4 h-4 rounded-full bg-[#DCEBFD] text-[#1257E3] inline-flex items-center justify-center">
                                <span class="material-symbols-outlined text-[12px]">person_add</span>
                            </span>
                            <span>Pendaftaran Akun</span>
                        </span>
                        <h1 class="font-headline-xl text-[28px] leading-tight text-on-surface tracking-tight">Daftar Akun <span class="text-[#1257E3]">MABU</span></h1>
                        <p class="font-body-sm text-body-sm text-on-surface-variant">
                            Verifikasi mahasiswa dengan kode OTP ke email akun kampus, atau daftar sebagai Pemilik Usaha.
                        </p>
                    </div>

                    <!-- Flash Success Alert -->
                    @if (session('success'))
                        <div
                            class="mb-space-md p-3.5 rounded-xl bg-success/10 border border-success/20 text-success font-body-sm text-body-sm flex items-start gap-2.5">
                            <span class="material-symbols-outlined text-[20px] shrink-0 mt-0.5">check_circle</span>
                            <span class="flex-1 min-w-0 break-words">{{ session('success') }}</span>
                        </div>
                    @endif

                    <!-- Validation Errors Alert -->
                    @if ($errors->any())
                        <div
                            class="mb-space-md p-3.5 rounded-xl bg-error/10 border border-error/20 text-error font-body-sm text-body-sm flex items-start gap-2.5">
                            <span class="material-symbols-outlined text-[20px] shrink-0 mt-0.5">error</span>
                            <div class="flex-1 min-w-0 break-words">
                                <span class="font-semibold block mb-0.5">Verifikasi / Pendaftaran gagal:</span>
                                <ul class="list-disc list-inside space-y-0.5 text-xs">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    @endif

                    <!-- Kotak Pilihan Peran -->
                    <div
                        class="flex items-center justify-between gap-1 p-space-xs bg-surface-container-low rounded-lg mb-space-lg border border-border-light">
                        <button
                            class="flex-1 min-w-0 py-2 sm:py-1.5 px-2 text-center font-label-md text-label-md rounded-md transition-all flex items-center justify-center gap-1.5 whitespace-nowrap {{ $selectedRole === 'jobseeker' ? 'bg-surface-container-lowest text-primary shadow-sm border border-border-light' : 'text-on-surface-variant hover:text-on-surface border border-transparent' }}"
                            id="role-jobseeker-btn" type="button">
                            <span class="material-symbols-outlined text-[18px] shrink-0">school</span>
                            <span class="truncate">Mahasiswa</span>
                        </button>
                        <button
                            class="flex-1 min-w-0 py-2 sm:py-1.5 px-2 text-center font-label-md text-label-md rounded-md transition-all flex items-center justify-center gap-1.5 whitespace-nowrap {{ $selectedRole === 'employer' ? 'bg-surface-container-lowest text-primary shadow-sm border border-border-light' : 'text-on-surface-variant hover:text-on-surface border border-transparent' }}"
                            id="role-employer-btn" type="button">
                            <span class="material-symbols-outlined text-[18px] shrink-0">storefront</span>
                            <span class="truncate">Pemilik Usaha</span>
                        </button>
                    </div>

                    <!-- Gate Verifikasi OTP Email Kampus (Khusus Mahasiswa sebelum verifikasi) -->
                    <div id="campus-sso-gate"
                         class="{{ $selectedRole === 'jobseeker' && ! $hasVerifiedCampus ? '' : 'hidden' }} space-y-4">
                        <div class="p-4 rounded-xl bg-brand-50/70 border border-brand-100 space-y-2">
                            <div class="flex items-start gap-3">
                                <div class="w-10 h-10 rounded-xl bg-brand-600 text-white flex items-center justify-center shrink-0">
                                    <span class="material-symbols-outlined text-[22px]">mark_email_read</span>
                                </div>
                                <div class="min-w-0">
                                    <h2 class="font-label-md text-label-md font-bold text-on-surface">
                                        Verifikasi OTP Email Akun Kampus
                                    </h2>
                                    <p class="font-body-xs text-body-xs text-on-surface-variant mt-1 leading-relaxed">
                                        Kode OTP 6 digit hanya akan dikirim ke <strong>email akun kampus resmi</strong> (domain <code>.ac.id</code> / <code>.edu</code>). Email biasa seperti Gmail atau Yahoo tidak dapat menerima OTP.
                                    </p>
                                </div>
                            </div>
                        </div>

                        @if (! $hasPendingOtp)
                            <!-- Langkah 1: Input Email Kampus & Kirim OTP -->
                            <form method="POST" action="{{ route('campus.otp.send') }}" class="space-y-3">
                                @csrf
                                <div>
                                    <label class="block font-label-sm text-label-sm text-on-surface mb-1" for="campus_email">
                                        Email Akun Kampus Resmi
                                    </label>
                                    <div class="relative flex items-center">
                                        <span class="material-symbols-outlined absolute left-space-md text-[20px] text-on-surface-variant pointer-events-none">alternate_email</span>
                                        <input
                                            id="campus_email"
                                            name="campus_email"
                                            type="email"
                                            required
                                            value="{{ old('campus_email') }}"
                                            placeholder="nama@student.telkomuniversity.ac.id"
                                            class="w-full min-w-0 pl-11 pr-space-md py-2.5 rounded-lg bg-surface-container-low text-on-surface placeholder:text-text-faint-light font-body-sm text-body-sm focus:outline-none focus:bg-surface-container-lowest focus:ring-2 focus:ring-brand-500 transition-all border border-border-light">
                                    </div>
                                </div>

                                <button type="submit"
                                        id="btn-send-campus-otp"
                                        class="w-full py-3 px-space-lg rounded-full bg-[#0B1220] text-white font-label-md text-label-md hover:bg-[#1B2740] active:scale-[0.99] transition-all flex items-center justify-center gap-2">
                                    <span class="material-symbols-outlined text-[20px] shrink-0">send</span>
                                    <span>Kirim Kode OTP ke Email Kampus</span>
                                </button>
                            </form>
                        @else
                            <!-- Langkah 2: Masukkan 6 Digit Kode OTP dari Inbox Email Kampus -->
                            <div class="p-3.5 rounded-xl bg-surface-container-low border border-border-light space-y-1">
                                <p class="font-label-sm text-label-sm font-bold text-on-surface">
                                    OTP dikirim ke {{ $pendingOtp['campus_name'] }}
                                </p>
                                <p class="font-body-xs text-body-xs text-on-surface-variant break-all">
                                    {{ $pendingOtp['email'] }} • Berlaku 10 menit
                                </p>
                            </div>

                            <form method="POST" action="{{ route('campus.otp.verify') }}" class="space-y-3">
                                @csrf
                                <input type="hidden" name="campus_email" value="{{ $pendingOtp['email'] }}">

                                <div>
                                    <label class="block font-label-sm text-label-sm text-on-surface mb-1.5 text-center" for="otp_code">
                                        Masukkan 6 Digit Kode OTP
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
                                </div>

                                <button type="submit"
                                        id="btn-verify-campus-otp"
                                        class="w-full py-3 px-space-lg rounded-full bg-brand-600 text-white font-label-md text-label-md hover:bg-brand-700 active:scale-[0.99] transition-all shadow-md flex items-center justify-center gap-2">
                                    <span class="material-symbols-outlined text-[20px] shrink-0">verified_user</span>
                                    <span>Verifikasi Kode OTP</span>
                                </button>
                            </form>

                            <div class="flex items-center justify-between gap-2 pt-1 text-xs">
                                <form method="POST" action="{{ route('campus.otp.send') }}">
                                    @csrf
                                    <input type="hidden" name="campus_email" value="{{ $pendingOtp['email'] }}">
                                    <button type="submit" class="font-semibold text-primary hover:underline">
                                        Kirim Ulang OTP
                                    </button>
                                </form>

                                <form method="POST" action="{{ route('campus.otp.reset') }}">
                                    @csrf
                                    <button type="submit" class="font-semibold text-on-surface-variant hover:text-error underline">
                                        Ganti Email Kampus
                                    </button>
                                </form>
                            </div>
                        @endif
                    </div>

                    <!-- Badge Status Terverifikasi OTP Email Kampus -->
                    @if ($hasVerifiedCampus)
                        <div id="campus-sso-verified-badge"
                             class="{{ $selectedRole === 'jobseeker' ? '' : 'hidden' }} mb-space-md p-3.5 rounded-xl bg-success/10 border border-success/25 space-y-2">
                            <div class="flex items-start justify-between gap-2">
                                <div class="flex items-start gap-2.5 min-w-0">
                                    <span class="material-symbols-outlined text-[20px] text-success shrink-0 mt-0.5">verified</span>
                                    <div class="min-w-0">
                                        <p class="font-label-sm text-label-sm font-bold text-success">
                                            Email Akun Kampus Terverifikasi OTP
                                        </p>
                                        <p class="font-body-xs text-body-xs text-on-surface truncate">
                                            {{ $verifiedCampus['campus'] ?? 'Kampus Terverifikasi' }}
                                        </p>
                                        <p class="font-body-xs text-body-xs text-on-surface-variant truncate">
                                            {{ $verifiedCampus['email'] }}
                                        </p>
                                    </div>
                                </div>

                                <form method="POST" action="{{ route('campus.otp.reset') }}" class="shrink-0">
                                    @csrf
                                    <button type="submit"
                                            class="text-[11px] font-semibold text-on-surface-variant hover:text-error underline transition-colors">
                                        Ganti Email
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endif

                    <!-- Form Pendaftaran -->
                    <form id="register-form"
                          class="{{ $showFormInitially ? '' : 'hidden' }} space-y-space-md"
                          method="POST"
                          action="{{ route('register') }}">
                        @csrf
                        <input id="selected-role" name="role" type="hidden" value="{{ $selectedRole }}">

                        <div>
                            <label class="block font-label-sm text-label-sm text-on-surface mb-1" for="fullname">Nama
                                Lengkap</label>
                            <div class="relative flex items-center">
                                <span
                                    class="material-symbols-outlined absolute left-space-md text-[20px] text-on-surface-variant pointer-events-none">person</span>
                                <input
                                    class="w-full min-w-0 pl-11 pr-space-md py-2.5 rounded-lg bg-surface-container-low text-on-surface placeholder:text-text-faint-light font-body-sm text-body-sm focus:outline-none focus:bg-surface-container-lowest focus:ring-2 focus:ring-brand-500 transition-all border border-border-light"
                                    id="fullname" name="name" value="{{ old('name') }}"
                                    placeholder="Contoh: Bagas Pratama"
                                    required type="text">
                            </div>
                        </div>

                        <div>
                            <div class="flex flex-wrap items-center justify-between gap-1 mb-1">
                                <label class="block font-label-sm text-label-sm text-on-surface" for="email" id="email-field-label">
                                    {{ $selectedRole === 'jobseeker' && $hasVerifiedCampus ? 'Email Kampus (Terverifikasi OTP)' : 'Email Aktif' }}
                                </label>
                                @if ($hasVerifiedCampus)
                                    <span id="email-sso-lock-badge"
                                          class="{{ $selectedRole === 'jobseeker' ? '' : 'hidden' }} text-[11px] font-semibold text-success">
                                        Terverifikasi OTP
                                    </span>
                                @endif
                            </div>
                            <div class="relative flex items-center">
                                <span
                                    class="material-symbols-outlined absolute left-space-md text-[20px] text-on-surface-variant pointer-events-none">mail</span>
                                <input
                                    class="w-full min-w-0 pl-11 pr-space-md py-2.5 rounded-lg bg-surface-container-low text-on-surface placeholder:text-text-faint-light font-body-sm text-body-sm focus:outline-none focus:bg-surface-container-lowest focus:ring-2 focus:ring-brand-500 transition-all border border-border-light"
                                    id="email" name="email"
                                    value="{{ old('email', $selectedRole === 'jobseeker' && $hasVerifiedCampus ? ($verifiedCampus['email'] ?? '') : '') }}"
                                    placeholder="nama@email.com"
                                    {{ $selectedRole === 'jobseeker' && $hasVerifiedCampus ? 'readonly' : '' }}
                                    required type="email">
                            </div>
                        </div>

                        <div>
                            <div class="flex flex-wrap items-center justify-between gap-1 mb-1">
                                <label class="block font-label-sm text-label-sm text-on-surface" for="phone">Nomor WhatsApp
                                    / HP</label>
                                <span class="font-body-xs text-body-xs text-text-faint-light">Untuk info shift &amp;
                                    kontak</span>
                            </div>
                            <div class="relative flex items-center">
                                <span
                                    class="material-symbols-outlined absolute left-space-md text-[20px] text-on-surface-variant pointer-events-none">call</span>
                                <input
                                    class="w-full min-w-0 pl-11 pr-space-md py-2.5 rounded-lg bg-surface-container-low text-on-surface placeholder:text-text-faint-light font-body-sm text-body-sm focus:outline-none focus:bg-surface-container-lowest focus:ring-2 focus:ring-brand-500 transition-all border border-border-light"
                                    id="phone" name="phone" value="{{ old('phone') }}" pattern="[0-9]{10,14}"
                                    placeholder="081234567890" required type="tel">
                            </div>
                        </div>

                        <div>
                            <label class="block font-label-sm text-label-sm text-on-surface mb-1" for="password">Kata
                                Sandi</label>
                            <div class="relative flex items-center">
                                <span
                                    class="material-symbols-outlined absolute left-space-md text-[20px] text-on-surface-variant pointer-events-none">lock</span>
                                <input
                                    class="w-full min-w-0 pl-11 pr-11 py-2.5 rounded-lg bg-surface-container-low text-on-surface placeholder:text-text-faint-light font-body-sm text-body-sm focus:outline-none focus:bg-surface-container-lowest focus:ring-2 focus:ring-brand-500 transition-all border border-border-light"
                                    id="password" name="password" placeholder="Minimal 8 karakter" required type="password">
                                <button aria-label="Tampilkan atau sembunyikan kata sandi"
                                    class="absolute right-space-md text-on-surface-variant hover:text-on-surface focus:outline-none flex items-center justify-center"
                                    id="toggle-reg-password" data-toggle="password" data-target="password"
                                    data-icon="password-toggle-icon" type="button">
                                    <span class="material-symbols-outlined text-[20px]"
                                        id="password-toggle-icon">visibility</span>
                                </button>
                            </div>
                            <div class="flex flex-col gap-1 mt-1.5">
                                <div
                                    class="grid grid-cols-4 gap-1 h-1.5 w-full rounded-full overflow-hidden bg-surface-container">
                                    <div class="h-full bg-border-light transition-colors" id="bar-1"></div>
                                    <div class="h-full bg-border-light transition-colors" id="bar-2"></div>
                                    <div class="h-full bg-border-light transition-colors" id="bar-3"></div>
                                    <div class="h-full bg-border-light transition-colors" id="bar-4"></div>
                                </div>
                                <div
                                    class="flex flex-wrap items-center justify-between gap-1 text-body-xs font-body-xs text-text-faint-light">
                                    <span id="strength-label">Kekuatan sandi</span>
                                    <span class="text-[11px]">Kombinasi huruf &amp; angka</span>
                                </div>
                            </div>
                        </div>

                        <div>
                            <label class="block font-label-sm text-label-sm text-on-surface mb-1"
                                for="password_confirmation">Konfirmasi Kata Sandi</label>
                            <div class="relative flex items-center">
                                <span
                                    class="material-symbols-outlined absolute left-space-md text-[20px] text-on-surface-variant pointer-events-none">lock_reset</span>
                                <input
                                    class="w-full min-w-0 pl-11 pr-11 py-2.5 rounded-lg bg-surface-container-low text-on-surface placeholder:text-text-faint-light font-body-sm text-body-sm focus:outline-none focus:bg-surface-container-lowest focus:ring-2 focus:ring-brand-500 transition-all border border-border-light"
                                    id="password_confirmation" name="password_confirmation" placeholder="Ulangi kata sandi"
                                    required type="password">
                                <button aria-label="Tampilkan atau sembunyikan konfirmasi kata sandi"
                                    class="absolute right-space-md text-on-surface-variant hover:text-on-surface focus:outline-none flex items-center justify-center"
                                    id="toggle-confirm-password" data-toggle="password" data-target="password_confirmation"
                                    data-icon="confirm-toggle-icon" type="button">
                                    <span class="material-symbols-outlined text-[20px]"
                                        id="confirm-toggle-icon">visibility</span>
                                </button>
                            </div>
                            <p class="hidden text-error font-body-xs text-body-xs flex items-center gap-1 mt-1"
                                id="match-error">
                                <span class="material-symbols-outlined text-[14px] shrink-0">error</span>
                                <span>Kata sandi tidak cocok.</span>
                            </p>
                        </div>

                        <div class="flex items-start gap-2 pt-1">
                            <input
                                class="w-4 h-4 mt-0.5 rounded text-brand-600 bg-surface-container-low border border-border-light focus:ring-brand-500 accent-brand-600 cursor-pointer shrink-0"
                                id="terms" name="terms" type="checkbox" value="1" required
                                {{ old('terms') ? 'checked' : '' }}>
                            <label
                                class="min-w-0 font-body-sm text-body-sm text-on-surface-variant select-none cursor-pointer leading-tight"
                                for="terms">
                                Saya menyetujui
                                <a class="text-primary hover:underline font-label-md font-medium" href="#">
                                    Syarat &amp; Ketentuan
                                </a>
                                serta
                                <a class="text-primary hover:underline font-label-md font-medium" href="#">
                                    Kebijakan Privasi
                                </a>
                                MABU.
                            </label>
                        </div>

                        <button
                            class="w-full mt-2 py-3 px-space-lg rounded-full bg-[#0B1220] text-white font-label-md text-label-md hover:bg-[#1B2740] active:scale-[0.99] transition-all flex items-center justify-center gap-space-xs"
                            id="submit-btn" type="submit">
                            <span>Daftar Sekarang</span>
                            <span class="material-symbols-outlined text-[18px] shrink-0">arrow_forward</span>
                        </button>
                    </form>

                    <p class="text-center font-body-sm text-body-sm text-on-surface-variant mt-space-lg">
                        Sudah punya akun?
                        <a class="font-label-md text-label-md text-primary hover:underline transition-colors ml-1 font-semibold"
                            href="{{ route('login') }}">Masuk di sini</a>
                    </p>
                </div>
                </div>
            </div>
        </div>
    </div>
@endsection
