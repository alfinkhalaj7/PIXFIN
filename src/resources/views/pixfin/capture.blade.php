@extends('pixfin.layout')
@section('title', 'Sesi Foto')
@php $step = 2; @endphp

@section('content')
<style>
    /* ── Reset background dari layout ── */
    header { display: none !important; }

    body {
        background-color: transparent;
        background-image: url('{{ asset("images/bg-mode.jpg") }}');
        background-size: cover;
        background-position: center;
        background-attachment: fixed;
        transition: background 0.5s ease, background-color 0.5s ease;
    }

    /* ── Liquid Glass ── */
    .liquid-glass {
        background: rgba(255, 255, 255, 0.08);
        backdrop-filter: blur(15px);
        -webkit-backdrop-filter: blur(15px);
        border: 1px solid rgba(255, 255, 255, 0.3);
        border-right: 1px solid rgba(255, 255, 255, 0.1);
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
        color: #1e3a8a;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }
    .liquid-glass::before {
        content: '';
        position: absolute;
        top: 0;
        left: -150%;
        width: 80%;
        height: 100%;
        background: linear-gradient(to right, rgba(255,255,255,0), rgba(255,255,255,0.3), rgba(255,255,255,0));
        transform: skewX(-25deg);
        transition: all 0.7s ease;
        z-index: -1;
    }
    .liquid-glass.interactive:hover:not(:disabled) {
        background: rgba(255, 255, 255, 0.15);
        box-shadow: 0 20px 45px rgba(0, 0, 0, 0.3);
        border-color: rgba(255, 255, 255, 0.6);
        transform: translateY(-3px);
    }
    .liquid-glass.interactive:hover::before {
        left: 150%;
    }

    /* ── State Aktif ── */
    .liquid-active {
        background: rgba(30, 58, 138, 0.1) !important;
        border-color: #1e3a8a !important;
        box-shadow: 0 0 20px rgba(30, 58, 138, 0.3) !important;
        transform: scale(1.05);
    }

    /* ── Thumbnail Retake ── */
    .thumb-result {
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 900;
        font-size: 1.5rem;
        color: rgba(30, 58, 138, 0.5);
        position: relative;
    }
    .thumb-result::after {
        content: 'ULANG';
        position: absolute;
        inset: 0;
        background: rgba(255,255,255,0.6);
        backdrop-filter: blur(2px);
        color: #1e3a8a;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        font-size: 0.7rem;
        letter-spacing: 0.1em;
        opacity: 0;
        transition: opacity 0.2s;
        z-index: 10;
        border-radius: 0.75rem;
    }
    .thumb-result.has-photo:hover::after {
        opacity: 1;
    }
    .thumb-result img {
        border-radius: 0.75rem;
        z-index: 0;
    }

    /* ── Filter Button ── */
    .filter-btn {
        min-width: 5rem;
        height: 6rem;
        cursor: pointer;
        display: flex;
        flex-direction: column;
        justify-content: flex-end;
        align-items: center;
        padding-bottom: 0.5rem;
        flex-shrink: 0;
    }
    .filter-btn canvas {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        z-index: -2;
        opacity: 0.8;
        border-radius: 0.75rem;
    }
    .filter-btn span {
        background: rgba(255,255,255,0.85);
        padding: 2px 8px;
        border-radius: 10px;
        font-size: 0.55rem;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        font-weight: bold;
        color: #1e3a8a;
        backdrop-filter: blur(2px);
        white-space: nowrap;
    }

    /* ── Background Picker ── */
    .bg-btn {
        width: 2.6rem;
        height: 2.6rem;
        border-radius: 50%;
        border: 2px solid rgba(255,255,255,0.5);
        cursor: pointer;
        transition: all 0.3s ease;
        position: relative;
        flex-shrink: 0;
        box-shadow: 0 4px 10px rgba(0,0,0,0.25);
    }
    .bg-btn:hover {
        transform: scale(1.15);
        border-color: white;
        box-shadow: 0 0 14px rgba(255,255,255,0.6);
    }
    .bg-btn.bg-active {
        border: 3px solid white;
        box-shadow: 0 0 18px rgba(255,255,255,0.9), 0 0 6px rgba(255,255,255,0.5);
        transform: scale(1.2);
    }
    .bg-btn::after {
        content: attr(data-label);
        position: absolute;
        bottom: -1.6rem;
        left: 50%;
        transform: translateX(-50%);
        background: rgba(0,0,0,0.65);
        color: white;
        font-size: 0.5rem;
        font-weight: bold;
        padding: 2px 6px;
        border-radius: 6px;
        white-space: nowrap;
        opacity: 0;
        transition: opacity 0.2s;
        pointer-events: none;
        letter-spacing: 0.05em;
        z-index: 50;
    }
    .bg-btn:hover::after {
        opacity: 1;
    }

    /* ── Scrollbar ── */
    .hide-scroll::-webkit-scrollbar { display: none; }
    .hide-scroll { -ms-overflow-style: none; scrollbar-width: none; }

    /* ── Flash ── */
    @keyframes flashAnim {
        0% { opacity: 0; }
        50% { opacity: 1; }
        100% { opacity: 0; }
    }
    .flash-active {
        animation: flashAnim 0.3s ease-out;
    }

    /* ── Panel rapi ── */
    .section-panel {
        padding: 1.25rem 1.5rem;
        gap: 0.75rem;
    }
    .section-title {
        font-size: 0.65rem;
        letter-spacing: 0.15em;
        margin-bottom: 0.25rem;
    }
</style>

{{-- Audio file MP3 dihapus -- suara countdown & shutter sekarang di-generate
     langsung via Web Audio API (lihat playBeep() & playShutterSound() di script bawah),
     jadi lebih "satisfying", lebih kontrol penuh atas karakter suaranya, dan
     gak gantung ke network request file MP3 eksternal. --}}

{{-- Outer wrapper dengan padding luas di semua sisi --}}
<div class="w-full min-h-screen flex flex-col items-center justify-center py-8 px-6 sm:px-8 md:px-12 lg:px-20 xl:px-28">

    {{-- Container utama --}}
    <div class="w-full max-w-[120rem] flex flex-col xl:flex-row gap-12 xl:gap-20 2xl:gap-28">

        {{-- ─── SISI KIRI : KAMERA ─── --}}
        <div class="flex flex-col items-center gap-5 w-full xl:w-[55%]">

            {{-- Timer & Status --}}
            <div class="w-full flex flex-wrap justify-between items-center gap-3 px-1">
                <div class="liquid-glass rounded-full px-5 py-2.5 flex gap-3 items-center">
                    <span class="text-xs font-bold uppercase tracking-widest text-[#1e3a8a]">⏱ Timer</span>
                    @foreach([3,5,10] as $t)
                    <label class="cursor-pointer flex items-center gap-1 text-sm font-bold text-[#1e3a8a]">
                        <input type="radio" name="timer" value="{{ $t }}" {{ $t==3?'checked':'' }} class="accent-[#1e3a8a]">
                        {{ $t }}s
                    </label>
                    @endforeach
                </div>
                <div class="liquid-glass rounded-full px-5 py-2.5">
                    <span class="text-sm font-bold uppercase tracking-widest text-[#1e3a8a]" id="status-text">SIAP FOTO</span>
                </div>
            </div>

            {{-- Viewport Kamera --}}
            <div id="viewport" class="relative w-full aspect-[4/3] rounded-2xl overflow-hidden shadow-2xl border border-[#1e3a8a]/20 bg-black/10 backdrop-blur-md">
                <video id="camera-stream" autoplay playsinline class="w-full h-full object-cover transition-all duration-300" style="transform: scaleX(-1);"></video>
                <div id="countdown-display" class="absolute inset-0 flex items-center justify-center z-30 hidden">
                    <span id="countdown-num" class="font-display font-black text-[12rem] text-[#1e3a8a] drop-shadow-[0_0_30px_rgba(255,255,255,1)]"></span>
                </div>
                <div id="flash-overlay" class="absolute inset-0 bg-white opacity-0 pointer-events-none z-40" style="transition: opacity 0.3s;"></div>
            </div>

            {{-- Tombol Aksi Utama --}}
            <button id="main-action-btn" onclick="startOrProceed()" class="liquid-glass interactive rounded-full font-display font-bold text-2xl px-16 py-3.5 tracking-[0.2em] uppercase w-full max-w-md">
                MULAI
            </button>
        </div>

        {{-- ─── SISI KANAN : PANEL ─── --}}
        <div class="flex flex-col gap-6 w-full xl:w-[45%]">

            {{-- 1. Hasil Foto --}}
            <div class="liquid-glass rounded-2xl section-panel flex flex-col">
                <p class="text-center font-bold tracking-widest text-[#1e3a8a] text-xs section-title">HASIL JEPRETAN (KLIK UNTUK ULANG)</p>
                <div class="flex flex-wrap gap-3 justify-center" id="thumbnail-container">
                    @for($i = 0; $i < $count; $i++)
                    <div id="thumb-{{ $i }}" onclick="retakePhoto({{ $i }})" class="thumb-result liquid-glass interactive w-16 md:w-20 aspect-[3/4] rounded-xl border border-[#1e3a8a]/20">
                        {{ $i + 1 }}
                    </div>
                    @endfor
                </div>
            </div>

            {{-- 2. Ganti Latar Belakang --}}
            <div class="liquid-glass rounded-2xl section-panel flex flex-col">
                <p class="text-center font-bold tracking-widest text-[#1e3a8a] text-xs section-title">GANTI LATAR BELAKANG</p>
                <div class="flex flex-wrap gap-3 justify-center items-center max-h-[10rem] overflow-y-auto hide-scroll py-1">
                    {{-- Foto asli --}}
                    <button class="bg-btn bg-active" data-bg="image" data-label="FOTO"
                        onclick="changeBg('image', this)"
                        style="background: url('{{ asset('images/bg-mode.jpg') }}') center/cover;">
                    </button>

                    {{-- Putih / Terang --}}
                    <button class="bg-btn" data-bg="#FFFFFF" data-label="PUTIH" onclick="changeBg('#FFFFFF', this)" style="background: #FFFFFF;"></button>
                    <button class="bg-btn" data-bg="#F0F8FF" data-label="ES" onclick="changeBg('#F0F8FF', this)" style="background: #F0F8FF;"></button>
                    <button class="bg-btn" data-bg="#FFFDE7" data-label="KRIM" onclick="changeBg('#FFFDE7', this)" style="background: #FFFDE7;"></button>

                    {{-- Hitam / Gelap --}}
                    <button class="bg-btn" data-bg="#000000" data-label="HITAM" onclick="changeBg('#000000', this)" style="background: #000000;"></button>
                    <button class="bg-btn" data-bg="#1a1a2e" data-label="MALAM" onclick="changeBg('#1a1a2e', this)" style="background: #1a1a2e;"></button>
                    <button class="bg-btn" data-bg="#0d0d0d" data-label="GELAP" onclick="changeBg('#0d0d0d', this)" style="background: #0d0d0d;"></button>

                    {{-- Merah / Pink --}}
                    <button class="bg-btn" data-bg="#FF0000" data-label="MERAH" onclick="changeBg('#FF0000', this)" style="background: #FF0000;"></button>
                    <button class="bg-btn" data-bg="#FF4D6D" data-label="MAWAR" onclick="changeBg('#FF4D6D', this)" style="background: #FF4D6D;"></button>
                    <button class="bg-btn" data-bg="#FF85A1" data-label="PINK" onclick="changeBg('#FF85A1', this)" style="background: #FF85A1;"></button>
                    <button class="bg-btn" data-bg="#FF69B4" data-label="HOT PINK" onclick="changeBg('#FF69B4', this)" style="background: #FF69B4;"></button>
                    <button class="bg-btn" data-bg="#C71585" data-label="FUCHSIA" onclick="changeBg('#C71585', this)" style="background: #C71585;"></button>

                    {{-- Kuning / Emas --}}
                    <button class="bg-btn" data-bg="#FFD700" data-label="EMAS" onclick="changeBg('#FFD700', this)" style="background: #FFD700;"></button>
                    <button class="bg-btn" data-bg="#FFFF00" data-label="KUNING" onclick="changeBg('#FFFF00', this)" style="background: #FFFF00;"></button>
                    <button class="bg-btn" data-bg="#FFA500" data-label="ORANGE" onclick="changeBg('#FFA500', this)" style="background: #FFA500;"></button>
                    <button class="bg-btn" data-bg="#FF6B35" data-label="API" onclick="changeBg('#FF6B35', this)" style="background: #FF6B35;"></button>

                    {{-- Hijau --}}
                    <button class="bg-btn" data-bg="#00FF00" data-label="HIJAU" onclick="changeBg('#00FF00', this)" style="background: #00FF00;"></button>
                    <button class="bg-btn" data-bg="#00C853" data-label="EMERALD" onclick="changeBg('#00C853', this)" style="background: #00C853;"></button>
                    <button class="bg-btn" data-bg="#2E7D32" data-label="HUTAN" onclick="changeBg('#2E7D32', this)" style="background: #2E7D32;"></button>
                    <button class="bg-btn" data-bg="#B2FF59" data-label="LIME" onclick="changeBg('#B2FF59', this)" style="background: #B2FF59;"></button>

                    {{-- Biru --}}
                    <button class="bg-btn" data-bg="#0000FF" data-label="BIRU" onclick="changeBg('#0000FF', this)" style="background: #0000FF;"></button>
                    <button class="bg-btn" data-bg="#00BFFF" data-label="LANGIT" onclick="changeBg('#00BFFF', this)" style="background: #00BFFF;"></button>
                    <button class="bg-btn" data-bg="#1565C0" data-label="LAUT" onclick="changeBg('#1565C0', this)" style="background: #1565C0;"></button>
                    <button class="bg-btn" data-bg="#00E5FF" data-label="CYAN" onclick="changeBg('#00E5FF', this)" style="background: #00E5FF;"></button>

                    {{-- Ungu --}}
                    <button class="bg-btn" data-bg="#7B00FF" data-label="UNGU" onclick="changeBg('#7B00FF', this)" style="background: #7B00FF;"></button>
                    <button class="bg-btn" data-bg="#E040FB" data-label="VIOLET" onclick="changeBg('#E040FB', this)" style="background: #E040FB;"></button>
                    <button class="bg-btn" data-bg="#CE93D8" data-label="LAVENDER" onclick="changeBg('#CE93D8', this)" style="background: #CE93D8;"></button>
                    <button class="bg-btn" data-bg="#4A0080" data-label="INDIGO" onclick="changeBg('#4A0080', this)" style="background: #4A0080;"></button>

                    {{-- Pastel --}}
                    <button class="bg-btn" data-bg="#FFD1DC" data-label="BABY PINK" onclick="changeBg('#FFD1DC', this)" style="background: #FFD1DC;"></button>
                    <button class="bg-btn" data-bg="#B5EAD7" data-label="MINT" onclick="changeBg('#B5EAD7', this)" style="background: #B5EAD7;"></button>
                    <button class="bg-btn" data-bg="#C7CEEA" data-label="PERIWINKLE" onclick="changeBg('#C7CEEA', this)" style="background: #C7CEEA;"></button>
                    <button class="bg-btn" data-bg="#FFDAC1" data-label="PEACH" onclick="changeBg('#FFDAC1', this)" style="background: #FFDAC1;"></button>
                    <button class="bg-btn" data-bg="#E2F0CB" data-label="SAGE" onclick="changeBg('#E2F0CB', this)" style="background: #E2F0CB;"></button>

                    {{-- Gradien Special --}}
                    <button class="bg-btn" data-bg="gradient-sunset" data-label="SUNSET" onclick="changeBg('gradient-sunset', this)" style="background: linear-gradient(135deg, #f093fb, #f5576c, #fd746c);"></button>
                    <button class="bg-btn" data-bg="gradient-ocean" data-label="OCEAN" onclick="changeBg('gradient-ocean', this)" style="background: linear-gradient(135deg, #667eea, #764ba2);"></button>
                    <button class="bg-btn" data-bg="gradient-aurora" data-label="AURORA" onclick="changeBg('gradient-aurora', this)" style="background: linear-gradient(135deg, #43e97b, #38f9d7, #4facfe);"></button>
                    <button class="bg-btn" data-bg="gradient-fire" data-label="API" onclick="changeBg('gradient-fire', this)" style="background: linear-gradient(135deg, #f7971e, #ffd200, #ff4e50);"></button>
                    <button class="bg-btn" data-bg="gradient-galaxy" data-label="GALAXY" onclick="changeBg('gradient-galaxy', this)" style="background: linear-gradient(135deg, #0c0c1d, #1a0533, #3d006e);"></button>
                    <button class="bg-btn" data-bg="gradient-candy" data-label="CANDY" onclick="changeBg('gradient-candy', this)" style="background: linear-gradient(135deg, #ff9a9e, #fecfef, #a18cd1);"></button>
                    <button class="bg-btn" data-bg="gradient-neon" data-label="NEON" onclick="changeBg('gradient-neon', this)" style="background: linear-gradient(135deg, #00ff87, #60efff, #0061ff);"></button>
                    <button class="bg-btn" data-bg="gradient-gold" data-label="GOLD" onclick="changeBg('gradient-gold', this)" style="background: linear-gradient(135deg, #f7971e, #ffd200);"></button>
                    <button class="bg-btn" data-bg="gradient-midnight" data-label="MIDNIGHT" onclick="changeBg('gradient-midnight', this)" style="background: linear-gradient(135deg, #0f0c29, #302b63, #24243e);"></button>
                    <button class="bg-btn" data-bg="gradient-rose" data-label="ROSE" onclick="changeBg('gradient-rose', this)" style="background: linear-gradient(135deg, #f093fb, #f5576c);"></button>

                    {{-- Custom Color Picker --}}
                    <label class="bg-btn flex items-center justify-center text-lg font-bold text-white cursor-pointer"
                        data-label="CUSTOM" title="Pilih warna sendiri"
                        style="background: conic-gradient(red, yellow, lime, aqua, blue, magenta, red); border: 2px solid white;">
                        +
                        <input type="color" id="custom-color-picker" class="absolute opacity-0 w-0 h-0" onchange="changeBg(this.value, this.parentElement)">
                    </label>
                </div>
            </div>

            {{-- 3. Filter Efek — 1 BARIS HORIZONTAL --}}
            <div class="liquid-glass rounded-2xl section-panel flex flex-col">
                <p class="text-center font-bold tracking-widest text-[#1e3a8a] text-xs section-title">PILIH FILTER EFEK</p>
                <div class="flex gap-3 overflow-x-auto pb-2 hide-scroll w-full" style="flex-wrap: nowrap;">
                    @php
                    $filters = [
                        ['id'=>'none',       'label'=>'NORMAL',    'css'=>'none'],
                        ['id'=>'cute',       'label'=>'CUTE',      'css'=>'sepia(20%) saturate(120%) hue-rotate(330deg) brightness(110%)'],
                        ['id'=>'beauty',     'label'=>'BEAUTY',    'css'=>'saturate(120%) brightness(115%) contrast(90%) blur(0.5px)'],
                        ['id'=>'soft',       'label'=>'SOFT',      'css'=>'brightness(108%) saturate(90%) contrast(92%) blur(0.3px)'],
                        ['id'=>'dewy',       'label'=>'DEWY',      'css'=>'brightness(112%) saturate(110%) contrast(88%) blur(0.4px)'],
                        ['id'=>'glowy',      'label'=>'GLOWY',     'css'=>'brightness(125%) saturate(130%) contrast(90%)'],
                        ['id'=>'peach',      'label'=>'PEACH',     'css'=>'sepia(30%) saturate(140%) hue-rotate(340deg)'],
                        ['id'=>'rosy',       'label'=>'ROSY',      'css'=>'saturate(130%) hue-rotate(330deg) brightness(110%) sepia(10%)'],
                        ['id'=>'honey',      'label'=>'HONEY',     'css'=>'sepia(25%) saturate(160%) brightness(108%) hue-rotate(345deg)'],
                        ['id'=>'blossom',    'label'=>'BLOSSOM',   'css'=>'sepia(20%) saturate(130%) hue-rotate(320deg) brightness(112%)'],
                        ['id'=>'cinema',     'label'=>'CINEMA',    'css'=>'contrast(120%) saturate(130%) sepia(30%) hue-rotate(-10deg)'],
                        ['id'=>'moody',      'label'=>'MOODY',     'css'=>'contrast(110%) brightness(85%) saturate(70%) sepia(20%)'],
                        ['id'=>'drama',      'label'=>'DRAMA',     'css'=>'contrast(150%) saturate(40%) brightness(90%)'],
                        ['id'=>'film',       'label'=>'FILM',      'css'=>'contrast(115%) saturate(110%) sepia(15%) brightness(95%)'],
                        ['id'=>'editorial',  'label'=>'EDITORIAL', 'css'=>'contrast(130%) saturate(60%) brightness(92%) sepia(10%)'],
                        ['id'=>'dark',       'label'=>'DARK',      'css'=>'brightness(75%) contrast(130%) saturate(80%)'],
                        ['id'=>'shadow',     'label'=>'SHADOW',    'css'=>'brightness(70%) contrast(140%) saturate(70%)'],
                        ['id'=>'deepfade',   'label'=>'DEEPFADE',  'css'=>'contrast(105%) brightness(80%) saturate(60%) sepia(30%)'],
                        ['id'=>'grunge',     'label'=>'GRUNGE',    'css'=>'contrast(160%) brightness(80%) saturate(50%) sepia(20%)'],
                        ['id'=>'sigma',      'label'=>'SIGMA',     'css'=>'saturate(50%) contrast(140%) brightness(90%)'],
                        ['id'=>'retro',      'label'=>'RETRO',     'css'=>'sepia(60%) contrast(120%) brightness(90%)'],
                        ['id'=>'vintage',    'label'=>'VINTAGE',   'css'=>'sepia(50%) hue-rotate(-30deg) saturate(120%) contrast(110%)'],
                        ['id'=>'polaroid',   'label'=>'POLAROID',  'css'=>'contrast(120%) saturate(75%) sepia(30%) brightness(110%)'],
                        ['id'=>'sepia',      'label'=>'SEPIA',     'css'=>'sepia(100%)'],
                        ['id'=>'kodak',      'label'=>'KODAK',     'css'=>'sepia(25%) saturate(140%) contrast(115%) brightness(108%) hue-rotate(-5deg)'],
                        ['id'=>'fuji',       'label'=>'FUJI',      'css'=>'saturate(80%) contrast(110%) brightness(105%) sepia(10%)'],
                        ['id'=>'lomo',       'label'=>'LOMO',      'css'=>'saturate(160%) contrast(140%) brightness(90%) sepia(10%)'],
                        ['id'=>'brownie',    'label'=>'BROWNIE',   'css'=>'sepia(80%) contrast(115%) brightness(85%) saturate(80%)'],
                        ['id'=>'toaster',    'label'=>'TOASTER',   'css'=>'sepia(40%) saturate(250%) hue-rotate(-30deg) contrast(150%) brightness(95%)'],
                        ['id'=>'1977',       'label'=>'1977',      'css'=>'sepia(40%) saturate(200%) hue-rotate(-15deg) brightness(110%) contrast(110%)'],
                        ['id'=>'bw',         'label'=>'B & W',     'css'=>'grayscale(100%)'],
                        ['id'=>'noir',       'label'=>'NOIR',      'css'=>'grayscale(100%) contrast(150%) brightness(80%)'],
                        ['id'=>'midnight',   'label'=>'MIDNIGHT',  'css'=>'grayscale(80%) contrast(120%) brightness(70%) hue-rotate(200deg)'],
                        ['id'=>'silver',     'label'=>'SILVER',    'css'=>'grayscale(100%) brightness(110%) contrast(110%)'],
                        ['id'=>'charcoal',   'label'=>'CHARCOAL',  'css'=>'grayscale(100%) contrast(160%) brightness(75%)'],
                        ['id'=>'ash',        'label'=>'ASH',       'css'=>'grayscale(90%) brightness(105%) contrast(95%)'],
                        ['id'=>'faded',      'label'=>'FADED',     'css'=>'grayscale(60%) contrast(85%) brightness(110%) sepia(10%)'],
                        ['id'=>'inkwell',    'label'=>'INKWELL',   'css'=>'grayscale(100%) sepia(30%) contrast(120%) brightness(85%)'],
                        ['id'=>'vivid',      'label'=>'VIVID',     'css'=>'saturate(200%) contrast(110%)'],
                        ['id'=>'neon',       'label'=>'NEON',      'css'=>'saturate(250%) contrast(110%) hue-rotate(45deg)'],
                        ['id'=>'cyber',      'label'=>'CYBER',     'css'=>'saturate(200%) contrast(120%) hue-rotate(270deg)'],
                        ['id'=>'pop',        'label'=>'POP ART',   'css'=>'saturate(300%) contrast(130%) brightness(105%)'],
                        ['id'=>'lush',       'label'=>'LUSH',      'css'=>'saturate(180%) brightness(105%) contrast(105%)'],
                        ['id'=>'electric',   'label'=>'ELECTRIC',  'css'=>'saturate(220%) contrast(115%) hue-rotate(15deg)'],
                        ['id'=>'punch',      'label'=>'PUNCH',     'css'=>'saturate(170%) contrast(125%) brightness(100%)'],
                        ['id'=>'kaleid',     'label'=>'KALEID',    'css'=>'saturate(250%) hue-rotate(90deg) contrast(120%)'],
                        ['id'=>'winter',     'label'=>'WINTER',    'css'=>'hue-rotate(180deg) saturate(80%) brightness(110%)'],
                        ['id'=>'cold',       'label'=>'COLD',      'css'=>'saturate(80%) hue-rotate(150deg) brightness(100%) contrast(110%)'],
                        ['id'=>'arctic',     'label'=>'ARCTIC',    'css'=>'hue-rotate(190deg) saturate(70%) brightness(115%) contrast(105%)'],
                        ['id'=>'ice',        'label'=>'ICE',       'css'=>'hue-rotate(200deg) saturate(60%) brightness(120%) contrast(100%)'],
                        ['id'=>'steel',      'label'=>'STEEL',     'css'=>'grayscale(30%) hue-rotate(180deg) contrast(110%) brightness(95%)'],
                        ['id'=>'frost',      'label'=>'FROST',     'css'=>'hue-rotate(185deg) saturate(75%) brightness(112%) blur(0.3px)'],
                        ['id'=>'summer',     'label'=>'SUMMER',    'css'=>'sepia(20%) saturate(150%) brightness(110%)'],
                        ['id'=>'sunset',     'label'=>'SUNSET',    'css'=>'sepia(50%) saturate(200%) hue-rotate(-20deg) brightness(105%)'],
                        ['id'=>'golden',     'label'=>'GOLDEN',    'css'=>'sepia(40%) saturate(180%) hue-rotate(-10deg) brightness(110%)'],
                        ['id'=>'amber',      'label'=>'AMBER',     'css'=>'sepia(50%) saturate(160%) hue-rotate(-15deg) brightness(108%)'],
                        ['id'=>'tropical',   'label'=>'TROPICAL',  'css'=>'saturate(160%) brightness(108%) hue-rotate(10deg) contrast(110%)'],
                        ['id'=>'desert',     'label'=>'DESERT',    'css'=>'sepia(45%) saturate(130%) contrast(115%) brightness(105%)'],
                        ['id'=>'matcha',     'label'=>'MATCHA',    'css'=>'sepia(30%) saturate(120%) hue-rotate(50deg) brightness(115%)'],
                        ['id'=>'forest',     'label'=>'FOREST',    'css'=>'hue-rotate(60deg) saturate(120%) brightness(90%) contrast(115%)'],
                        ['id'=>'moss',       'label'=>'MOSS',      'css'=>'hue-rotate(70deg) saturate(100%) brightness(85%) sepia(20%)'],
                        ['id'=>'sage',       'label'=>'SAGE',      'css'=>'hue-rotate(80deg) saturate(80%) brightness(105%) sepia(15%)'],
                        ['id'=>'gangster',   'label'=>'GANGSTER',  'css'=>'contrast(130%) brightness(80%) saturate(80%) hue-rotate(180deg)'],
                        ['id'=>'alien',      'label'=>'ALIEN',     'css'=>'hue-rotate(90deg) saturate(200%) contrast(120%)'],
                        ['id'=>'invert',     'label'=>'INVERT',    'css'=>'invert(100%)'],
                        ['id'=>'xray',       'label'=>'X-RAY',     'css'=>'invert(100%) grayscale(100%) contrast(150%)'],
                        ['id'=>'psycho',     'label'=>'PSYCHO',    'css'=>'hue-rotate(180deg) saturate(300%) contrast(130%) invert(20%)'],
                        ['id'=>'plasma',     'label'=>'PLASMA',    'css'=>'hue-rotate(270deg) saturate(300%) contrast(120%) brightness(90%)'],
                        ['id'=>'thermal',    'label'=>'THERMAL',   'css'=>'saturate(400%) contrast(130%) invert(10%)'],
                        ['id'=>'ghost',      'label'=>'GHOST',     'css'=>'invert(90%) grayscale(50%) brightness(130%)'],
                        ['id'=>'infrared',   'label'=>'INFRARED',  'css'=>'hue-rotate(120deg) saturate(200%) contrast(120%) brightness(85%)'],
                        ['id'=>'matrix',     'label'=>'MATRIX',    'css'=>'grayscale(100%) sepia(100%) hue-rotate(80deg) saturate(300%) brightness(80%)'],
                        ['id'=>'lavender',   'label'=>'LAVENDER',  'css'=>'hue-rotate(240deg) saturate(70%) brightness(115%) sepia(10%)'],
                        ['id'=>'lilac',      'label'=>'LILAC',     'css'=>'hue-rotate(250deg) saturate(60%) brightness(118%)'],
                        ['id'=>'blush',      'label'=>'BLUSH',     'css'=>'sepia(15%) saturate(110%) hue-rotate(325deg) brightness(115%)'],
                        ['id'=>'cotton',     'label'=>'COTTON',    'css'=>'saturate(50%) brightness(115%) contrast(88%)'],
                        ['id'=>'milk',       'label'=>'MILK',      'css'=>'brightness(118%) saturate(60%) contrast(85%)'],
                        ['id'=>'pearl',      'label'=>'PEARL',     'css'=>'brightness(120%) saturate(55%) contrast(87%) sepia(5%)'],
                        ['id'=>'dreamy',     'label'=>'DREAMY',    'css'=>'brightness(115%) saturate(80%) contrast(88%) blur(0.5px) sepia(10%)'],
                        ['id'=>'washed',     'label'=>'WASHED',    'css'=>'contrast(80%) brightness(120%) saturate(70%)'],
                        ['id'=>'pale',       'label'=>'PALE',      'css'=>'saturate(40%) brightness(110%)'],
                        ['id'=>'matte',      'label'=>'MATTE',     'css'=>'contrast(88%) brightness(108%) saturate(80%)'],
                        ['id'=>'foggy',      'label'=>'FOGGY',     'css'=>'contrast(85%) brightness(112%) saturate(70%) blur(0.4px)'],
                        ['id'=>'haze',       'label'=>'HAZE',      'css'=>'contrast(80%) brightness(115%) saturate(65%) sepia(10%)'],
                        ['id'=>'dusty',      'label'=>'DUSTY',     'css'=>'sepia(30%) contrast(90%) brightness(108%) saturate(75%)'],
                        ['id'=>'glow',       'label'=>'GLOW',      'css'=>'brightness(120%) saturate(130%) contrast(95%)'],
                        ['id'=>'halo',       'label'=>'HALO',      'css'=>'brightness(130%) saturate(120%) contrast(90%) blur(0.3px)'],
                        ['id'=>'bloom',      'label'=>'BLOOM',     'css'=>'brightness(125%) saturate(140%) contrast(88%) blur(0.5px)'],
                        ['id'=>'radiant',    'label'=>'RADIANT',   'css'=>'brightness(118%) saturate(140%) contrast(92%)'],
                        ['id'=>'sunbeam',    'label'=>'SUNBEAM',   'css'=>'brightness(122%) saturate(130%) hue-rotate(10deg) contrast(90%)'],
                    ];
                    @endphp
                    @foreach($filters as $f)
                    <button onclick="applyFilter('{{ $f['css'] }}', this)" class="filter-btn liquid-glass interactive rounded-xl {{ $loop->first ? 'liquid-active' : '' }}">
                        <canvas class="filter-preview-canvas rounded-xl" data-filter="{{ $f['css'] }}"></canvas>
                        <span>{{ $f['label'] }}</span>
                    </button>
                    @endforeach
                </div>
                <p class="text-center text-[0.55rem] font-bold text-[#1e3a8a] opacity-40 tracking-widest mt-1">
                    {{ count($filters) }} FILTER GRATIS • GULIR UNTUK LAINNYA
                </p>
            </div>

            {{-- 4. Tombol Kembali --}}
            <a href="{{ route('pixfin.home') }}" class="liquid-glass interactive rounded-full font-display font-bold text-lg px-10 py-3.5 tracking-[0.2em] uppercase text-center w-full">
                KEMBALI
            </a>
        </div>
    </div>
</div>

<canvas id="photo-canvas" class="hidden"></canvas>

<script>
const TOTAL_PHOTOS  = {{ $count }};
const LAYOUT_TYPE   = "{{ $layout }}";
const BG_IMAGE_URL  = "{{ asset('images/bg-mode.jpg') }}";

const GRADIENTS = {
    'gradient-sunset':  'linear-gradient(135deg, #f093fb, #f5576c, #fd746c)',
    'gradient-ocean':   'linear-gradient(135deg, #667eea, #764ba2)',
    'gradient-aurora':  'linear-gradient(135deg, #43e97b, #38f9d7, #4facfe)',
    'gradient-fire':    'linear-gradient(135deg, #f7971e, #ffd200, #ff4e50)',
    'gradient-galaxy':  'linear-gradient(135deg, #0c0c1d, #1a0533, #3d006e)',
    'gradient-candy':   'linear-gradient(135deg, #ff9a9e, #fecfef, #a18cd1)',
    'gradient-neon':    'linear-gradient(135deg, #00ff87, #60efff, #0061ff)',
    'gradient-gold':    'linear-gradient(135deg, #f7971e, #ffd200)',
    'gradient-midnight':'linear-gradient(135deg, #0f0c29, #302b63, #24243e)',
    'gradient-rose':    'linear-gradient(135deg, #f093fb, #f5576c)',
};

let capturedImages   = new Array(TOTAL_PHOTOS).fill(null);
let currentFilterCss = 'none';
let isSessionActive  = false;

const video          = document.getElementById('camera-stream');
const actionBtn      = document.getElementById('main-action-btn');
const countdownDisp  = document.getElementById('countdown-display');
const countdownNum   = document.getElementById('countdown-num');
const flashOverlay   = document.getElementById('flash-overlay');
const statusText     = document.getElementById('status-text');
const filterCanvases = document.querySelectorAll('.filter-preview-canvas');

// ── Ganti Background ──
function changeBg(value, btn) {
    const b = document.body;
    // Reset semua gaya latar belakang
    b.style.backgroundImage   = 'none';
    b.style.backgroundColor   = 'transparent';
    b.style.backgroundSize    = 'cover';
    b.style.backgroundPosition= 'center';

    if (value === 'image') {
        b.style.backgroundImage = `url('${BG_IMAGE_URL}')`;
    } else if (value.startsWith('gradient-')) {
        b.style.backgroundImage = GRADIENTS[value] || 'none';
        b.style.backgroundSize  = '100% 100%';
    } else {
        // Warna solid
        b.style.backgroundColor = value;
    }

    // Update active state
    document.querySelectorAll('.bg-btn').forEach(x => x.classList.remove('bg-active'));
    if (btn) btn.classList.add('bg-active');
}

// ── Init Kamera ──
(async () => {
    try {
        const stream = await navigator.mediaDevices.getUserMedia({
            video: { facingMode: 'user', width: { ideal: 1280 }, height: { ideal: 960 } }
        });
        video.srcObject = stream;
        video.addEventListener('playing', () => {
            setInterval(updateFilterThumbnails, 1500);
        });
    } catch (e) {
        alert('Tolong izinkan akses kamera ya biar bisa foto! 📷');
    }
})();

function updateFilterThumbnails() {
    if (video.paused || video.ended || video.videoWidth === 0) return;
    filterCanvases.forEach(canvas => {
        const ctx = canvas.getContext('2d');
        canvas.width  = 80;
        canvas.height = 100;
        ctx.save();
        ctx.translate(canvas.width, 0);
        ctx.scale(-1, 1);
        const filter = canvas.dataset.filter;
        ctx.filter = (filter && filter !== 'none') ? filter : 'none';
        const aspect = video.videoHeight * 0.8;
        const startX = (video.videoWidth - aspect) / 2;
        ctx.drawImage(video, startX, 0, aspect, video.videoHeight, 0, 0, canvas.width, canvas.height);
        ctx.restore();
    });
}

// ══════════════════════════════════════════════════════════════
// ── AUDIO ENGINE: Countdown Beep & Shutter Sound (Web Audio API) ──
// Semua suara di-generate langsung di browser (bukan file MP3),
// jadi lebih responsif, gak ada delay loading, dan karakternya
// bisa kita desain biar "satisfying".
// ══════════════════════════════════════════════════════════════

let audioCtx = null;
function getAudioCtx() {
    // Satu AudioContext dipakai ulang terus (browser policy: harus ada
    // user gesture duluan, yang sudah otomatis terpenuhi karena fungsi
    // ini selalu dipanggil dari dalam klik tombol MULAI/ULANG)
    if (!audioCtx) {
        const AC = window.AudioContext || window.webkitAudioContext;
        audioCtx = new AC();
    }
    if (audioCtx.state === 'suspended') audioCtx.resume();
    return audioCtx;
}

/**
 * Beep countdown yang lebih "satisfying":
 * - Pitch naik tiap hitungan mundur (dari nada rendah ke nada tinggi),
 *   ngasih rasa "semakin dekat" / membangun ketegangan menuju jepretan.
 * - Pakai 2 oscillator (fundamental + harmonic lembut) biar bunyinya
 *   gak datar/kasar kayak beep kalkulator, tapi lebih "bulat" & musikal.
 * - Envelope attack-decay halus (bukan on/off mendadak) biar gak
 *   kedengaran "klik" kasar di telinga.
 *
 * @param {number} stepFromEnd - berapa hitungan lagi sampai 0 (dipakai buat naikin pitch)
 * @param {boolean} isFinal - true kalau ini detik terakhir (nada paling tinggi & sedikit lebih tegas)
 */
function playBeep(stepFromEnd = 1, isFinal = false) {
    const ctx = getAudioCtx();
    const now = ctx.currentTime;

    // Base pitch naik makin dekat ke 0. Di-clamp biar gak terlalu ekstrim
    // walau timernya 10 detik (steps banyak).
    const clampedStep = Math.min(stepFromEnd, 8);
    const baseFreq = isFinal ? 1046.5 : (587 + (8 - clampedStep) * 38); // menuju ~D6 di akhir

    const master = ctx.createGain();
    master.connect(ctx.destination);
    master.gain.setValueAtTime(0, now);
    master.gain.linearRampToValueAtTime(isFinal ? 0.16 : 0.11, now + 0.012); // attack cepat tapi halus
    master.gain.exponentialRampToValueAtTime(0.0001, now + (isFinal ? 0.32 : 0.22)); // decay natural

    // Oscillator utama (sine -> lembut, gak nyolot)
    const osc1 = ctx.createOscillator();
    osc1.type = 'sine';
    osc1.frequency.setValueAtTime(baseFreq, now);
    osc1.connect(master);

    // Oscillator kedua, oktaf di atas dengan volume kecil -> nambah "kilau"
    const osc2 = ctx.createOscillator();
    osc2.type = 'triangle';
    osc2.frequency.setValueAtTime(baseFreq * 2, now);
    const osc2Gain = ctx.createGain();
    osc2Gain.gain.setValueAtTime(isFinal ? 0.05 : 0.035, now);
    osc2.connect(osc2Gain);
    osc2Gain.connect(master);

    osc1.start(now);
    osc2.start(now);
    osc1.stop(now + 0.35);
    osc2.stop(now + 0.35);
}

/**
 * Suara shutter kamera yang "nendang" & satisfying:
 * Kombinasi 3 lapis suara biar berasa kayak DSLR/mirrorless beneran:
 *  1. "Klik" tajam di awal (noise burst sangat pendek, di-filter high-pass)
 *     -> simulasi tirai rana yang membuka.
 *  2. "Thunk" body/mekanis (noise lebih rendah + sedikit delay)
 *     -> simulasi getaran cermin/mekanisme dalam kamera.
 *  3. Sedikit "tail" metalik halus (band-pass noise pendek)
 *     -> nambah tekstur biar gak kedengaran kosong/tipis.
 * Semua noise di-generate dari buffer random (bukan file), durasi
 * total cuma ~120ms biar tetap kerasa instan & responsif.
 */
function playShutterSound() {
    const ctx = getAudioCtx();
    const now = ctx.currentTime;

    function noiseBurst({ start, duration, filterType, filterFreq, q, gainPeak, gainAttack = 0.002 }) {
        const bufferSize = Math.ceil(ctx.sampleRate * duration);
        const buffer = ctx.createBuffer(1, bufferSize, ctx.sampleRate);
        const data = buffer.getChannelData(0);
        for (let i = 0; i < bufferSize; i++) {
            data[i] = (Math.random() * 2 - 1);
        }

        const src = ctx.createBufferSource();
        src.buffer = buffer;

        const filter = ctx.createBiquadFilter();
        filter.type = filterType;
        filter.frequency.setValueAtTime(filterFreq, now + start);
        if (q) filter.Q.setValueAtTime(q, now + start);

        const gain = ctx.createGain();
        gain.gain.setValueAtTime(0, now + start);
        gain.gain.linearRampToValueAtTime(gainPeak, now + start + gainAttack);
        gain.gain.exponentialRampToValueAtTime(0.0001, now + start + duration);

        src.connect(filter);
        filter.connect(gain);
        gain.connect(ctx.destination);

        src.start(now + start);
        src.stop(now + start + duration);
    }

    // 1. Klik tajam pembuka rana -> high-pass, terang & cepat
    noiseBurst({
        start: 0,
        duration: 0.028,
        filterType: 'highpass',
        filterFreq: 3200,
        q: 0.7,
        gainPeak: 0.55,
        gainAttack: 0.001,
    });

    // 2. Thunk mekanis -> band-pass nada lebih rendah, dikit delay biar
    //    kerasa kayak ada "gerak fisik" setelah klik pertama
    noiseBurst({
        start: 0.018,
        duration: 0.05,
        filterType: 'bandpass',
        filterFreq: 700,
        q: 1.2,
        gainPeak: 0.35,
        gainAttack: 0.003,
    });

    // 3. Tail metalik tipis -> nutup ekor suara biar gak kepotong mendadak
    noiseBurst({
        start: 0.04,
        duration: 0.06,
        filterType: 'bandpass',
        filterFreq: 2200,
        q: 2.5,
        gainPeak: 0.12,
        gainAttack: 0.002,
    });
}

function applyFilter(cssFilter, btn) {
    currentFilterCss = cssFilter;
    video.style.filter = (cssFilter && cssFilter !== 'none') ? cssFilter : '';
    document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('liquid-active'));
    btn.classList.add('liquid-active');
}

