<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pixfin - Welcome</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@800&display=swap" rel="stylesheet">
    <style>
        .bg-cover-full {
            background-image: url('{{ asset("images/bg-welcome.jpg") }}');
            background-size: cover;
            background-position: center;
        }
        .liquid-glass-btn {
            position: relative; display: inline-flex; justify-content: center; align-items: center;
            padding: 16px 64px; font-family: 'Space Grotesk', sans-serif; font-size: 1.5rem; font-weight: 800;
            color: #ffffff; text-transform: uppercase; letter-spacing: 4px; text-decoration: none;
            background: rgba(255, 255, 255, 0.15); border-radius: 50px;
            border: 1px solid rgba(255, 255, 255, 0.4); border-right: 1px solid rgba(255, 255, 255, 0.2); border-bottom: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 25px 45px rgba(0, 0, 0, 0.2); backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px);
            transition: all 0.4s ease; overflow: hidden; z-index: 1;
        }
        .liquid-glass-btn::before {
            content: ''; position: absolute; top: 0; left: -100%; width: 50%; height: 100%;
            background: linear-gradient(to right, rgba(255,255,255,0), rgba(255,255,255,0.4), rgba(255,255,255,0));
            transform: skewX(-25deg); transition: all 0.6s ease; z-index: -1;
        }
        .liquid-glass-btn:hover {
            background: rgba(255, 255, 255, 0.25); transform: translateY(-5px);
            box-shadow: 0 30px 50px rgba(0, 0, 0, 0.4), 0 0 20px rgba(255,255,255,0.2); border-color: rgba(255, 255, 255, 0.6);
        }
        .liquid-glass-btn:hover::before { left: 200%; }
        .liquid-glass-btn:active { transform: translateY(2px); }
    </style>
</head>
<body class="bg-cover-full min-h-screen flex flex-col">
    
    {{-- Container utama untuk memposisikan tombol MULAI di atas footer --}}
    <div class="flex-1 flex flex-col items-center justify-end pb-24 md:pb-32">
        <a href="{{ route('pixfin.home') }}" class="liquid-glass-btn">MULAI</a>
    </div>

</body>
</html>