@extends('layouts.app')

@section('content')
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-16">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <div class="lg:col-span-6 lg:col-start-2">
                <div class="card-tactile p-6 sm:p-8">
                    <div class="mb-6">
                        <h1 class="text-2xl sm:text-3xl font-extrabold text-[#162231] tracking-tight">
                            Buat Akun Pejuang CPNS
                        </h1>
                        <p class="mt-2 text-sm text-[#4C5B6E]">
                            Gratis sepenuhnya. Semua XP dan skor sesi tamu yang sudah kamu kerjakan di browser ini langsung tersimpan ke profilmu.
                        </p>
                    </div>

                    @if ($errors->any())
                        <div class="mb-5 rounded-[12px] border-2 border-[#C22A2A] bg-[#FCECEC] p-4 text-sm text-[#921D1D]" role="alert">
                            <p class="font-bold">Periksa kembali kolom berikut:</p>
                            <ul class="mt-1 list-disc list-inside space-y-0.5">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('register.submit') }}" class="space-y-4">
                        @csrf

                        <div>
                            <label for="reg-name" class="block text-sm font-bold text-[#162231] mb-1.5">
                                Nama Lengkap
                            </label>
                            <input
                                id="reg-name"
                                type="text"
                                name="name"
                                value="{{ old('name') }}"
                                required
                                autofocus
                                autocomplete="name"
                                placeholder="Contoh: Nadia Pratama"
                                class="input-tactile"
                            >
                            @error('name')
                                <p class="mt-1 text-xs font-semibold text-[#921D1D]">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="reg-username" class="block text-sm font-bold text-[#162231] mb-1.5">
                                Username (Tampil di Peringkat)
                            </label>
                            <input
                                id="reg-username"
                                type="text"
                                name="username"
                                value="{{ old('username') }}"
                                required
                                autocomplete="username"
                                placeholder="contoh: nadiapratama"
                                class="input-tactile"
                            >
                            <p class="mt-1 text-xs text-[#4C5B6E]">Gunakan huruf, angka, garis bawah, atau tanda hubung tanpa spasi.</p>
                            @error('username')
                                <p class="mt-1 text-xs font-semibold text-[#921D1D]">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="reg-email" class="block text-sm font-bold text-[#162231] mb-1.5">
                                Alamat Email
                            </label>
                            <input
                                id="reg-email"
                                type="email"
                                name="email"
                                value="{{ old('email') }}"
                                required
                                autocomplete="email"
                                placeholder="nama@email.com"
                                class="input-tactile"
                            >
                            @error('email')
                                <p class="mt-1 text-xs font-semibold text-[#921D1D]">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="reg-password" class="block text-sm font-bold text-[#162231] mb-1.5">
                                    Kata Sandi
                                </label>
                                <input
                                    id="reg-password"
                                    type="password"
                                    name="password"
                                    required
                                    autocomplete="new-password"
                                    placeholder="Minimal 8 karakter"
                                    class="input-tactile"
                                >
                                @error('password')
                                    <p class="mt-1 text-xs font-semibold text-[#921D1D]">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="reg-password-confirm" class="block text-sm font-bold text-[#162231] mb-1.5">
                                    Ulangi Kata Sandi
                                </label>
                                <input
                                    id="reg-password-confirm"
                                    type="password"
                                    name="password_confirmation"
                                    required
                                    autocomplete="new-password"
                                    placeholder="Ketik ulang sandi"
                                    class="input-tactile"
                                >
                            </div>
                        </div>

                        <div class="pt-2">
                            <x-tactile-button type="submit" variant="crimson" size="lg" class="w-full">
                                Daftar &amp; Mulai Naik Pangkat
                            </x-tactile-button>
                        </div>
                    </form>

                    <div class="mt-6 pt-5 border-t border-[#EAECE4] text-sm text-[#4C5B6E] flex flex-wrap items-center justify-between gap-2">
                        <span>Sudah memiliki akun?</span>
                        <a href="{{ route('login') }}" class="font-extrabold text-[#1E3A5F] hover:underline">
                            Masuk di Sini
                        </a>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-4 space-y-4">
                <div class="panel-static p-6 space-y-4">
                    <h2 class="text-base font-extrabold text-[#162231]">Jenjang Pangkat ASN GoCPNS</h2>
                    <ol class="space-y-2.5 text-sm">
                        <li class="flex items-center justify-between py-1.5 border-b border-[#EAECE4]">
                            <span class="font-bold text-[#162231]">Calon Pejuang</span>
                            <span class="font-counter text-xs font-bold text-[#4C5B6E]">Lv. 1-2</span>
                        </li>
                        <li class="flex items-center justify-between py-1.5 border-b border-[#EAECE4]">
                            <span class="font-bold text-[#162231]">Pelamar Siaga</span>
                            <span class="font-counter text-xs font-bold text-[#4C5B6E]">Lv. 3-4</span>
                        </li>
                        <li class="flex items-center justify-between py-1.5 border-b border-[#EAECE4]">
                            <span class="font-bold text-[#162231]">Analis Muda</span>
                            <span class="font-counter text-xs font-bold text-[#4C5B6E]">Lv. 5-7</span>
                        </li>
                        <li class="flex items-center justify-between py-1.5 border-b border-[#EAECE4]">
                            <span class="font-bold text-[#162231]">Pranata Ahli</span>
                            <span class="font-counter text-xs font-bold text-[#4C5B6E]">Lv. 8-10</span>
                        </li>
                        <li class="flex items-center justify-between py-1.5 border-b border-[#EAECE4]">
                            <span class="font-bold text-[#162231]">Kepala Bidang</span>
                            <span class="font-counter text-xs font-bold text-[#4C5B6E]">Lv. 11-14</span>
                        </li>
                        <li class="flex items-center justify-between py-1.5">
                            <span class="font-bold text-[#1E3A5F]">Pejabat Utama Nusantara</span>
                            <span class="font-counter text-xs font-bold text-[#7C5300]">Lv. 15+</span>
                        </li>
                    </ol>
                </div>
            </div>
        </div>
    </section>
@endsection