function countdown(seconds) {
    return new Promise(resolve => {
        countdownDisp.classList.remove('hidden');
        countdownNum.textContent = seconds;
        playBeep(seconds, seconds === 1);
        const t = setInterval(() => {
            seconds--;
            if (seconds > 0) {
                countdownNum.textContent = seconds;
                playBeep(seconds, seconds === 1);
            } else {
                clearInterval(t);
                countdownDisp.classList.add('hidden');
                resolve();
            }
        }, 1000);
    });
}

function snapPhoto(index) {
    playShutterSound();
    flashOverlay.style.opacity = '1';
    setTimeout(() => { flashOverlay.style.opacity = '0'; }, 300);

    const canvas = document.getElementById('photo-canvas');
    canvas.width  = video.videoWidth;
    canvas.height = video.videoHeight;
    const ctx = canvas.getContext('2d');
    ctx.save();
    ctx.translate(canvas.width, 0);
    ctx.scale(-1, 1);
    ctx.filter = (currentFilterCss && currentFilterCss !== 'none') ? currentFilterCss : 'none';
    ctx.drawImage(video, 0, 0, canvas.width, canvas.height);
    ctx.restore();

    const dataUrl = canvas.toDataURL('image/jpeg', 0.92);
    capturedImages[index] = dataUrl;

    const thumbBox = document.getElementById(`thumb-${index}`);
    thumbBox.innerHTML = `<img src="${dataUrl}" class="w-full h-full object-cover rounded-xl" style="z-index:0;">`;
    thumbBox.classList.add('has-photo', 'liquid-active');
}

