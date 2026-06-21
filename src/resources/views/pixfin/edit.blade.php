@extends('pixfin.layout')
@section('title', 'Edit & Unduh')
@php $step = 3; @endphp

@section('content')
{{-- IMPORT FONT ESTETIK BUAT KANVAS TEKS --}}
<link href="https://fonts.googleapis.com/css2?family=Amatic+SC:wght@700&family=Bebas+Neue&family=Caveat:wght@700&family=Cinzel:wght@700&family=Dancing+Script:wght@700&family=Lobster&family=Montserrat:wght@700&family=Oswald:wght@600&family=Pacifico&family=Playfair+Display:ital,wght@1,700&family=Space+Grotesk:wght@700&family=Anton&family=Archivo+Black&family=Permanent+Marker&family=Great+Vibes&family=Satisfy&family=Shadows+Into+Light&family=Indie+Flower&family=Press+Start+2P&family=Bungee&family=Righteous&family=Fredoka:wght@600&family=Comfortaa:wght@700&family=Abril+Fatface&family=Marck+Script&family=Sacramento&family=Courier+Prime:wght@700&family=Poppins:wght@800&family=Pattaya&family=Luckiest+Guy&family=Rubik+Mono+One&family=Patrick+Hand&family=VT323&family=Cormorant+Garamond:ital,wght@1,700&display=swap" rel="stylesheet">

<style>
    /* ── Override Background dari layout.blade.php ── */
    header { display: none !important; }
    body { 
        background: url('{{ asset("images/bg-mode.jpg") }}') center/cover fixed no-repeat; 
        color: #1e3a8a;
    }

    .liquid-glass {
        background: rgba(255, 255, 255, 0.08); backdrop-filter: blur(15px);
        border: 1px solid rgba(255, 255, 255, 0.3);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
        transition: all 0.3s ease;
        position: relative; overflow: hidden;
    }

    /* ── KAMERA OVERLAY (Figma Logic) ── */
    .camera-frame-container {
        position: relative; 
        width: 100%; 
        max-width: 520px;
    }
    .camera-img { 
        width: 100%; 
        height: auto; 
        display: block;
        position: relative; 
        z-index: 10; 
    }

    /* ── PHOTO SLOT ── */
    .photo-slot {
        position: absolute;
        top: 79.11%;    
        left: 9.71%;    
        width: 80.58%;  
        z-index: 20;
        display: block;
        overflow: visible;
    }

    #preview-canvas { 
        width: 100%; 
        height: auto; 
        display: block;
        filter: drop-shadow(0 10px 18px rgba(0,0,0,0.35));
    }

    /* ── EFEK CETAK FOTO POLAROID ── */
    #preview-canvas {
        clip-path: inset(0 0 100% 0);
        transition: clip-path 1.6s cubic-bezier(0.22, 0.61, 0.36, 1);
    }
    #preview-canvas.printing-out {
        clip-path: inset(0 0 0% 0);
    }

    .liquid-active {
        background: rgba(30, 58, 138, 0.1) !important;
        border-color: #1e3a8a !important;
        box-shadow: 0 0 20px rgba(30, 58, 138, 0.3) !important;
        transform: scale(1.05);
    }

    /* ── LIQUID GLASS COLOR SWATCH (Warna Teks) ── */
    .text-color-swatch {
        position: relative; width: 40px; height: 40px; flex-shrink: 0; border-radius: 50%;
        cursor: pointer; border: 2px solid rgba(255, 255, 255, 0.6);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.25), inset 0 1px 2px rgba(255, 255, 255, 0.5), 0 0 0 3px rgba(30, 58, 138, 0.12);
        transition: transform 0.2s ease, box-shadow 0.2s ease; overflow: hidden;
    }
    .text-color-swatch:hover { transform: scale(1.08); box-shadow: 0 6px 16px rgba(0, 0, 0, 0.3), inset 0 1px 2px rgba(255, 255, 255, 0.6), 0 0 0 4px rgba(30, 58, 138, 0.2); }
    .text-color-swatch:active { transform: scale(0.96); }
    .text-color-swatch::before { content: ''; position: absolute; top: 3px; left: 6px; width: 60%; height: 40%; border-radius: 50%; background: linear-gradient(180deg, rgba(255,255,255,0.85) 0%, rgba(255,255,255,0) 100%); filter: blur(1.5px); pointer-events: none; z-index: 2; }
    .text-color-swatch::after { content: ''; position: absolute; inset: 0; border-radius: 50%; background: radial-gradient(circle at 70% 75%, rgba(255,255,255,0.25), transparent 60%); pointer-events: none; z-index: 2; }
    .text-color-swatch input[type="color"] { position: absolute; inset: -4px; width: calc(100% + 8px); height: calc(100% + 8px); border: none; padding: 0; margin: 0; cursor: pointer; opacity: 0; }

    /* ── EFEK HUJAN PIXFIN.PNG PAS DOWNLOAD ── */
    #download-rain-container { position: fixed; inset: 0; width: 100vw; height: 100vh; pointer-events: none; z-index: 9999; overflow: hidden; }
    .rain-item { position: absolute; top: -130px; width: 90px; height: auto; opacity: 0; will-change: transform, opacity; animation-name: pixfinFall; animation-timing-function: cubic-bezier(0.55, 0.06, 0.68, 0.19); animation-fill-mode: forwards; }
    @keyframes pixfinFall { 0% { transform: translateY(0) rotate(0deg); opacity: 0; } 8% { opacity: 1; } 92% { opacity: 1; } 100% { transform: translateY(110vh) rotate(var(--spin-amount, 220deg)); opacity: 0; } }

    /* ── LAYER STIKER (drag bebas, boleh keluar dari foto/frame) ── */
    .sticker-layer {
        position: absolute;
        inset: 0;
        z-index: 25; /* di atas photo-slot (20) tapi tetap relatif terhadap camera-frame-container */
        overflow: visible;
        pointer-events: none; /* container sendiri transparan terhadap klik, biar gak nutupin kamera */
    }
    .sticker-item {
        position: absolute;
        cursor: grab;
        user-select: none;
        -webkit-user-select: none;
        touch-action: none;
        pointer-events: auto; /* tiap stiker individual tetap bisa diklik/drag */
        transform-origin: center center;
        filter: drop-shadow(0 4px 10px rgba(0,0,0,0.25));
        transition: filter 0.15s ease;
    }
    .sticker-item:active {
        cursor: grabbing;
    }
    .sticker-item.selected {
        filter: drop-shadow(0 4px 14px rgba(30,58,138,0.5)) drop-shadow(0 0 0 2px rgba(30,58,138,0.4));
    }
    /* Tombol hapus kecil, cuma muncul saat stiker dipilih/di-hover */
    .sticker-delete-btn {
        position: absolute;
        top: -10px;
        right: -10px;
        width: 22px;
        height: 22px;
        border-radius: 50%;
        background: #ef4444;
        color: white;
        font-size: 0.7rem;
        font-weight: 900;
        display: none;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        box-shadow: 0 2px 6px rgba(0,0,0,0.3);
        border: 2px solid white;
        z-index: 2;
    }
    .sticker-item.selected .sticker-delete-btn {
        display: flex;
    }
