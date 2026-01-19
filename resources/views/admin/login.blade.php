<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>COMMAND CENTER | AUTH</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700;900&display=swap');

        body {
            background: #000;
            color: #0ff;
            font-family: 'Orbitron', sans-serif;
            overflow: hidden;
        }

        .grid-bg {
            background-image: linear-gradient(rgba(0, 255, 255, 0.1) 1px, transparent 1px), linear-gradient(90deg, rgba(0, 255, 255, 0.1) 1px, transparent 1px);
            background-size: 30px 30px;
            position: fixed;
            inset: 0;
            z-index: -1;
        }

        .scan-line {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: rgba(0, 255, 255, 0.5);
            opacity: 0.5;
            animation: scan 3s linear infinite;
            box-shadow: 0 0 10px #0ff;
        }

        @keyframes scan {
            0% {
                top: -10%;
            }

            100% {
                top: 110%;
            }
        }
    </style>
</head>

<body class="flex items-center justify-center h-screen">
    <div class="grid-bg"></div>
    <div class="scan-line"></div>

    <div class="w-full max-w-md p-8 border border-cyan-500 bg-black/80 shadow-[0_0_50px_rgba(0,255,255,0.2)]">
        <h1 class="text-3xl text-center mb-8 font-black tracking-widest text-cyan-400">/// COMMAND CENTER</h1>

        @if(session('error'))
        <div class="mb-6 p-4 border border-red-500 bg-red-900/20 text-red-500 text-center uppercase text-sm font-bold animate-pulse">
            {{ session('error') }}
        </div>
        @endif

        <form action="/command-center/login" method="POST">
            @csrf
            <div class="mb-6">
                <label class="block text-xs mb-2 tracking-[0.2em] text-cyan-600">SECURITY CODE</label>
                <input type="password" name="code" class="w-full bg-black border border-gray-700 text-center text-2xl text-cyan-400 p-4 focus:border-cyan-400 outline-none uppercase tracking-widest" placeholder="••••••••" autofocus>
            </div>
            <button class="w-full bg-cyan-900/30 border border-cyan-500 text-cyan-400 py-4 hover:bg-cyan-500 hover:text-black transition font-bold tracking-widest uppercase">
                AUTHENTICATE
            </button>
        </form>
    </div>
</body>

</html>