async function startOrProceed() {
    if (capturedImages.every(img => img !== null)) { proceedToEdit(); return; }
    if (isSessionActive) return;
    isSessionActive = true;
    actionBtn.disabled = true;
    actionBtn.classList.add('opacity-50');

    const timerVal = parseInt(document.querySelector('input[name="timer"]:checked').value);
    for (let i = 0; i < TOTAL_PHOTOS; i++) {
        if (capturedImages[i] !== null) continue;
        statusText.textContent = `FOTO ${i + 1} / ${TOTAL_PHOTOS}`;
        document.querySelectorAll('.thumb-result').forEach(t => t.classList.remove('liquid-active'));
        await countdown(timerVal);
        snapPhoto(i);
        if (i < TOTAL_PHOTOS - 1) await new Promise(r => setTimeout(r, 900));
    }
    checkCompletion();
}

async function retakePhoto(index) {
    if (isSessionActive) return;
    isSessionActive = true;
    actionBtn.disabled = true;
    actionBtn.classList.add('opacity-50');
    statusText.textContent = `ULANG FOTO ${index + 1}`;
    document.querySelectorAll('.thumb-result').forEach(t => t.classList.remove('liquid-active'));
    const timerVal = parseInt(document.querySelector('input[name="timer"]:checked').value);
    await countdown(timerVal);
    snapPhoto(index);
    checkCompletion();
}

function checkCompletion() {
    isSessionActive = false;
    if (capturedImages.every(img => img !== null)) {
        statusText.textContent = "SESI SELESAI ✓";
        actionBtn.textContent  = "LANJUT KE EDIT";
        actionBtn.disabled     = false;
        actionBtn.classList.remove('opacity-50');
        actionBtn.classList.add('liquid-active');
    } else {
        actionBtn.disabled = false;
        actionBtn.classList.remove('opacity-50');
        statusText.textContent = "SIAP FOTO";
    }
}

function proceedToEdit() {
    sessionStorage.setItem('pixfin_photos',  JSON.stringify(capturedImages));
    sessionStorage.setItem('pixfin_count',   TOTAL_PHOTOS);
    sessionStorage.setItem('pixfin_layout',  LAYOUT_TYPE);
    window.location.href = "{{ route('pixfin.edit') }}";
}
</script>
{{-- PANGGIL FOOTER DI SINI --}}
@include('pixfin.footer')
@endsection