</style>

<div class="w-full min-h-screen flex items-start justify-center p-4 pt-24 pb-12">
    <div class="w-full max-w-7xl flex flex-col lg:flex-row gap-6 items-start justify-center relative">

        {{-- KIRI: HASIL FOTO / KAMERA (BAGIAN YANG BISA DI-SCROLL KE BAWAH) --}}
        <div class="w-full lg:w-[38%] flex flex-col items-center">
            <div class="camera-frame-container mx-auto lg:mx-0">
                <img src="{{ asset('images/camera.png') }}" class="camera-img">
                <div class="photo-slot">
                    <canvas id="preview-canvas"></canvas>
                </div>
                {{-- LAYER STIKER: sejajar penuh dengan camera-frame-container, BUKAN di dalam photo-slot,
                     supaya stiker bisa di-drag bebas keluar dari batas foto sampai ke area frame --}}
                <div id="sticker-layer" class="sticker-layer"></div>
            </div>
            {{-- Spacer ini penting biar ada ruang scroll sampai ujung bawah foto lu --}}
            <div id="scroll-spacer" class="w-full"></div> 
        </div>

        {{-- TENGAH: PANEL EDIT UTAMA (Warna Frame, Tambah Teks, Desain Frame, Tombol Bawah) --}}
        <div class="flex flex-col gap-6 w-full lg:w-[32%] lg:sticky lg:top-24 self-start">
            
            <div class="flex flex-col sm:flex-row gap-6">
                {{-- Panel Warna Frame --}}
                <div class="liquid-glass rounded-[2rem] p-6 flex flex-col items-center flex-1">
                    <p class="font-bold tracking-widest text-[#1e3a8a] text-sm mb-2 uppercase">Warna Frame</p>
                    <div id="color-wheel-container"></div>
                    <span id="color-hex-text" class="mt-2 text-xs font-bold px-3 py-1 rounded bg-black/10">#FFFFFF</span>
                </div>

                {{-- PANEL TAMBAH TEKS --}}
                <div class="liquid-glass rounded-[2rem] p-6 flex flex-col items-center justify-center flex-1">
                    <p class="font-bold tracking-widest text-[#1e3a8a] text-sm mb-3 uppercase">Tambahkan Teks</p>
                    
                    {{-- Input Teks Maksimal 30 Huruf --}}
                    <input type="text" id="custom-text-input" placeholder="Tulis momenmu..." maxlength="30" oninput="updateCustomText()"
                        class="w-full text-center bg-white/40 border border-[#1e3a8a]/20 rounded-xl px-4 py-2 text-[#1e3a8a] font-bold outline-none focus:ring-2 focus:ring-[#1e3a8a]/50 placeholder-[#1e3a8a]/50 mb-3">
                    
                    <div class="flex w-full items-center gap-2">
                        {{-- Pilihan Font --}}
                        <select id="custom-text-font" onchange="updateCustomText()" class="min-w-0 flex-1 bg-white/40 border border-[#1e3a8a]/20 rounded-xl px-2 py-2 text-[#1e3a8a] font-bold outline-none cursor-pointer text-xs md:text-sm">
                            <optgroup label="Modern & Bersih">
                                <option value="Space Grotesk">Modern (Space Grotesk)</option>
                                <option value="Montserrat">Clean (Montserrat)</option>
                                <option value="Poppins">Bulat Tebal (Poppins)</option>
                                <option value="Comfortaa">Lembut (Comfortaa)</option>
                                <option value="Fredoka">Rounded (Fredoka)</option>
                            </optgroup>
                            <optgroup label="Tebal & Display">
                                <option value="Oswald">Tebal (Oswald)</option>
                                <option value="Bebas Neue">Tinggi (Bebas Neue)</option>
                                <option value="Anton">Super Tebal (Anton)</option>
                                <option value="Archivo Black">Maksimal (Archivo Black)</option>
                                <option value="Righteous">Tegas (Righteous)</option>
                                <option value="Luckiest Guy">Komik Tebal (Luckiest Guy)</option>
                                <option value="Bungee">Poster (Bungee)</option>
                            </optgroup>
                            <optgroup label="Elegan & Klasik">
                                <option value="Playfair Display">Elegan (Playfair)</option>
                                <option value="Cinzel">Klasik (Cinzel)</option>
                                <option value="Abril Fatface">Mewah (Abril Fatface)</option>
                                <option value="Cormorant Garamond">Anggun (Cormorant)</option>
                            </optgroup>
                            <optgroup label="Tulisan Tangan">
                                <option value="Caveat">Coretan (Caveat)</option>
                                <option value="Dancing Script">Bersambung (Dancing)</option>
                                <option value="Amatic SC">Cute (Amatic SC)</option>
                                <option value="Great Vibes">Kaligrafi (Great Vibes)</option>
                                <option value="Satisfy">Santai (Satisfy)</option>
                                <option value="Shadows Into Light">Pensil (Shadows)</option>
                                <option value="Indie Flower">Doodle (Indie Flower)</option>
                                <option value="Marck Script">Kursif (Marck Script)</option>
                                <option value="Sacramento">Tipis Elegan (Sacramento)</option>
                                <option value="Patrick Hand">Tulisan Rapi (Patrick Hand)</option>
                            </optgroup>
                            <optgroup label="Fun & Unik">
                                <option value="Pacifico">Retro (Pacifico)</option>
                                <option value="Lobster">Fun (Lobster)</option>
                                <option value="Permanent Marker">Spidol (Permanent Marker)</option>
                                <option value="Pattaya">Casual (Pattaya)</option>
                            </optgroup>
                            <optgroup label="Vintage & Game">
                                <option value="Courier Prime">Mesin Tik (Courier Prime)</option>
                                <option value="VT323">Pixel Retro (VT323)</option>
                                <option value="Press Start 2P">Game 8-bit (Press Start 2P)</option>
                                <option value="Rubik Mono One">Mono Tebal (Rubik Mono)</option>
                            </optgroup>
                        </select>
                        
                        {{-- Pilihan Warna Teks (Liquid Glass Swatch) --}}
                        <div id="custom-text-color-swatch" class="text-color-swatch" style="background:#1e3a8a;" title="Warna Teks">
                            <input type="color" id="custom-text-color" value="#1e3a8a" oninput="updateCustomText()">
                        </div>
                    </div>
                    
                    <p class="text-[0.6rem] font-bold text-[#1e3a8a]/50 mt-3 tracking-widest uppercase">Maksimal 30 Huruf</p>
                </div>
            </div>

            {{-- Panel Desain Frame --}}
