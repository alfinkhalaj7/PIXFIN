@extends('pixfin.layout')
@section('title', 'Pilih Kisi (Grid)')
@php $step = 1; @endphp

@section('content')
<style>
    /* ── Override Background dari layout.blade.php ── */
    header { display: none !important; }
    body {
        background-color: transparent !important;
        background-image: url('{{ asset("images/bg-mode.jpg") }}') !important; 
        background-size: cover !important;
        background-position: center !important;
        background-attachment: fixed !important;
        color: #1e3a8a;
    }

    /* ── Mixin Utilitas Liquid Glass (TERANG / PUTIH) ── */
    .liquid-glass {
        background: rgba(255, 255, 255, 0.35);
        backdrop-filter: blur(18px);
        -webkit-backdrop-filter: blur(18px);
        border: 1px solid rgba(255, 255, 255, 0.65);
        border-right: 1px solid rgba(255, 255, 255, 0.35);
        border-bottom: 1px solid rgba(255, 255, 255, 0.3);
        box-shadow:
            0 15px 35px rgba(30, 58, 138, 0.12),
            inset 0 1px 1px rgba(255, 255, 255, 0.8);
        color: #1e3a8a;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        overflow: hidden;
        z-index: 1;
    }

    /* Pantulan cahaya melengkung di pojok kiri-atas tiap elemen kaca */
    .liquid-glass::after {
        content: '';
        position: absolute;
        top: -25%; left: -15%;
        width: 65%; height: 55%;
        background: linear-gradient(135deg, rgba(255,255,255,0.85) 0%, rgba(255,255,255,0) 70%);
        transform: rotate(-12deg);
        pointer-events: none;
        z-index: -1;
    }

    /* Sapuan cahaya bergerak pas hover (kilau kaca) */
    .liquid-glass::before {
        content: ''; position: absolute; top: 0; left: -150%; width: 80%; height: 100%;
        background: linear-gradient(to right, rgba(255,255,255,0), rgba(255,255,255,0.65), rgba(255,255,255,0));
        transform: skewX(-25deg); transition: all 0.75s ease; z-index: -1;
    }

    .liquid-glass.interactive:hover {
        background: rgba(255, 255, 255, 0.55);
        transform: translateY(-5px);
        box-shadow:
            0 25px 50px rgba(30, 58, 138, 0.18),
            inset 0 1px 1px rgba(255, 255, 255, 0.9);
        border-color: rgba(255, 255, 255, 0.9);
    }

    .liquid-glass.interactive:hover::before {
        left: 150%;
    }

    /* ── EFEK AKTIF (Khusus Kotak Grid) -> Biru ── */
    .liquid-glass.active-grid {
        background: rgba(59, 130, 246, 0.18) !important;
        border-color: #3b82f6 !important;
        border-width: 2px;
        transform: scale(1.05) translateY(-2px);
        box-shadow:
            0 15px 35px rgba(59, 130, 246, 0.3),
            inset 0 1px 1px rgba(255, 255, 255, 0.9);
    }
    
    .liquid-glass.active-grid .grid-label {
        color: #1e3a8a !important;
        text-shadow: 0 0 10px rgba(59, 130, 246, 0.35);
    }

    /* ── Pembungkus Kaca Terang Belakang ── */
    .glass-panel-bg {
        background: rgba(255, 255, 255, 0.25);
        backdrop-filter: blur(22px);
        -webkit-backdrop-filter: blur(22px);
        border: 1px solid rgba(255, 255, 255, 0.5);
        box-shadow:
            0 25px 60px rgba(30, 58, 138, 0.15),
            inset 0 1px 1px rgba(255, 255, 255, 0.7),
            inset 0 0 60px rgba(255, 255, 255, 0.15);
        position: relative;
        overflow: hidden;
    }

    /* Pantulan cahaya besar melintang di panel utama, kesan kaca lengkung */
    .glass-panel-bg::before {
        content: '';
        position: absolute;
        top: -10%; left: -5%;
        width: 55%; height: 40%;
        background: linear-gradient(135deg, rgba(255,255,255,0.6) 0%, rgba(255,255,255,0) 75%);
        transform: rotate(-10deg);
        pointer-events: none;
        z-index: 0;
    }
    .glass-panel-bg::after {
        content: '';
        position: absolute;
        bottom: -15%; right: -10%;
        width: 45%; height: 35%;
        background: radial-gradient(circle, rgba(255,255,255,0.35) 0%, rgba(255,255,255,0) 70%);
        pointer-events: none;
        z-index: 0;
    }
    .glass-panel-bg > * {
        position: relative;
        z-index: 1;
    }

    /* Preview kotak grid mini (di dalam tiap card) -> kaca putih juga, bukan hitam pekat */
    .grid-preview-box {
        background: rgba(255, 255, 255, 0.5);
        border: 1px solid rgba(255, 255, 255, 0.7);
        box-shadow: inset 0 1px 2px rgba(255, 255, 255, 0.6), 0 2px 8px rgba(30, 58, 138, 0.08);
    }
    .grid-preview-cell {
        background: rgba(30, 58, 138, 0.45);
    }
    .liquid-glass.active-grid .grid-preview-cell {
        background: #3b82f6;
    }
