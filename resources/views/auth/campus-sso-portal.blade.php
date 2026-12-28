@extends('layouts.user.auth')
@section('title', 'Autentikasi SSO Kampus - MABU')

@section('content')
    <div class="flex flex-col w-full min-w-0">
        <div class="relative w-full py-6 sm:py-space-xl px-4 sm:px-margin flex items-center justify-center overflow-hidden">
            <div
                class="absolute -top-32 -left-20 w-64 h-64 sm:w-96 sm:h-96 rounded-full bg-brand-100 opacity-60 dark:opacity-20 blur-3xl pointer-events-none">
            </div>
            <div
                class="absolute -bottom-24 -right-16 w-56 h-56 sm:w-80 sm:h-80 rounded-full bg-primary-fixed opacity-40 dark:opacity-20 blur-3xl pointer-events-none">
            </div>

            <div class="relative w-full max-w-[490px] mx-auto min-w-0">
                <div class="mb-space-sm flex items-center justify-center gap-1.5 bg-surface-container px-3.5 py-1.5 rounded-full w-fit max-w-full mx-auto shadow-sm border border-border-light text-center">
                    <span class="material-symbols-outlined text-[16px] text-primary shrink-0">verified_user</span>
                    <span class="font-label-sm text-label-sm text-on-surface">{{ $providerName ?? 'SSO Kampus' }} • Verifikasi Domain Kampus</span>
                </div>

                <div class="auth-card rounded-xl shadow-xl p-5 sm:p-space-xl md:p-space-2xl transition-all border border-border-light">
                    <div class="text-center mb-space-lg">
                        <div class="w-12 h-12 mx-auto mb-3 rounded-2xl bg-brand-50 text-primary border border-brand-100 flex items-center justify-center">
                            <span class="material-symbols-outlined text-[26px]">school</span>
                        </div>
                        <h1 class="font-headline-xl text-headline-xl text-on-surface tracking-tight">Verifikasi SSO Kampus</h1>
                        <p class="font-body-sm text-body-sm text-on-surface-variant mt-space-xxs">
                            Masukkan <strong>email akun kampus resmi</strong> Anda. Sistem akan langsung menghubungi domain verifikasi kampus masing-masing (misalnya <code>sso.telkomuniversity.ac.id</code>, <code>sso.itb.ac.id</code>, dll.) tanpa memerlukan kata sandi akun kampus.
                        </p>
                    </div>

                    @if ($errors->any())
                        <div class="mb-space-md p-3.5 rounded-xl bg-error/10 border border-error/20 text-error font-body-sm text-body-sm flex items-start gap-2.5">
                            <span class="material-symbols-outlined text-[20px] shrink-0 mt-0.5">error</span>
                            <div class="flex-1 min-w-0 break-words">
                                <span class="font-semibold block mb-0.5">Verifikasi SSO gagal:</span>
                                <ul class="list-disc list-inside space-y-0.5 text-xs">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('sso.campus.portal.authorize') }}" class="space-y-space-md">
                        @csrf
                        <input type="hidden" name="state" value="{{ $state }}">

                        <div>
                            <label class="block font-label-sm text-label-sm text-on-surface mb-1" for="campus_email">
                                Email Kampus Resmi
                            </label>
                            <div class="relative flex items-center">
                                <span class="material-symbols-outlined absolute left-space-md text-[20px] text-on-surface-variant pointer-events-none">alternate_email</span>
                                <input
                                    id="campus_email"
                                    name="campus_email"
                                    type="email"
                                    required
                                    value="{{ old('campus_email', $loginHint) }}"
                                    placeholder="nama@student.telkomuniversity.ac.id"
                                    class="w-full min-w-0 pl-11 pr-space-md py-2.5 rounded-lg bg-surface-container-low text-on-surface placeholder:text-text-faint-light font-body-sm text-body-sm focus:outline-none focus:bg-surface-container-lowest focus:ring-2 focus:ring-brand-500 transition-all border border-border-light">
                            </div>
                            <p class="font-body-xs text-body-xs text-text-faint-light mt-1">
                                Mendukung domain kampus resmi seperti <code>.ac.id</code> atau <code>.edu</code>.
                            </p>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block font-label-sm text-label-sm text-on-surface mb-1" for="full_name">
                                    Nama Lengkap (KTM)
                                </label>
                                <input
                                    id="full_name"
                                    name="full_name"
                                    type="text"
                                    required
                                    value="{{ old('full_name') }}"
                                    placeholder="Bagas Pratama"
                                    class="w-full min-w-0 px-3.5 py-2.5 rounded-lg bg-surface-container-low text-on-surface placeholder:text-text-faint-light font-body-sm text-body-sm focus:outline-none focus:bg-surface-container-lowest focus:ring-2 focus:ring-brand-500 transition-all border border-border-light">
                            </div>

                            <div>
                                <label class="block font-label-sm text-label-sm text-on-surface mb-1" for="nim">
                                    NIM / NPM
                                </label>
                                <input
                                    id="nim"
                                    name="nim"
                                    type="text"
                                    required
                                    value="{{ old('nim') }}"
                                    placeholder="1202220123"
                                    class="w-full min-w-0 px-3.5 py-2.5 rounded-lg bg-surface-container-low text-on-surface placeholder:text-text-faint-light font-body-sm text-body-sm focus:outline-none focus:bg-surface-container-lowest focus:ring-2 focus:ring-brand-500 transition-all border border-border-light">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block font-label-sm text-label-sm text-on-surface mb-1" for="campus_name">
                                    Asal Perguruan Tinggi
                                </label>
                                <input
                                    id="campus_name"
                                    name="campus_name"
                                    type="text"
                                    value="{{ old('campus_name') }}"
                                    placeholder="Otomatis dari email kampus"
                                    class="w-full min-w-0 px-3.5 py-2.5 rounded-lg bg-surface-container-low text-on-surface placeholder:text-text-faint-light font-body-sm text-body-sm focus:outline-none focus:bg-surface-container-lowest focus:ring-2 focus:ring-brand-500 transition-all border border-border-light">
                            </div>

                            <div>
                                <label class="block font-label-sm text-label-sm text-on-surface mb-1" for="major">
                                    Program Studi (Opsional)
                                </label>
                                <input
                                    id="major"
                                    name="major"
                                    type="text"
                                    value="{{ old('major') }}"
                                    placeholder="S1 Sistem Informasi"
                                    class="w-full min-w-0 px-3.5 py-2.5 rounded-lg bg-surface-container-low text-on-surface placeholder:text-text-faint-light font-body-sm text-body-sm focus:outline-none focus:bg-surface-container-lowest focus:ring-2 focus:ring-brand-500 transition-all border border-border-light">
                            </div>
                        </div>

                        <div class="p-3 rounded-lg bg-surface-container-low border border-border-light">
                            <label class="flex items-start gap-2 cursor-pointer select-none">
                                <input
                                    id="active_student"
                                    name="active_student"
                                    type="checkbox"
                                    value="1"
                                    required
                                    {{ old('active_student', '1') ? 'checked' : '' }}
                                    class="w-4 h-4 mt-0.5 rounded text-brand-600 bg-surface-container-lowest border border-border-light focus:ring-brand-500 accent-brand-600 shrink-0">
                                <span class="font-body-xs text-body-xs text-on-surface-variant leading-relaxed">
                                    Saya menyatakan bahwa saya adalah <strong>mahasiswa aktif</strong> dan menyetujui pemberian informasi identitas akademik (Nama, Email Kampus, NIM, dan Kampus) ke MABU.ID.
                                </span>
                            </label>
                        </div>

                        <div class="flex flex-col gap-2 pt-1">
                            <button
                                type="submit"
                                class="w-full py-3 px-space-lg rounded-full bg-brand-600 text-white font-label-md text-label-md hover:bg-brand-700 active:scale-[0.99] transition-all shadow-md flex items-center justify-center gap-2">
                                <span class="material-symbols-outlined text-[18px] shrink-0">verified_user</span>
                                <span>Verifikasi Domain Kampus</span>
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