<div class="liquid-glass rounded-[2rem] p-6 flex flex-col items-center">
    <p class="font-bold tracking-widest text-[#1e3a8a] text-sm mb-4 uppercase">Desain Frame</p>
    <div class="grid grid-cols-5 gap-3 w-full">
        
        {{-- Tombol Polos --}}
        <button onclick="selectDesignFrame(null, this)" 
            class="liquid-glass rounded-xl aspect-[3/4] flex items-center justify-center text-[10px] font-bold border-2 border-dashed border-[#1e3a8a]/40 liquid-active frame-btn">
            POLOS
        </button>

        {{-- Loop Otomatis Hasil Scan Folder --}}
        @foreach($frames as $frameUrl)
        <button onclick="selectDesignFrame('{{ asset($frameUrl) }}', this)" 
            class="liquid-glass rounded-xl aspect-[3/4] p-1 frame-btn">
            <img src="{{ asset($frameUrl) }}" class="w-full h-full object-contain">
        </button>
        @endforeach

    </div>
</div>

            {{-- Tombol Bawah --}}
            <div class="flex gap-4">
                <a href="{{ route('pixfin.home') }}" class="liquid-glass interactive rounded-full font-bold text-lg px-10 py-4 uppercase text-center w-1/2">KEMBALI</a>
                <button onclick="downloadResult()" class="liquid-glass interactive rounded-full font-bold text-lg px-10 py-4 uppercase text-center w-1/2 bg-[#1e3a8a]/10 hover:bg-[#1e3a8a]/20">DOWNLOAD</button>
            </div>
        </div>

        {{-- KANAN: PANEL STIKER (vertikal, sticky ngikutin tinggi panel tengah) --}}
        <div class="w-full lg:w-[26%] lg:sticky lg:top-24 self-start">
            <div class="liquid-glass rounded-[2rem] p-6 flex flex-col items-center lg:max-h-[calc(100vh-7rem)] lg:overflow-y-auto">
                <div class="flex items-center justify-between w-full mb-1">
                    <p class="font-bold tracking-widest text-[#1e3a8a] text-sm uppercase">Stiker</p>
                    <span id="sticker-count-label" class="text-[0.65rem] font-bold text-[#1e3a8a]/60 bg-white/40 px-2 py-0.5 rounded-full">0/10</span>
                </div>
                <p class="text-[0.6rem] font-bold text-[#1e3a8a]/50 mb-3 tracking-wide text-center">Klik untuk tambah, geser bebas ke mana saja (maks. 10 stiker)</p>

                {{-- Stiker Custom dari public/images/stiker/ (scan otomatis) --}}
                @php
                    $stickerFiles = glob(public_path('images/stiker/*.{png,PNG}'), GLOB_BRACE) ?: [];
                @endphp
                @if(count($stickerFiles) > 0)
                <p class="text-[0.6rem] font-bold text-[#1e3a8a]/70 uppercase tracking-widest w-full text-left mb-1.5">Koleksi Pixfin</p>
                <div class="grid grid-cols-4 gap-2 w-full mb-3">
                    @foreach($stickerFiles as $file)
                    @php $fileUrl = asset('images/stiker/' . basename($file)); @endphp
                    <button type="button" onclick="addSticker(null, '{{ $fileUrl }}')"
                        class="liquid-glass interactive rounded-lg aspect-square flex items-center justify-center p-1.5 hover:scale-110 transition-transform">
                        <img src="{{ $fileUrl }}" class="w-full h-full object-contain" loading="lazy">
                    </button>
                    @endforeach
                </div>
                @endif

                {{-- Emoji (PNG Apple-style via CDN, supaya tampilan konsisten di semua device) --}}
                <p class="text-[0.6rem] font-bold text-[#1e3a8a]/70 uppercase tracking-widest w-full text-left mb-1.5">Emoji</p>
                <div class="grid grid-cols-4 gap-2 w-full px-1">
                    @php
                        $emojiList = ['😍','✨','👑','🔥','💖','🌸','⭐','🎉','😂','🥳','💯','🦋','🌈','😎','🍀','💫','🎀','🐱','🌙','☁️','💎','🍓','🎈','🌻','🥰','😺','✌️','💕','🍒','🌺'];

                        // Konversi tiap emoji ke nama file CDN emoji-datasource-apple
                        // (format: codepoint hex digabung tanda "-", contoh "1f60d.png").
                        // Sebagian emoji terdiri dari >1 codepoint (mis. emoji + variation
                        // selector), jadi semua codepoint disertakan persis seperti yang
                        // dipakai paket emoji-datasource-apple.
                        $emojiToAppleUrl = function (string $emoji): string {
                            $codepoints = [];
                            $chars = mb_str_split($emoji);
                            foreach ($chars as $char) {
                                // mb_ord butuh PHP 8.0+; fallback manual kalau gak tersedia
                                $cp = function_exists('mb_ord') ? mb_ord($char) : unpack('N', mb_convert_encoding($char, 'UCS-4BE', 'UTF-8'))[1];
                                $codepoints[] = dechex($cp);
                            }
                            return implode('-', $codepoints);
                        };
                    @endphp
                    @foreach($emojiList as $e)
                    <button type="button" onclick="addSticker('{{ $e }}', null)"
                        class="liquid-glass interactive rounded-lg aspect-square flex items-center justify-center p-1.5 hover:scale-110 transition-transform">
                        <img src="https://cdn.jsdelivr.net/npm/emoji-datasource-apple@15.1.2/img/apple/64/{{ $emojiToAppleUrl($e) }}.png"
                             class="w-full h-full object-contain" loading="lazy" alt="{{ $e }}">
                    </button>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/@jaames/iro@5"></script>