</style>

<div class="flex-1 flex flex-col items-center justify-center px-4 py-4 w-full">

    <div class="glass-panel-bg w-full max-w-4xl rounded-[2rem] p-8 md:p-10 relative flex flex-col items-center">
        
        <div class="flex justify-center items-center w-full mb-6">
            <h1 class="font-display font-extrabold text-3xl md:text-4xl text-[#1e3a8a] tracking-widest drop-shadow-sm">PILIH KISI</h1>
        </div>

        @php
            $grids = [
                ['id' => 'strip-2', 'label' => '2 Foto', 'desc' => 'Simpel & elegan', 'count' => 2, 'cols' => 1, 'rows' => 2, 'class' => 'w-10'],
                ['id' => 'strip-3', 'label' => '3 Foto', 'desc' => 'Strip gaya klasik', 'count' => 3, 'cols' => 1, 'rows' => 3, 'class' => 'w-10'],
                ['id' => 'strip-4', 'label' => '4 Foto', 'desc' => 'Paling populer', 'count' => 4, 'cols' => 1, 'rows' => 4, 'class' => 'w-10', 'active' => true],
                ['id' => 'grid-2x2', 'label' => '4 Foto', 'desc' => 'Kolase kotak 2x2', 'count' => 4, 'cols' => 2, 'rows' => 2, 'class' => 'w-14'],
                ['id' => 'grid-3x3', 'label' => '9 Foto', 'desc' => 'Grid penuh 3x3', 'count' => 9, 'cols' => 3, 'rows' => 3, 'class' => 'w-16'],
                ['id' => 'grid-2x3', 'label' => '6 Foto', 'desc' => 'Gaya majalah 2x3', 'count' => 6, 'cols' => 2, 'rows' => 3, 'class' => 'w-14'],
            ];
        @endphp

        <div class="grid grid-cols-2 md:grid-cols-3 gap-5 w-full max-h-[55vh] overflow-y-auto no-scroll pb-4 px-2">
            @foreach($grids as $grid)
            <button type="button"
                onclick="selectGrid('{{ $grid['id'] }}', {{ $grid['count'] }}, this)"
                class="grid-card liquid-glass interactive rounded-2xl p-4 flex flex-col items-center justify-center gap-2 {{ isset($grid['active']) ? 'active-grid' : '' }}"
                data-layout="{{ $grid['id'] }}">
                
                <div class="grid-preview-box p-1.5 rounded-lg mb-2 {{ $grid['class'] }}" style="display: grid; grid-template-columns: repeat({{ $grid['cols'] }}, 1fr); gap: 3px;">
                    @for($i = 0; $i < ($grid['cols'] * $grid['rows']); $i++)
                        <div class="grid-preview-cell w-full rounded-sm" style="aspect-ratio: 4/3;"></div>
                    @endfor
                    @if($grid['cols'] == 1)
                        <div class="grid-preview-cell w-full h-3 rounded-sm mt-0.5" style="opacity:0.6;"></div>
                    @endif
                </div>

                <span class="grid-label font-display font-bold text-base text-[#1e3a8a] tracking-wider">{{ $grid['label'] }}</span>
                <span class="text-xs text-[#1e3a8a]/60 font-normal tracking-wide text-center leading-snug px-2">{{ $grid['desc'] }}</span>
            </button>
            @endforeach
        </div>

        <div class="mt-8 w-full flex flex-col md:flex-row justify-between items-center gap-6 px-2">
            
            {{-- Tombol KEMBALI sekarang ngarah ke halaman depan (mulai) --}}
            <a href="{{ route('pixfin.mulai') }}" class="liquid-glass interactive rounded-full px-12 py-4 flex items-center justify-center transition-all duration-300 w-full md:w-auto text-center">
                <span class="font-display font-bold text-lg tracking-[0.2em] uppercase text-[#1e3a8a]">KEMBALI</span>
            </a>

            <form action="{{ route('pixfin.capture') }}" method="GET" id="grid-form" class="w-full md:w-auto flex justify-center">
                {{-- Input hidden mode sudah dihapus --}}
                <input type="hidden" name="count" id="count-input" value="4">
                <input type="hidden" name="layout" id="layout-input" value="strip-4">
                
                <button type="submit" class="liquid-glass interactive rounded-full px-16 py-4 flex items-center justify-center transition-all duration-300 w-full md:w-auto text-center" style="background: rgba(59, 130, 246, 0.18); border-color: rgba(59, 130, 246, 0.4);">
                    <span class="font-display font-bold text-lg tracking-[0.2em] uppercase text-[#1e3a8a]">LANJUT</span>
                </button>
            </form>

        </div>

    </div>
</div>

<script>
    const cards = document.querySelectorAll('.grid-card');
    const countInput = document.getElementById('count-input');
    const layoutInput = document.getElementById('layout-input');

    function selectGrid(layoutId, count, el) {
        cards.forEach(c => c.classList.remove('active-grid'));
        el.classList.add('active-grid');
        
        countInput.value = count;
        layoutInput.value = layoutId;
    }
</script>
@endsection