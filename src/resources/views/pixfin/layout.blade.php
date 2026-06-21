<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pixfin — @yield('title', 'Photobox Kekinian')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;600;700;800&family=DM+Sans:wght@400;500&display=swap" rel="stylesheet">
    <style>
        :root {
            --pink:    #F72585;
            --purple:  #7B2FBE;
            --violet:  #3A0CA3;
            --cyan:    #4CC9F0;
            --dark:    #0A0A14;
            --glass:   rgba(255,255,255,0.05);
            --border:  rgba(255,255,255,0.10);
        }
        * { box-sizing: border-box; }
        body {
            background-color: var(--dark);
            background-image:
                radial-gradient(ellipse 80% 60% at 20% -10%, rgba(123,47,190,0.35) 0%, transparent 60%),
                radial-gradient(ellipse 60% 50% at 80% 110%, rgba(247,37,133,0.25) 0%, transparent 60%);
            min-height: 100vh;
            font-family: 'DM Sans', sans-serif;
            color: #fff;
        }
        h1, h2, h3, .font-display { font-family: 'Space Grotesk', sans-serif; }

        /* ── Glassmorphism card ── */
        .glass {
            background: var(--glass);
            border: 1px solid var(--border);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
        }

        /* ── Gradient text ── */
        .grad-text {
            background: linear-gradient(135deg, var(--pink), var(--cyan));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* ── Neon glow button ── */
        .btn-neon {
            background: linear-gradient(135deg, var(--pink), var(--purple));
            box-shadow: 0 0 24px rgba(247,37,133,0.45), 0 0 60px rgba(247,37,133,0.15);
            transition: transform .15s, box-shadow .15s;
        }
        .btn-neon:hover  { transform: translateY(-2px) scale(1.02); box-shadow: 0 0 36px rgba(247,37,133,0.65), 0 0 80px rgba(247,37,133,0.2); }
        .btn-neon:active { transform: scale(0.97); }
        .btn-neon:disabled { opacity: .45; pointer-events: none; }

        .btn-outline {
            border: 1.5px solid var(--border);
            transition: border-color .15s, background .15s;
        }
        .btn-outline:hover { border-color: var(--pink); background: rgba(247,37,133,0.08); }

        /* ── Step progress bar ── */
        .step-bar { display: flex; gap: 8px; align-items: center; }
        .step-bar .step {
            height: 4px; border-radius: 99px;
            background: rgba(255,255,255,0.12);
            flex: 1; transition: background .4s, width .4s;
        }
        .step-bar .step.done  { background: linear-gradient(90deg, var(--pink), var(--purple)); }
        .step-bar .step.active { background: linear-gradient(90deg, var(--pink), var(--cyan)); box-shadow: 0 0 10px var(--pink); }

        /* ── Scrollbar hide ── */
        .no-scroll::-webkit-scrollbar { display:none; }
        .no-scroll { -ms-overflow-style:none; scrollbar-width:none; }

        /* ── Selection card active ── */
        .sel-card { border: 2px solid var(--border); transition: border-color .15s, box-shadow .15s; cursor: pointer; }
        .sel-card:hover  { border-color: rgba(247,37,133,0.5); }
        .sel-card.active { border-color: var(--pink); box-shadow: 0 0 20px rgba(247,37,133,0.3); }

        /* ── Filter chip ── */
        .filter-chip { cursor:pointer; transition: all .2s; border:2px solid transparent; }
        .filter-chip:hover  { border-color: rgba(76,201,240,0.5); }
        .filter-chip.active { border-color: var(--cyan); box-shadow: 0 0 16px rgba(76,201,240,0.3); }
    </style>
</head>
<body class="flex flex-col min-h-screen">

    {{-- ── TOP NAV ── --}}
    <header class="flex items-center justify-between px-6 py-4 border-b border-white/5">
        <a href="{{ route('pixfin.home') }}" class="font-display font-extrabold text-2xl tracking-widest grad-text">PIXFIN</a>

       {{-- Step progress --}}
       @isset($step)
       <div class="flex items-center gap-3 flex-1 max-w-xs mx-auto">
           <div class="step-bar w-full">
               <div class="step {{ $step >= 1 ? ($step > 1 ? 'done' : 'active') : '' }}"></div>
               <div class="step {{ $step >= 2 ? ($step > 2 ? 'done' : 'active') : '' }}"></div>
               <div class="step {{ $step >= 3 ? 'active' : '' }}"></div>
           </div>
       </div>
       <span class="text-xs text-white/30 font-display font-semibold tracking-wider">{{ $step }}/3</span>
       @endisset
    </header>

    {{-- ── MAIN ── --}}
    <main class="flex-1 flex flex-col">
        @yield('content')
    </main>

</body>
</html>