<script>
let photos = JSON.parse(sessionStorage.getItem('pixfin_photos') || '[]');
let layoutType = sessionStorage.getItem('pixfin_layout') || 'strip-4';
let currentBgColor = '#ffffff';
let currentFrameImgUrl = null;

let customText = '';
let customTextFont = 'Space Grotesk';
let customTextColor = '#1e3a8a';

// ── STATE STIKER ──
// Posisi (left/top) & ukuran (fontSize) disimpan dalam PERSEN relatif terhadap
// AREA TOTAL layar (badan kamera + seluruh panjang foto -- lihat
// getStickerCanvasArea()), BUKAN pixel absolut dan BUKAN cuma camera-frame-container
// yang pendek. Ini penting supaya posisi stiker tetap konsisten proporsinya
// baik di layar preview (yang responsif/resize) maupun saat di-render ulang
// ke canvas final saat download, dan supaya stiker bisa ditaruh BEBAS ke
// seluruh area (termasuk jauh ke bawah mengikuti panjang foto asli), bukan
// cuma terpaku ke ukuran kisi/grid foto.
let stickers = []; // { id, emoji?, imageUrl?, leftPercent, topPercent, fontSizePx, rotateDeg }
let stickerIdCounter = 0;
let selectedStickerId = null;
let activeDrag = null; // { id, area, startClientX, startClientY, startLeftPercent, startTopPercent }

const MAX_STICKERS = 10; // batas maksimal stiker per hasil foto

// Cache gambar emoji Apple-style (PNG dari CDN) supaya gak fetch ulang tiap render
const stickerEmojiImageCache = {};
// Cache gambar stiker custom (PNG dari public/images/stiker/)
const stickerImageCache = {};

// Konversi emoji unicode -> nama file di CDN emoji-datasource-apple
// (format: rangkaian codepoint hex dipisah tanda "-", contoh "1f60d.png")
function emojiToApplePngUrl(emoji) {
    const codepoints = [...emoji]
        .map(ch => ch.codePointAt(0).toString(16))
        .join('-');
    return `https://cdn.jsdelivr.net/npm/emoji-datasource-apple@15.1.2/img/apple/64/${codepoints}.png`;
}

// Preload gambar emoji Apple-style ke cache (dipanggil sekali per emoji unik)
function preloadEmojiImage(emoji) {
    if (stickerEmojiImageCache[emoji]) return Promise.resolve(stickerEmojiImageCache[emoji]);
    return new Promise((resolve) => {
        const img = new Image();
        img.crossOrigin = 'anonymous';
        img.onload = () => { stickerEmojiImageCache[emoji] = img; resolve(img); };
        img.onerror = () => { resolve(null); }; // gagal load -> biarin null, gak nge-block fitur lain
        img.src = emojiToApplePngUrl(emoji);
    });
}

const imageCache = {};

const gridConfig = {
    'strip-2': { c: 1, r: 2 }, 'strip-3': { c: 1, r: 3 }, 'strip-4': { c: 1, r: 4 },
    'grid-2x2': { c: 2, r: 2 }, 'grid-2x3': { c: 2, r: 3 }, 'grid-3x3': { c: 3, r: 3 },
};

let isRendering = false;
let renderQueued = false;
let hasPrintedOnce = false;

function triggerPrintOutAnimation() {
    const canvas = document.getElementById('preview-canvas');
    if (!canvas || hasPrintedOnce) return;
    hasPrintedOnce = true;
    canvas.classList.remove('printing-out');
    void canvas.offsetWidth;
    setTimeout(() => { canvas.classList.add('printing-out'); }, 250);
}

