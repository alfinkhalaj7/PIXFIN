<footer class="w-full bg-[#1e3a8a] py-8 mt-auto rounded-t-[2.5rem] shadow-[0_-10px_25px_rgba(30,58,138,0.15)] relative z-50">
    <div class="max-w-7xl mx-auto px-6 lg:px-12 flex flex-col md:flex-row items-center justify-between gap-6">
        
        {{-- Bagian Kiri: Logo & Tagline --}}
        <div class="flex flex-col items-center md:items-start">
            <img src="{{ asset('images/pixfin.png') }}" alt="Pixfin Logo" class="h-10 md:h-12 mb-3 brightness-0 invert object-contain hover:scale-105 transition-transform duration-300">
            <p class="text-white/70 text-xs md:text-sm font-bold tracking-widest uppercase">Abadikan Setiap Momen Estetikmu</p>
        </div>

        {{-- Bagian Kanan: Link Menu & Copyright --}}
        <div class="flex flex-col items-center md:items-end gap-3 text-white/70 text-xs md:text-sm font-bold tracking-wider">
            <div class="flex gap-4 md:gap-6 uppercase">
                <a href="{{ route('pixfin.home') }}" class="hover:text-white transition duration-300 hover:-translate-y-1">Beranda</a>
                <a href="#" class="hover:text-white transition duration-300 hover:-translate-y-1">Syarat & Ketentuan</a>
                <a href="#" class="hover:text-white transition duration-300 hover:-translate-y-1">Bantuan</a>
            </div>
            <p class="mt-2 opacity-80 text-center md:text-right">&copy; {{ date('Y') }} Pixfin Photo Booth. Made with 🤍 in Tangerang.</p>
        </div>

    </div>
</footer>