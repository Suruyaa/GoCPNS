@extends('layouts.app')

@section('content')
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-16">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            {{-- Left Column: Tactile Auth Card --}}
            <div class="lg:col-span-6 lg:col-start-2">
                <div class="card-tactile p-6 sm:p-8">
                    <div class="mb-6">
                        <h1 class="text-2xl sm:text-3xl font-extrabold text-[#162231] tracking-tight">
                            Masuk ke Akun GoCPNS
                        </h1>
                        <p class="mt-2 text-sm text-[#4C5B6E]">
                            Simpan XP, streak belajar harian, dan klaim otomatis hasil kuis yang sudah kamu kerjakan di mode tamu.
                        </p>
                    </div>

                    @if ($errors->any())
                        <div class="mb-5 rounded-[12px] border-2 border-[#C22A2A] bg-[#FCECEC] p-4 text-sm text-[#921D1D]" role="alert">
                            <p class="font-bold">Periksa kembali data masuk kamu:</p>
                            <ul class="mt-1 list-disc list-inside space-y-0.5">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login.submit') }}" class="space-y-4">
                        @csrf

                        <div>
                            <label for="login-email" class="block text-sm font-bold text-[#162231] mb-1.5">
                                Email atau Username
                            </label>
                            <input
                                id="login-email"
                                type="text"
                                name="email"
                                value="{{ old('email') }}"
                                required
                                autofocus
                                autocomplete="username"
                                placeholder="nama@email.com"
                                class="input-tactile"
                            >
                            @error('email')
                                <p class="mt-1 text-xs font-semibold text-[#921D1D]">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="login-password" class="block text-sm font-bold text-[#162231] mb-1.5">
                                Kata Sandi
                            </label>
                            <input
                                id="login-password"
                                type="password"
                                name="password"
                                required
                                autocomplete="current-password"
                                placeholder="Masukkan kata sandi"
                                class="input-tactile"
                            >
                            @error('password')
                                <p class="mt-1 text-xs font-semibold text-[#921D1D]">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex items-center justify-between gap-2 pt-1">
                            <label for="login-remember" class="inline-flex items-center gap-2 text-sm font-medium text-[#162231]">
                                <input
                                    id="login-remember"
                                    type="checkbox"
                                    name="remember"
                                    value="1"
                                    {{ old('remember') ? 'checked' : '' }}
                                    class="w-4 h-4 rounded border-2 border-[#D4DCE6] accent-[#1E3A5F]"
                                >
                                <span>Tetap masuk di perangkat ini</span>
                            </label>
                        </div>

                        <div class="pt-2">
                            <x-tactile-button type="submit" variant="indigo" size="lg" class="w-full">
                                Masuk Sekarang
                            </x-tactile-button>
                        </div>
                    </form>

                    <div class="mt-6 pt-5 border-t border-[#EAECE4] text-sm text-[#4C5B6E] flex flex-wrap items-center justify-between gap-2">
                        <span>Belum punya akun pejuang?</span>
                        <a href="{{ route('register') }}" class="font-extrabold text-[#1E3A5F] hover:underline">
                            Daftar Akun Gratis
                        </a>
                    </div>
                </div>
            </div>

            {{-- Right Column: Why Create Account --}}
            <div class="lg:col-span-4">
                <div class="card-indigo-panel p-6 sm:p-7 space-y-5">
                    <h2 class="text-lg font-extrabold text-white">Manfaat Menyimpan Progres</h2>
                    <ul class="space-y-3.5 text-sm text-[#E8EFF7]">
                        <li class="flex items-start gap-3">
                            <span class="font-counter shrink-0 w-7 h-7 rounded-[8px] bg-[#D99B16] text-[#162231] font-bold flex items-center justify-center">01</span>
                            <span>Riwayat Tryout CAT dan latihan mode tamu otomatis digabung ke akunmu saat masuk.</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="font-counter shrink-0 w-7 h-7 rounded-[8px] bg-[#D99B16] text-[#162231] font-bold flex items-center justify-center">02</span>
                            <span>Naikkan Pangkat ASN mulai dari Calon Pejuang hingga Pejabat Utama Nusantara.</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="font-counter shrink-0 w-7 h-7 rounded-[8px] bg-[#D99B16] text-[#162231] font-bold flex items-center justify-center">03</span>
                            <span>Masuk ke Papan Peringkat Mingguan dan pantau kelulusan Passing Grade per subtes.</span>
                        </li>
                    </ul>
                    <div class="pt-2">
                        <a href="{{ route('tryout.lobby') }}" class="btn-tactile btn-gold btn-sm w-full">
                            Coba Tryout Tanpa Login Dulu
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