window.addEventListener('DOMContentLoaded', async () => {
    await document.fonts.ready;
    await renderCanvas();
    triggerPrintOutAnimation();
    renderStickerLayer(); // pastikan area sticker-layer sinkron setelah foto pertama selesai dirender
    
    var colorPicker = new iro.ColorPicker("#color-wheel-container", { width: 120, color: "#ffffff" });
    colorPicker.on('color:change', (color) => {
        currentBgColor = color.hexString;
        document.getElementById('color-hex-text').textContent = color.hexString.toUpperCase();
        renderCanvas();
    });
});

// Sinkronkan ulang area sticker-layer kalau window di-resize (layout
// foto/kamera bisa berubah ukuran di breakpoint responsif berbeda)
let resizeDebounceTimer = null;
window.addEventListener('resize', () => {
    clearTimeout(resizeDebounceTimer);
    resizeDebounceTimer = setTimeout(() => {
        renderStickerLayer();
    }, 150);
});

function selectDesignFrame(url, btn) {
    currentFrameImgUrl = url;
    document.querySelectorAll('.frame-btn').forEach(b => b.classList.remove('liquid-active'));
    btn.classList.add('liquid-active');
    renderCanvas();
}

function updateCustomText() {
    customText = document.getElementById('custom-text-input').value;
    customTextFont = document.getElementById('custom-text-font').value;
    customTextColor = document.getElementById('custom-text-color').value;

    const swatch = document.getElementById('custom-text-color-swatch');
    if (swatch) swatch.style.background = customTextColor;

    renderCanvas(); 
}

// ══════════════════════════════════════════════════════════════
// ── FITUR STIKER (drag bebas, boleh keluar dari foto/frame) ──
// ══════════════════════════════════════════════════════════════

const stickerLayer = document.getElementById('sticker-layer');

// ══════════════════════════════════════════════════════════════
// PENTING: .camera-frame-container TINGGINYA cuma setinggi gambar
// camera.png (body kamera), TAPI foto (di dalam .photo-slot) bisa
// jauh lebih panjang ke bawah (terutama strip 4 foto / grid 3x3),
// dan meluber keluar container lewat overflow:visible. Makanya kita
// gak bisa pakai camera-frame-container.getBoundingClientRect() apa
// adanya buat basis posisi stiker -- itu bakal motong area bawah.
//
// Fungsi ini menghitung "area total" yang sebenarnya: gabungan dari
// body kamera (camera-img) DAN seluruh panjang foto (preview-canvas),
// supaya stiker bisa di-drag bebas ke MANA SAJA di area itu -- atas,
// kiri, kanan, ATAU jauh ke bawah mengikuti panjang foto asli --
// bukan cuma terpaku ke ukuran kisi/grid foto.
// ══════════════════════════════════════════════════════════════
function getStickerCanvasArea() {
    const container = document.querySelector('.camera-frame-container');
    const cameraImg = document.querySelector('.camera-img');
    const previewCanvas = document.getElementById('preview-canvas');

    const containerRect = container.getBoundingClientRect();
    const cameraRect = cameraImg.getBoundingClientRect();
    const canvasRect = previewCanvas.getBoundingClientRect();

    // Titik kiri-atas area = titik kiri-atas container/camera (selalu sama)
    const left = containerRect.left;
    const top = containerRect.top;

    // Lebar = lebar container (camera-img selalu full width container)
    const width = containerRect.width;

    // Tinggi = dari atas container sampai BAWAH foto asli (bukan cuma
    // bawah camera-img), karena foto bisa meluber lebih panjang
    const bottomOfCamera = cameraRect.bottom;
    const bottomOfPhoto  = canvasRect.bottom;
    const bottom = Math.max(bottomOfCamera, bottomOfPhoto);
    const height = bottom - top;

    return { left, top, width, height };
}

/**
 * Tambah stiker baru ke kanvas.
 * @param {string|null} emoji - karakter emoji (mis. "😍"), atau null kalau pakai imageUrl
 * @param {string|null} imageUrl - URL gambar stiker custom dari public/images/stiker/, atau null kalau pakai emoji
 */
async function addSticker(emoji, imageUrl = null) {
    // ── BATAS MAKSIMAL STIKER ──
    if (stickers.length >= MAX_STICKERS) {
        alert(`Maksimal ${MAX_STICKERS} stiker per foto ya! Hapus salah satu dulu kalau mau nambah lagi.`);
        return;
    }

    // ── CEGAH DOBEL TIDAK SENGAJA ──
    // Kalau user klik cepat 2x tombol stiker yang SAMA dalam waktu singkat
    // (<600ms), anggap itu klik gak sengaja/dobel -- jangan nambah stiker
    // baru, cukup sorot (select) stiker yang sudah ada biar gak numpuk.
    const now = Date.now();
    const key = emoji || imageUrl;
    if (window._lastStickerAddKey === key && (now - (window._lastStickerAddTime || 0)) < 600) {
        const existing = stickers.find(s => (s.emoji || s.imageUrl) === key);
        if (existing) selectSticker(existing.id);
        return;
    }
    window._lastStickerAddKey = key;
    window._lastStickerAddTime = now;

    // Preload gambar dulu (emoji Apple-style atau stiker custom) SEBELUM
    // ditambahkan ke state, supaya pas dirender pertama kali gambarnya
    // udah siap (gak kedip/kosong sesaat).
    if (emoji) {
        await preloadEmojiImage(emoji);
    } else if (imageUrl) {
        await preloadStickerImage(imageUrl);
    }

    const id = ++stickerIdCounter;
    stickers.push({
        id,
        emoji: emoji || null,
        imageUrl: imageUrl || null,
        leftPercent: 40 + Math.random() * 20,  // muncul di sekitar tengah, sedikit acak biar gak numpuk persis
        topPercent: 30 + Math.random() * 15,
        fontSizePx: 48,
        rotateDeg: (Math.random() * 30 - 15), // sedikit miring acak biar playful, kayak contoh BeautyPlus
    });
    renderStickerLayer();
    selectSticker(id);
    renderCanvas();
}

