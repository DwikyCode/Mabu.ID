@extends('layouts.user.auth')
@section('title', 'Masuk - MABU')

@section('content')
    <div class="flex flex-col w-full min-w-0">
        <div class="relative w-full py-10 sm:py-14 px-4 sm:px-margin flex items-center justify-center overflow-hidden">
            <div class="relative w-full max-w-[460px] mx-auto min-w-0">
                <div class="p-2 rounded-[28px] bg-[#EEF2F8]">
                <div
                    class="auth-card rounded-[20px] p-6 sm:p-8 transition-all border border-[#0B1220]/[0.08]" style="box-shadow:none;">
                    <div class="text-center mb-6 space-y-2">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#EEF2F8] text-xs font-medium text-on-surface">
                            <span class="w-4 h-4 rounded-full bg-[#DCEBFD] text-[#1257E3] inline-flex items-center justify-center">
                                <span class="material-symbols-outlined text-[12px]">login</span>
                            </span>
                            <span>Portal MABU</span>
                        </span>
                        <h1 class="font-headline-xl text-[28px] leading-tight text-on-surface tracking-tight">Masuk ke Akun <span class="text-[#1257E3]">MABU</span></h1>
                        <p class="font-body-sm text-body-sm text-on-surface-variant">
                            Akses lowongan part-time dan kelola jadwal fleksibelmu
                        </p>
                    </div>

                    <!-- Flash and Error Alerts -->
                    @if ($errors->any())
                        <div
                            class="mb-space-md p-3.5 rounded-xl bg-error/10 border border-error/20 text-error font-body-sm text-body-sm flex items-start gap-2.5">
                            <span class="material-symbols-outlined text-[20px] shrink-0 mt-0.5">error</span>
                            <div class="flex-1 min-w-0 space-y-0.5">
                                @foreach ($errors->all() as $error)
                                    <p>{{ $error }}</p>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @if (session('success'))
                        <div
                            class="mb-space-md p-3.5 rounded-xl bg-success/10 border border-success/20 text-success font-body-sm text-body-sm flex items-center gap-2.5">
                            <span class="material-symbols-outlined text-[20px] shrink-0">check_circle</span>
                            <span class="min-w-0">{{ session('success') }}</span>
                        </div>
                    @endif

                    <div
                        class="flex items-center justify-between gap-1 p-space-xs bg-surface-container-low rounded-lg mb-space-lg border border-border-light">
                        <button
                            class="flex-1 min-w-0 py-2 sm:py-1.5 px-2 text-center font-label-md text-label-md rounded-md bg-surface-container-lowest text-primary shadow-sm transition-all flex items-center justify-center gap-1 border border-border-light whitespace-nowrap"
                            id="role-student" type="button">
                            <span class="material-symbols-outlined text-[18px] shrink-0">school</span>
                            <span class="truncate">Mahasiswa</span>
                        </button>
                        <button
                            class="flex-1 min-w-0 py-2 sm:py-1.5 px-2 text-center font-label-md text-label-md rounded-md text-on-surface-variant hover:text-on-surface transition-all flex items-center justify-center gap-1 border border-transparent whitespace-nowrap"
                            id="role-partner" type="button">
                            <span class="material-symbols-outlined text-[18px] shrink-0">storefront</span>
                            <span class="truncate">Mitra Usaha</span>
                        </button>
                    </div>

                    <form class="space-y-space-md" method="POST" action="{{ route('login') }}">
                        @csrf
                        <input type="hidden" name="role" id="login-role" value="{{ old('role', 'student') }}">

                        <div>
                            <label class="block font-label-sm text-label-sm text-on-surface mb-1" for="identifier" id="login-identifier-label">
                                Email Kampus atau No. Handphone
                            </label>
                            <div class="relative flex items-center">
                                <span
                                    class="material-symbols-outlined absolute left-space-md text-[20px] text-on-surface-variant pointer-events-none">alternate_email</span>
                                <input
                                    class="w-full min-w-0 pl-11 pr-space-md py-2.5 rounded-lg bg-surface-container-low text-on-surface placeholder:text-text-faint-light font-body-sm text-body-sm focus:outline-none focus:bg-surface-container-lowest focus:ring-2 focus:ring-brand-500 transition-all border border-border-light"
                                    id="identifier" name="email" value="{{ old('email') }}"
                                    placeholder="nama@student.ac.id atau 0812..." required type="text" />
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
                                    id="password" name="password" placeholder="Minimal 8 karakter" required
                                    type="password" />
                                <button aria-label="Tampilkan atau sembunyikan kata sandi"
                                    class="absolute right-space-md text-on-surface-variant hover:text-on-surface focus:outline-none flex items-center justify-center"
                                    id="toggle-password" type="button">
                                    <span class="material-symbols-outlined text-[20px]" id="password-icon">visibility</span>
                                </button>
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-2 pt-1">
                            <label class="flex items-center gap-2 cursor-pointer select-none">
                                <input
                                    class="w-4 h-4 rounded text-brand-600 bg-surface-container-low border border-border-light focus:ring-brand-500 accent-brand-600 cursor-pointer shrink-0"
                                    id="remember" name="remember" type="checkbox" />
                                <span class="font-body-sm text-body-sm text-on-surface-variant">Ingat saya</span>
                            </label>
                            <a class="font-label-sm text-label-sm text-primary hover:underline transition-colors"
                                href="{{ route('password.request') }}">Lupa kata sandi?</a>
                        </div>

                        <button
                            class="w-full mt-2 py-3 px-space-lg rounded-full bg-[#0B1220] text-white font-label-md text-label-md hover:bg-[#1B2740] active:scale-[0.99] transition-all flex items-center justify-center gap-space-xs"
                            type="submit">
                            <span>Masuk Sekarang</span>
                            <span class="material-symbols-outlined text-[18px] shrink-0">arrow_forward</span>
                        </button>
                    </form>

                    <p class="text-center font-body-sm text-body-sm text-on-surface-variant mt-space-lg">
                        Belum punya akun?
                        <a class="font-label-md text-label-md text-primary hover:underline transition-colors ml-1 font-semibold"
                            href="{{ route('register') }}">Daftar Sekarang</a>
                    </p>
                </div>
                </div>

                <div class="mt-space-lg flex flex-col items-center gap-space-xs text-center px-2">
                    <p class="font-body-xs text-body-xs text-on-surface-variant max-w-xs">
                        Terintegrasi langsung dengan verifikasi OTP email kampus &amp; jadwal kuliah mahasiswa
                    </p>
                </div>
            </div>
        </div>
    </div>
@endsection
