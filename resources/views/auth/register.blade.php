@extends('layouts.user.auth')
@section('title', 'Daftar Akun - MABU')

@section('content')
    <div class="flex flex-col w-full min-w-0">
        <div class="relative w-full py-6 sm:py-space-xl px-4 sm:px-margin flex items-center justify-center overflow-hidden">
            <div
                class="absolute -top-32 -left-20 w-64 h-64 sm:w-96 sm:h-96 rounded-full bg-brand-100 opacity-60 dark:opacity-20 blur-3xl pointer-events-none">
            </div>
            <div
                class="absolute -bottom-24 -right-16 w-56 h-56 sm:w-80 sm:h-80 rounded-full bg-primary-fixed opacity-40 dark:opacity-20 blur-3xl pointer-events-none">
            </div>

            <div class="relative w-full max-w-[450px] mx-auto min-w-0">

                <!-- Kotak Utama (Ukuran, padding, border, dan radius disamakan dengan Login) -->
                <div
                    class="auth-card rounded-xl shadow-xl p-5 sm:p-space-xl md:p-space-2xl transition-all border border-border-light">
                    <div class="text-center mb-space-lg">
                        <h1 class="font-headline-xl text-headline-xl text-on-surface tracking-tight">Daftar Akun MABU</h1>
                        <p class="font-body-sm text-body-sm text-on-surface-variant mt-space-xxs">
                            Mulai temukan pekerjaan part-time fleksibel atau pasang lowongan untuk usaha Anda.
                        </p>
                    </div>

                    <!-- Validation Errors Alert -->
                    @if ($errors->any())
                        <div
                            class="mb-space-md p-3.5 rounded-xl bg-error/10 border border-error/20 text-error font-body-sm text-body-sm flex items-start gap-2.5">
                            <span class="material-symbols-outlined text-[20px] shrink-0 mt-0.5">error</span>
                            <div class="flex-1 min-w-0 break-words">
                                <span class="font-semibold block mb-0.5">Pendaftaran gagal:</span>
                                <ul class="list-disc list-inside space-y-0.5 text-xs">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    @endif

                    <!-- Kotak Pilihan Peran (Disamakan dengan tab segmented Login) -->
                    <div
                        class="flex items-center justify-between gap-1 p-space-xs bg-surface-container-low rounded-lg mb-space-lg border border-border-light">
                        <button
                            class="flex-1 min-w-0 py-2 sm:py-1.5 px-2 text-center font-label-md text-label-md rounded-md transition-all flex items-center justify-center gap-1.5 whitespace-nowrap {{ old('role', 'jobseeker') === 'jobseeker' ? 'bg-surface-container-lowest text-primary shadow-sm border border-border-light' : 'text-on-surface-variant hover:text-on-surface border border-transparent' }}"
                            id="role-jobseeker-btn" type="button">
                            <span class="material-symbols-outlined text-[18px] shrink-0">school</span>
                            <span class="truncate">Pencari Kerja</span>
                        </button>
                        <button
                            class="flex-1 min-w-0 py-2 sm:py-1.5 px-2 text-center font-label-md text-label-md rounded-md transition-all flex items-center justify-center gap-1.5 whitespace-nowrap {{ old('role') === 'employer' ? 'bg-surface-container-lowest text-primary shadow-sm border border-border-light' : 'text-on-surface-variant hover:text-on-surface border border-transparent' }}"
                            id="role-employer-btn" type="button">
                            <span class="material-symbols-outlined text-[18px] shrink-0">storefront</span>
                            <span class="truncate">Pemilik Usaha</span>
                        </button>
                    </div>

                    <form id="register-form" class="space-y-space-md" method="POST" action="{{ route('register') }}">
                        @csrf
                        <input id="selected-role" name="role" type="hidden" value="{{ old('role', 'jobseeker') }}">

                        <div>
                            <label class="block font-label-sm text-label-sm text-on-surface mb-1" for="fullname">Nama
                                Lengkap</label>
                            <div class="relative flex items-center">
                                <span
                                    class="material-symbols-outlined absolute left-space-md text-[20px] text-on-surface-variant pointer-events-none">person</span>
                                <input
                                    class="w-full min-w-0 pl-11 pr-space-md py-2.5 rounded-lg bg-surface-container-low text-on-surface placeholder:text-text-faint-light font-body-sm text-body-sm focus:outline-none focus:bg-surface-container-lowest focus:ring-2 focus:ring-brand-500 transition-all border border-border-light"
                                    id="fullname" name="name" value="{{ old('name') }}" placeholder="Contoh: Bagas Pratama"
                                    required type="text">
                            </div>
                        </div>

                        <div>
                            <label class="block font-label-sm text-label-sm text-on-surface mb-1" for="email">Email
                                Aktif</label>
                            <div class="relative flex items-center">
                                <span
                                    class="material-symbols-outlined absolute left-space-md text-[20px] text-on-surface-variant pointer-events-none">mail</span>
                                <input
                                    class="w-full min-w-0 pl-11 pr-space-md py-2.5 rounded-lg bg-surface-container-low text-on-surface placeholder:text-text-faint-light font-body-sm text-body-sm focus:outline-none focus:bg-surface-container-lowest focus:ring-2 focus:ring-brand-500 transition-all border border-border-light"
                                    id="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" required
                                    type="email">
                            </div>
                        </div>

                        <div>
                            <div class="flex flex-wrap items-center justify-between gap-1 mb-1">
                                <label class="block font-label-sm text-label-sm text-on-surface" for="phone">Nomor WhatsApp
                                    / HP</label>
                                <span class="font-body-xs text-body-xs text-text-faint-light">Untuk info shift &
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
                                    <span class="text-[11px]">Kombinasi huruf & angka</span>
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
                                    Syarat & Ketentuan
                                </a>
                                serta
                                <a class="text-primary hover:underline font-label-md font-medium" href="#">
                                    Kebijakan Privasi
                                </a>
                                MABU.
                            </label>
                        </div>

                        <button
                            class="w-full mt-2 py-3 px-space-lg rounded-full bg-brand-600 text-white font-label-md text-label-md hover:bg-brand-700 active:scale-[0.99] transition-all shadow-md flex items-center justify-center gap-space-xs"
                            id="submit-btn" type="submit">
                            <span>Daftar Sekarang</span>
                            <span class="material-symbols-outlined text-[18px] shrink-0">arrow_forward</span>
                        </button>
                    </form>

                    <div class="relative my-space-lg flex items-center justify-center">
                        <div class="w-full h-[1px] bg-border-light"></div>
                        <span
                            class="absolute px-space-md bg-surface-container-lowest font-body-xs text-body-xs text-on-surface-variant uppercase tracking-wider whitespace-nowrap">atau
                            daftar dengan</span>
                    </div>

                    <button
                        class="w-full py-2.5 px-space-md rounded-full bg-surface-container-low hover:bg-surface-container text-on-surface font-label-md text-label-md transition-all flex items-center justify-center gap-2.5 sm:gap-3 shadow-sm active:scale-[0.99] border border-border-light"
                        type="button" data-action="google-auth">
                        <svg aria-hidden="true" class="w-5 h-5 flex-shrink-0" viewBox="0 0 24 24">
                            <path
                                d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.8-2.4 3.65v3h3.86c2.26-2.09 3.68-5.17 3.68-9.09z"
                                fill="#4285F4"></path>
                            <path
                                d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"
                                fill="#34A853"></path>
                            <path
                                d="M5.27 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z"
                                fill="#FBBC05"></path>
                            <path
                                d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z"
                                fill="#EA4335"></path>
                        </svg>
                        <span class="truncate">Daftar dengan Google</span>
                    </button>

                    <p class="text-center font-body-sm text-body-sm text-on-surface-variant mt-space-lg">
                        Sudah punya akun?
                        <a class="font-label-md text-label-md text-primary hover:underline transition-colors ml-1 font-semibold"
                            href="{{ route('login') }}">Masuk di sini</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
@endsection