function preloadStickerImage(url) {
    if (stickerImageCache[url]) return Promise.resolve(stickerImageCache[url]);
    return new Promise((resolve) => {
        const img = new Image();
        img.crossOrigin = 'anonymous';
        img.onload = () => { stickerImageCache[url] = img; resolve(img); };
        img.onerror = () => resolve(null);
        img.src = url;
    });
}

function renderStickerLayer() {
    if (!stickerLayer) return;

    // Update label counter "x/10"
    const countLabel = document.getElementById('sticker-count-label');
    if (countLabel) countLabel.textContent = `${stickers.length}/${MAX_STICKERS}`;

    // Samakan ukuran fisik sticker-layer dengan AREA TOTAL yang benar
    // (lihat getStickerCanvasArea), bukan cuma ngikut camera-frame-container
    // yang pendek. position:absolute + inset:0 by default ngikut parent,
    // jadi kita override manual pakai height fix dalam px.
    const area = getStickerCanvasArea();
    const container = document.querySelector('.camera-frame-container');
    const containerRect = container.getBoundingClientRect();
    // Tinggi sticker-layer relatif terhadap tinggi container (dalam px),
    // supaya posisi % stiker konsisten dipetakan ke area yang benar.
    stickerLayer.style.height = (area.height) + 'px';
    stickerLayer.style.width = '100%';

    stickerLayer.innerHTML = '';

    stickers.forEach(st => {
        const el = document.createElement('div');
        el.className = 'sticker-item' + (st.id === selectedStickerId ? ' selected' : '');
        el.dataset.id = st.id;
        el.style.left = st.leftPercent + '%';
        el.style.top = st.topPercent + '%';
        el.style.width = st.fontSizePx + 'px';
        el.style.height = st.fontSizePx + 'px';
        el.style.transform = `translate(-50%, -50%) rotate(${st.rotateDeg}deg)`;

        // Gambar stiker: emoji Apple-style (PNG dari CDN) atau stiker custom
        // (PNG dari public/images/stiker/) -- keduanya dirender sebagai <img>
        // biar tampilannya KONSISTEN di semua device/browser, gak gantung
        // font emoji bawaan OS yang beda-beda gayanya.
        const img = document.createElement('img');
        img.src = st.emoji ? emojiToApplePngUrl(st.emoji) : st.imageUrl;
        img.draggable = false;
        img.style.width = '100%';
        img.style.height = '100%';
        img.style.objectFit = 'contain';
        img.style.pointerEvents = 'none'; // biar drag tetap kebaca di parent .sticker-item
        el.appendChild(img);

        // ── Tombol hapus kecil di pojok kanan-atas stiker ──
        // FIX: tombol ini HARUS stop propagation di tahap "pointerdown",
        // bukan cuma di "click". Kalau enggak, pointerdown bubble duluan
        // ke .sticker-item (listener drag di bawah), yang langsung manggil
        // selectSticker() -> renderStickerLayer() -> innerHTML = ''.
        // Itu MENGHANCURKAN elemen delBtn ini sebelum event "click"-nya
        // sempat nyampe, jadi onclick gak pernah kepanggil. Makanya
        // tombol X kelihatan gak ngefek pas diklik.
        const delBtn = document.createElement('div');
        delBtn.className = 'sticker-delete-btn';
        delBtn.textContent = '✕';
        delBtn.addEventListener('pointerdown', (e) => {
            e.stopPropagation();
            e.preventDefault();
        });
        delBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            removeSticker(st.id);
        });
        el.appendChild(delBtn);

        // Drag mulai (mouse & touch)
        el.addEventListener('pointerdown', (e) => startStickerDrag(e, st.id));
        // Scroll wheel buat resize (desktop)
        el.addEventListener('wheel', (e) => resizeStickerByWheel(e, st.id), { passive: false });
        // Klik buat select (kalau bukan hasil drag)
        el.addEventListener('click', (e) => {
            e.stopPropagation();
            selectSticker(st.id);
        });

        stickerLayer.appendChild(el);
    });
}

function selectSticker(id) {
    selectedStickerId = id;
    renderStickerLayer();
}

function deselectAllStickers() {
    if (selectedStickerId !== null) {
        selectedStickerId = null;
        renderStickerLayer();
    }
}

function removeSticker(id) {
    stickers = stickers.filter(s => s.id !== id);
    if (selectedStickerId === id) selectedStickerId = null;
    renderStickerLayer();
    renderCanvas(); // hasil PNG final ikut update (stiker dirender ulang ke canvas, lihat renderCanvas())
}

function startStickerDrag(e, id) {
    e.preventDefault();
    e.stopPropagation();
    selectSticker(id);

    const area = getStickerCanvasArea(); // area total: kamera + seluruh panjang foto
    const st = stickers.find(s => s.id === id);
    if (!st) return;

    activeDrag = {
        id,
        area,
        startClientX: e.clientX,
        startClientY: e.clientY,
        startLeftPercent: st.leftPercent,
        startTopPercent: st.topPercent,
    };

    window.addEventListener('pointermove', onStickerDragMove);
    window.addEventListener('pointerup', onStickerDragEnd);
}

