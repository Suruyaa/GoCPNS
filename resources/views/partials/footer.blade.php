<footer class="mt-16 border-t-2 border-[#D4DCE6] bg-[#FFFFFF]">
    <div class="nusantara-rule max-w-7xl mx-auto"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-8 lg:gap-12">
            {{-- Editorial Brand Block --}}
            <div class="md:col-span-5 space-y-4">
                <a href="{{ route('home') }}" aria-label="Beranda GoCPNS">
                    <x-logo size="md" :show-wordmark="true" subtitle="Kompas Belajar Calon ASN" />
                </a>
                <p class="text-sm text-[#4C5B6E] max-w-md leading-relaxed">
                    Latihan soal SKD (TWK, TIU, TKP), latihan SKB, simulasi Tryout CAT 110 soal dengan standar ambang batas BKN, serta perpustakaan arsip CPNS yang bisa diakses gratis dari ponsel maupun desktop.
                </p>
                <div class="flex flex-wrap gap-2 pt-1">
                    <a href="{{ route('tryout.lobby') }}" class="btn-tactile btn-crimson btn-sm">Mulai Tryout CAT</a>
                    <a href="{{ route('passing-grade') }}" class="btn-tactile btn-surface btn-sm">Cek Passing Grade</a>
                </div>
            </div>

            {{-- Silo Latihan SKD & SKB --}}
            <div class="md:col-span-4 space-y-3">
                <h2 class="text-sm font-extrabold text-[#162231]">Kategori Latihan Resmi</h2>
                <ul class="grid grid-cols-1 gap-2 text-sm font-medium text-[#4C5B6E]">
                    <li><a href="{{ route('category.twk') }}" class="hover:text-[#1E3A5F] hover:underline">TWK: Tes Wawasan Kebangsaan</a></li>
                    <li><a href="{{ route('category.tiu') }}" class="hover:text-[#1E3A5F] hover:underline">TIU: Tes Intelegensia Umum</a></li>
                    <li><a href="{{ route('category.tkp') }}" class="hover:text-[#1E3A5F] hover:underline">TKP: Tes Karakteristik Pribadi</a></li>
                    <li><a href="{{ route('category.skb') }}" class="hover:text-[#1E3A5F] hover:underline">SKB: Seleksi Kompetensi Bidang</a></li>
                    <li><a href="{{ route('quest-map') }}" class="hover:text-[#1E3A5F] hover:underline">Peta Misi Bertahap</a></li>
                </ul>
            </div>

            {{-- Perpustakaan & Fitur --}}
            <div class="md:col-span-3 space-y-3">
                <h2 class="text-sm font-extrabold text-[#162231]">Perpustakaan &amp; Alat</h2>
                <ul class="grid grid-cols-1 gap-2 text-sm font-medium text-[#4C5B6E]">
                    <li><a href="{{ route('materials.index') }}" class="hover:text-[#1E3A5F] hover:underline">Rangkuman Materi &amp; Trik</a></li>
                    <li><a href="{{ route('library.index') }}" class="hover:text-[#1E3A5F] hover:underline">Arsip Dokumen &amp; Video CPNS</a></li>
                    <li><a href="{{ route('passing-grade') }}" class="hover:text-[#1E3A5F] hover:underline">Kalkulator Passing Grade BKN</a></li>
                    <li><a href="{{ route('leaderboard') }}" class="hover:text-[#1E3A5F] hover:underline">Papan Peringkat Pejuang</a></li>
                    <li><a href="{{ route('profile') }}" class="hover:text-[#1E3A5F] hover:underline">Profil &amp; Riwayat Latihan</a></li>
                </ul>
            </div>
        </div>

        <div class="mt-10 pt-6 border-t border-[#EAECE4] flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 text-xs text-[#4C5B6E]">
            <p>&copy; {{ date('Y') }} GoCPNS. Terus berlatih setiap hari, selangkah lebih dekat menuju NIP impianmu.</p>
            <div class="flex items-center gap-4">
                <a href="{{ route('passing-grade') }}" class="hover:text-[#1E3A5F] hover:underline">Panduan Ambang Batas</a>
            </div>
        </div>
    </div>
</footer>