function onStickerDragMove(e) {
    if (!activeDrag) return;
    const st = stickers.find(s => s.id === activeDrag.id);
    if (!st) return;

    const dxPx = e.clientX - activeDrag.startClientX;
    const dyPx = e.clientY - activeDrag.startClientY;

    // Konversi delta pixel ke delta persen relatif terhadap AREA TOTAL
    // yang benar (kamera + seluruh panjang foto), bukan cuma container
    // pendek. Ini yang bikin stiker bisa di-drag bebas ke mana saja --
    // termasuk jauh ke bawah mengikuti panjang foto asli (strip 4, grid
    // 3x3, dll), bukan cuma terpaku di sekitar ukuran kisi/grid foto.
    const dxPercent = (dxPx / activeDrag.area.width) * 100;
    const dyPercent = (dyPx / activeDrag.area.height) * 100;

    // Batas longgar (-15% sampai 115%) -- cukup buat nongol keluar
    // pinggir/atas/bawah area total, tapi gak sampai hilang dari jangkauan.
    st.leftPercent = Math.max(-15, Math.min(115, activeDrag.startLeftPercent + dxPercent));
    st.topPercent  = Math.max(-15, Math.min(115, activeDrag.startTopPercent + dyPercent));

    renderStickerLayer();
}

function onStickerDragEnd() {
    if (activeDrag) {
        const id = activeDrag.id;
        activeDrag = null;
        renderCanvas(); // commit posisi akhir ke hasil PNG
    }
    window.removeEventListener('pointermove', onStickerDragMove);
    window.removeEventListener('pointerup', onStickerDragEnd);
}

function resizeStickerByWheel(e, id) {
    e.preventDefault();
    const st = stickers.find(s => s.id === id);
    if (!st) return;
    selectSticker(id);

    const delta = e.deltaY < 0 ? 4 : -4; // scroll ke atas = membesar, ke bawah = mengecil
    st.fontSizePx = Math.max(16, Math.min(160, st.fontSizePx + delta));
    renderStickerLayer();
    renderCanvas();
}

// Klik area kosong (foto/badan kamera, di luar stiker) -> deselect,
// biar tombol hapus hilang. Listener dipasang di camera-img dan canvas
// (bukan di sticker-layer) karena sticker-layer punya pointer-events:none
// di kontainernya sendiri -- klik di area kosong otomatis "tembus" ke
// elemen-elemen ini.
document.addEventListener('DOMContentLoaded', () => {
    const cameraImg = document.querySelector('.camera-img');
    const previewCanvasEl = document.getElementById('preview-canvas');
    [cameraImg, previewCanvasEl].forEach(el => {
        if (el) el.addEventListener('click', () => deselectAllStickers());
    });
});

async function renderCanvas() {
    if (isRendering) { renderQueued = true; return; }
    isRendering = true;

    try {
        const canvas = document.getElementById('preview-canvas');
        if (!canvas) return;
        const ctx = canvas.getContext('2d');

        if (!photos || photos.length === 0) return;

        const firstImg = await loadImage(photos[0]);
        const conf = gridConfig[layoutType] || { c: 1, r: 4 };

        // Margin diperbesar dari sebelumnya (60/60) supaya ada "ruang ekstra"
        // di sekeliling foto khusus buat nampung stiker yang nongol keluar
        // dari batas foto (kayak contoh referensi BeautyPlus -- mahkota,
        // label, dll yang ditaruh di luar kotak foto tapi masih di hasil PNG).
        // Foto itu sendiri ukurannya TIDAK berubah, cuma digeser ke tengah
        // canvas yang sekarang lebih luas.
        // Margin SAMPING dikecilkan lagi (dari 130 -> 50) karena border kuning
        // kiri-kanan yang terlalu lebar bikin proporsi foto kelihatan aneh.
        // FIX: marginTop disamain persis dengan marginSide (sebelumnya 130,
        // jauh lebih gede dari marginSide=50, makanya border atas keliatan
        // tebal sebelah). Kalau nanti perlu ruang ekstra di atas buat stiker
        // gede (mis. mahkota), tinggal naikin angkanya manual lagi.
        const marginSide = 50;
        const marginTop = marginSide;
        const marginBottom = 280;
        const gap = 30;

        const canvasWidth = 1000;
        const drawW = (canvasWidth - (marginSide * 2) - (gap * (conf.c - 1))) / conf.c;
        const drawH = drawW * (firstImg.height / firstImg.width);

        const totalPhotosHeight = (conf.r * drawH) + ((conf.r - 1) * gap);
        const canvasHeight = marginTop + totalPhotosHeight + marginBottom;

        canvas.width = canvasWidth;
        canvas.height = canvasHeight;

        // 1. Background Solid
        ctx.fillStyle = currentBgColor;
        ctx.fillRect(0, 0, canvas.width, canvas.height);

        // 2. Frame sebagai base (DI BAWAH foto)
        if (currentFrameImgUrl && currentFrameImgUrl !== 'null') {
            try {
                const frame = await loadImage(currentFrameImgUrl);
                ctx.drawImage(frame, 0, 0, canvas.width, canvas.height);
            } catch (err) {
                console.error('Gagal load frame:', err);
            }
        }

        // 3. Render Foto (DI ATAS frame)
        for (let i = 0; i < photos.length; i++) {
            if (i >= (conf.c * conf.r)) break;
            try {
                const img = await loadImage(photos[i]);
                const x = marginSide + (i % conf.c) * (drawW + gap);
                const y = marginTop + Math.floor(i / conf.c) * (drawH + gap);
                ctx.save();
                ctx.beginPath();
                ctx.rect(x, y, drawW, drawH);
                ctx.clip();
                ctx.drawImage(img, x, y, drawW, drawH);
                ctx.restore();
            } catch (err) {
                console.error(err);
            }
        }

        // 4. Render Teks (PALING ATAS)
        if (customText.trim() !== '') {
            ctx.save();
            const fontSize = Math.floor(canvasWidth * 0.06);
            ctx.font = `${fontSize}px "${customTextFont}"`;
            ctx.fillStyle = customTextColor;
            ctx.textAlign = 'center';
            ctx.textBaseline = 'middle';
            ctx.fillText(customText, canvasWidth / 2, marginTop + totalPhotosHeight + (marginBottom / 2));
            ctx.restore();
        }

        // 5. Render Stiker (paling atas dari semuanya, termasuk yang nongol
        //    keluar dari batas foto -- canvas tetap bisa gambar di luar
        //    area "foto" selama masih di dalam batas kanvas itu sendiri)
        //
        // Posisi stiker disimpan dalam PERSEN relatif terhadap AREA TOTAL
        // layar (kamera + seluruh panjang foto -- lihat getStickerCanvasArea()),
        // BUKAN cuma camera-frame-container yang pendek. Untuk memetakan ke
        // kanvas final, kita perlu tahu di mana posisi photo-slot (dalam px
        // layar) berada di DALAM area total itu, baru hitung posisi relatif
        // stiker terhadap photo-slot tsb, baru dikonversi ke pixel kanvas.
        if (stickers.length > 0) {
            const area = getStickerCanvasArea();
            const photoSlotElement = document.querySelector('.photo-slot');
            const photoSlotRect = photoSlotElement.getBoundingClientRect();

            // Posisi & ukuran photo-slot dalam PERSEN terhadap area total
            // (dihitung langsung dari posisi layar asli, bukan angka statis,
            // supaya selalu akurat walau ukuran foto berubah-ubah sesuai grid)
            const photoSlotLeftPctOfArea   = ((photoSlotRect.left - area.left) / area.width) * 100;
            const photoSlotTopPctOfArea    = ((photoSlotRect.top - area.top) / area.height) * 100;
            const photoSlotWidthPctOfArea  = (photoSlotRect.width / area.width) * 100;
            const photoSlotHeightPctOfArea = (photoSlotRect.height / area.height) * 100;

            stickers.forEach(st => {
                // Posisi stiker (% area total) -> posisi relatif terhadap photo-slot (0-1)
                const relX = (st.leftPercent - photoSlotLeftPctOfArea) / photoSlotWidthPctOfArea;
                const relY = (st.topPercent - photoSlotTopPctOfArea) / photoSlotHeightPctOfArea;

                // Posisi relatif (0-1) -> koordinat pixel canvas
                const px = relX * canvas.width;
                const py = relY * canvas.height;

                // Skala ukuran: stiker di-set dalam px terhadap lebar layar asli,
                // discalakan proporsional ke lebar kanvas internal (1000px)
                const scaleFactor = canvas.width / (photoSlotRect.width || 400);
                const scaledFontSize = st.fontSizePx * scaleFactor;

                ctx.save();
                ctx.translate(px, py);
                ctx.rotate(st.rotateDeg * Math.PI / 180);

                if (st.imageUrl) {
                    // Stiker custom (PNG dari public/images/stiker/)
                    if (stickerImageCache[st.imageUrl]) {
                        const img = stickerImageCache[st.imageUrl];
                        const h = scaledFontSize;
                        const w = h * (img.width / img.height);
                        ctx.drawImage(img, -w / 2, -h / 2, w, h);
                    }
                } else {
                    // Stiker emoji (gambar PNG Apple-style, lihat stickerEmojiImageCache)
                    const cachedEmojiImg = stickerEmojiImageCache[st.emoji];
                    if (cachedEmojiImg) {
                        const h = scaledFontSize;
                        const w = h; // emoji selalu persegi
                        ctx.drawImage(cachedEmojiImg, -w / 2, -h / 2, w, h);
                    }
                }

                ctx.restore();
            });
        }

        // --- INI KUNCI FIX SCACER-NYA BIAR GAK MEPET BAWAH ---
        const spacer = document.getElementById('scroll-spacer');
        if (spacer) {
            // Ditambah statik 350px supaya apa pun yang terjadi, bawahnya lega pol
            spacer.style.height = (canvas.offsetHeight + 350) + 'px';
        }
    } finally {
        isRendering = false;
        if (renderQueued) {
            renderQueued = false;
            renderCanvas();
        }
    }
}

async function downloadResult() {
    playPixfinRain();
    const link = document.createElement('a');
    link.download = `Pixfin-${Date.now()}.png`;
    link.href = document.getElementById('preview-canvas').toDataURL('image/png', 1.0);
    link.click();
}

function playPixfinRain() {
    const TOTAL_ITEMS = 30; 
    const container = document.createElement('div');
    container.id = 'download-rain-container';
    document.body.appendChild(container);

    for (let i = 0; i < TOTAL_ITEMS; i++) {
        const img = document.createElement('img');
        img.src = "{{ asset('images/pixfin.png') }}";
        img.className = 'rain-item';

        const leftPos = Math.random() * 95; 
        const size = 70 + Math.random() * 50; 
        const duration = 2.2 + Math.random() * 1.6; 
        const delay = Math.random() * 0.6; 
        const spin = (Math.random() > 0.5 ? 1 : -1) * (90 + Math.random() * 180); 

        img.style.left = leftPos + 'vw';
        img.style.width = size + 'px';
        img.style.animationDuration = duration + 's';
        img.style.animationDelay = delay + 's';
        img.style.setProperty('--spin-amount', spin + 'deg');

        container.appendChild(img);
    }

    setTimeout(() => { container.remove(); }, 4600); 
}

function loadImage(src) {
    if (imageCache[src]) return Promise.resolve(imageCache[src]);
    return new Promise((res, rej) => {
        const img = new Image();
        img.crossOrigin = "anonymous";
        img.onload = () => { imageCache[src] = img; res(img); };
        img.onerror = rej;
        img.src = src;
    });
}
</script>
{{-- PANGGIL FOOTER DI SINI --}}
@include('pixfin.footer')
@endsection