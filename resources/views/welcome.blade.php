<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Captain Thieu | Celestial Commander</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/animejs/3.2.1/anime.min.js"></script>
    <!-- iOS Modal -->
    <div id="ios-modal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/80 backdrop-blur-sm p-4">
        <div class="relative w-full max-w-[430px] h-[85vh] bg-black rounded-[40px] border-8 border-gray-800 shadow-2xl overflow-hidden ring-1 ring-gray-700 flex flex-col animate-pop-in">
            <!-- Dynamic Island / Notch Area -->
            <div class="absolute top-0 w-full h-12 bg-black/90 backdrop-blur-md z-20 flex justify-between items-center px-6 pt-2">
                <span class="text-white text-xs font-bold" id="ios-time">09:41</span>
                <div class="w-24 h-7 bg-black rounded-full absolute left-1/2 transform -translate-x-1/2 top-2"></div>
                <div class="flex gap-1">
                    <i class="fas fa-signal text-white text-xs"></i>
                    <i class="fas fa-wifi text-white text-xs"></i>
                    <i class="fas fa-battery-full text-white text-xs"></i>
                </div>
            </div>

            <!-- Browser Bar -->
            <div class="mt-12 bg-gray-900 border-b border-gray-800 px-4 py-2 flex items-center gap-2">
                <div class="flex-1 bg-gray-800 rounded-lg flex items-center px-3 py-1.5 gap-2">
                    <i class="fas fa-lock text-gray-500 text-xs"></i>
                    <span id="ios-url" class="text-gray-300 text-xs truncate">thieu-carrental.app</span>
                </div>
                <button onclick="closeIOSModal()" class="text-white hover:text-red-500 transition"><i class="fas fa-times"></i></button>
            </div>

            <!-- Content -->
            <iframe id="ios-iframe" src="" class="flex-1 w-full bg-white border-none"></iframe>

            <!-- Bottom Home Bar -->
            <div class="absolute bottom-1 w-full flex justify-center pb-2 pt-1 bg-gradient-to-t from-black/80 to-transparent pointer-events-none">
                <div class="w-32 h-1 bg-white/50 rounded-full"></div>
            </div>
        </div>
    </div>

    <style>
        @keyframes pop-in {
            0% {
                transform: scale(0.9);
                opacity: 0;
            }

            100% {
                transform: scale(1);
                opacity: 1;
            }
        }

        .animate-pop-in {
            animation: pop-in 0.3s cubic-bezier(0.18, 0.89, 0.32, 1.28) forwards;
        }
    </style>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/vanilla-tilt/1.7.0/vanilla-tilt.min.js"></script>
    <script>
        const bookingModal = document.getElementById('booking-modal');
        const iosModal = document.getElementById('ios-modal');
        const iosIframe = document.getElementById('ios-iframe');
        const iosUrl = document.getElementById('ios-url');


        function openIOSModal(url) {
            iosIframe.src = url;
            iosUrl.innerText = url.replace('https://', '').replace('/', '');
            document.getElementById('ios-time').innerText = new Date().toLocaleTimeString('en-US', {
                hour: '2-digit',
                minute: '2-digit',
                hour12: false
            });
            iosModal.classList.remove('hidden');
            playSound('click');
        }

        function closeIOSModal() {
            iosModal.classList.add('hidden');
            setTimeout(() => {
                iosIframe.src = '';
            }, 300);
            playSound('click');
        }
    </script>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700;900&family=Rajdhani:wght@300;500;600;700&display=swap');

        :root {
            --primary: #00f3ff;
            --secondary: #bc13fe;
            --bg: #050505;
        }

        body {
            font-family: 'Rajdhani', sans-serif;
            background-color: var(--bg);
            color: #e0e6ed;
            overflow-x: hidden;
        }

        h1,
        h2,
        h3,
        .sci-fi-font {
            font-family: 'Orbitron', sans-serif;
        }

        /* --- UTILS --- */
        .clip-path-polygon {
            clip-path: polygon(10% 0, 100% 0, 100% 70%, 90% 100%, 0 100%, 0 30%);
        }

        /* --- SPACE BACKGROUND --- */
        #space-canvas {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
        }

        /* --- PLANET AVATAR --- */
        .planet-container {
            position: relative;
            width: 320px;
            height: 320px;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .planet {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            overflow: hidden;
            position: relative;
            z-index: 2;
            box-shadow: inset -40px -20px 80px rgba(0, 0, 0, 0.8), 0 0 50px rgba(0, 243, 255, 0.4);
            animation: planetFloat 6s ease-in-out infinite;
        }

        .planet img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            animation: planetSpin 60s linear infinite;
        }

        .satellite-orbit {
            position: absolute;
            top: 50%;
            left: 50%;
            width: 450px;
            height: 450px;
            border: 1px dashed rgba(0, 243, 255, 0.2);
            border-radius: 50%;
            transform: translate(-50%, -50%) rotateX(70deg);
            z-index: 1;
            pointer-events: none;
        }

        .satellite {
            position: absolute;
            top: 0;
            left: 50%;
            width: 20px;
            height: 20px;
            background: var(--secondary);
            border-radius: 50%;
            box-shadow: 0 0 20px var(--secondary);
            animation: satelliteSpin 10s linear infinite;
            offset-path: path("M 225 0 A 225 225 0 1 1 224.9 0");
        }

        @keyframes planetFloat {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-20px);
            }
        }

        @keyframes planetSpin {
            0% {
                transform: scale(1.1) rotate(0deg);
            }

            100% {
                transform: scale(1.1) rotate(360deg);
            }
        }

        @keyframes satelliteSpin {
            0% {
                offset-distance: 0%;
                transform: scale(0.5);
                opacity: 0.5;
            }

            50% {
                offset-distance: 50%;
                transform: scale(1.2);
                opacity: 1;
                z-index: 3;
            }

            100% {
                offset-distance: 100%;
                transform: scale(0.5);
                opacity: 0.5;
            }
        }

        /* --- SOCIAL DOCK --- */
        .social-dock {
            position: fixed;
            left: 20px;
            top: 50%;
            transform: translateY(-50%);
            display: flex;
            flex-direction: column;
            gap: 15px;
            z-index: 50;
        }

        .social-btn {
            width: 50px;
            height: 50px;
            display: flex;
            justify-content: center;
            align-items: center;
            background: rgba(0, 20, 30, 0.8);
            border: 1px solid var(--primary);
            color: var(--primary);
            font-size: 1.2rem;
            clip-path: polygon(20% 0, 100% 0, 100% 80%, 80% 100%, 0 100%, 0 20%);
            transition: all 0.3s;
            text-decoration: none;
            position: relative;
        }

        .social-btn:hover {
            background: var(--primary);
            color: #000;
            transform: translateX(10px) scale(1.1);
            box-shadow: 0 0 20px var(--primary);
        }

        .social-btn::after {
            content: attr(data-tooltip);
            position: absolute;
            left: 70px;
            background: var(--secondary);
            color: white;
            padding: 5px 10px;
            font-size: 0.7rem;
            font-weight: bold;
            clip-path: polygon(10% 0, 100% 0, 100% 100%, 0 100%, 0 40%);
            opacity: 0;
            transition: 0.3s;
            pointer-events: none;
            white-space: nowrap;
        }

        .social-btn:hover::after {
            opacity: 1;
            left: 60px;
        }

        /* --- HUD & GLITCH --- */
        .hud-border {
            border: 1px solid rgba(0, 243, 255, 0.2);
            background: rgba(0, 243, 255, 0.02);
            position: relative;
            backdrop-filter: blur(5px);
        }

        .hud-border::before {
            content: '';
            position: absolute;
            top: -1px;
            left: -1px;
            width: 15px;
            height: 15px;
            border-top: 2px solid var(--primary);
            border-left: 2px solid var(--primary);
        }

        .hud-border::after {
            content: '';
            position: absolute;
            bottom: -1px;
            right: -1px;
            width: 15px;
            height: 15px;
            border-bottom: 2px solid var(--primary);
            border-right: 2px solid var(--primary);
        }

        .glitch {
            position: relative;
        }

        .glitch::before,
        .glitch::after {
            content: attr(data-text);
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            opacity: 0.8;
        }

        .glitch::before {
            color: #f0f;
            clip-path: polygon(0 0, 100% 0, 100% 45%, 0 45%);
            animation: glitch 3s infinite;
            transform: translate(-2px);
        }

        .glitch::after {
            color: #0ff;
            clip-path: polygon(0 55%, 100% 55%, 100% 100%, 0 100%);
            animation: glitch 2s infinite;
            transform: translate(2px);
        }

        @keyframes glitch {
            0% {
                transform: translate(0);
            }

            20% {
                transform: translate(-2px, 2px);
            }

            100% {
                transform: translate(0);
            }
        }

        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #000;
        }

        ::-webkit-scrollbar-thumb {
            background: var(--primary);
            border-radius: 4px;
        }



        /* --- UIVERSE UPGRADE: CYBERPUNK GLITCH BUTTON --- */
        .cyber-glitch-btn,
        .cyber-glitch-btn:after {
            width: 250px;
            height: 60px;
            line-height: 64px;
            font-size: 20px;
            font-family: 'Bebas Neue', sans-serif;
            background: linear-gradient(45deg, transparent 5%, #FF013C 5%);
            border: 0;
            color: #fff;
            letter-spacing: 3px;
            box-shadow: 6px 0px 0px #00E6F2;
            outline: transparent;
            position: relative;
            user-select: none;
            -webkit-user-select: none;
            touch-action: manipulation;
            cursor: pointer;
            overflow: hidden;
            display: inline-block;
            text-align: center;
            font-weight: bold;
        }

        .cyber-glitch-btn:after {
            --slice-0: inset(50% 50% 50% 50%);
            --slice-1: inset(80% -6px 0 0);
            --slice-2: inset(50% -6px 30% 0);
            --slice-3: inset(10% -6px 85% 0);
            --slice-4: inset(40% -6px 43% 0);
            --slice-5: inset(80% -6px 5% 0);

            content: 'ENGAGE WARP';
            display: block;
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(45deg, transparent 3%, #00E6F2 3%, #00E6F2 5%, #FF013C 5%);
            text-shadow: -3px -3px 0px #F8F005, 3px 3px 0px #00E6F2;
            clip-path: var(--slice-0);
        }

        .cyber-glitch-btn:hover:after {
            animation: 1s glitch;
            animation-timing-function: steps(2, end);
        }

        @keyframes glitch {
            0% {
                clip-path: var(--slice-1);
                transform: translate(-20px, -10px);
            }

            10% {
                clip-path: var(--slice-3);
                transform: translate(10px, 10px);
            }

            20% {
                clip-path: var(--slice-1);
                transform: translate(-10px, 10px);
            }

            30% {
                clip-path: var(--slice-3);
                transform: translate(0px, 5px);
            }

            40% {
                clip-path: var(--slice-2);
                transform: translate(-5px, 0px);
            }

            50% {
                clip-path: var(--slice-3);
                transform: translate(5px, 0px);
            }

            60% {
                clip-path: var(--slice-4);
                transform: translate(5px, 10px);
            }

            70% {
                clip-path: var(--slice-2);
                transform: translate(-10px, 10px);
            }

            80% {
                clip-path: var(--slice-5);
                transform: translate(20px, -10px);
            }

            90% {
                clip-path: var(--slice-1);
                transform: translate(-10px, 0px);
            }

            100% {
                clip-path: var(--slice-1);
                transform: translate(0);
            }
        }

        /* --- UIVERSE UPGRADE: NEON AUDIO SWITCH --- */
        .neon-checkbox {
            opacity: 0;
            position: absolute;
        }

        .neon-label {
            width: 50px;
            height: 26px;
            background-color: #111;
            display: flex;
            border-radius: 50px;
            align-items: center;
            justify-content: space-between;
            padding: 5px;
            position: relative;
            transform: scale(1.5);
            cursor: pointer;
            border: 1px solid #333;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.5);
        }

        .neon-ball {
            width: 20px;
            height: 20px;
            background-color: white;
            position: absolute;
            top: 2px;
            left: 2px;
            border-radius: 50%;
            transition: transform 0.2s linear;
            box-shadow: 0 0 5px rgba(255, 255, 255, 0.5);
        }

        /* Checkbox Checked */
        .neon-checkbox:checked+.neon-label .neon-ball {
            transform: translateX(24px);
            background-color: #00f3ff;
            box-shadow: 0 0 10px #00f3ff, 0 0 20px #00f3ff;
        }

        .neon-checkbox:checked+.neon-label {
            border-color: #00f3ff;
            box-shadow: 0 0 15px rgba(0, 243, 255, 0.3);
        }

        /* --- UIVERSE UPGRADE: HOLOGRAPHIC INPUT --- */
        .holo-input-group {
            position: relative;
        }

        .holo-input {
            width: 100%;
            padding: 10px 15px;
            background: rgba(0, 0, 0, 0.5);
            border: none;
            border-bottom: 2px solid rgba(0, 243, 255, 0.3);
            color: #00f3ff;
            font-family: 'Rajdhani', sans-serif;
            font-size: 1rem;
            outline: none;
            transition: all 0.3s ease;
        }

        .holo-input::placeholder {
            color: rgba(0, 243, 255, 0.5);
        }

        .holo-input:focus {
            background: rgba(0, 243, 255, 0.05);
            border-bottom-color: #00f3ff;
            box-shadow: 0 5px 15px rgba(0, 243, 255, 0.1);
            letter-spacing: 1px;
        }

        .holo-submit-btn {
            position: absolute;
            right: 0;
            top: 0;
            height: 100%;
            background: transparent;
            border: none;
            color: #00f3ff;
            padding: 0 15px;
            cursor: pointer;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 2px;
            transition: all 0.3s;
        }

        .holo-submit-btn:hover {
            color: #fff;
            text-shadow: 0 0 8px #00f3ff;
        }
    </style>
</head>

<body>

    <canvas id="space-canvas"></canvas>

    <div class="fixed top-6 right-6 z-50 flex items-center gap-3">
        <span id="sound-label" class="text-xs font-bold text-gray-500 tracking-widest">[ AUDIO ]</span>
        <input type="checkbox" id="sound-toggle" class="neon-checkbox" onclick="toggleSound()">
        <label for="sound-toggle" class="neon-label">
            <div class="neon-ball"></div>
        </label>
    </div>

    <div class="fixed left-6 top-1/2 -translate-y-1/2 z-50 hidden md:block">
        <div class="magnetic-dock">
            <a href="https://www.facebook.com/luong.thieu.161004" target="_blank" class="orbit-icon">
                <i class="fab fa-facebook-f"></i>
            </a>
            <a href="https://www.instagram.com/luong.thieu.161004/" target="_blank" class="orbit-icon">
                <i class="fab fa-instagram"></i>
            </a>
            <a href="https://zalo.me/0354053934" target="_blank" class="orbit-icon">
                <i class="fas fa-comment-dots"></i>
            </a>
            <a href="mailto:luongthieu.161004@gmail.com" class="orbit-icon">
                <i class="fas fa-envelope"></i>
            </a>
            <a href="https://github.com/khanhthieu1604-lab" target="_blank" class="orbit-icon">
                <i class="fab fa-github"></i>
            </a>
        </div>
    </div>

    <div id="intro-overlay" class="fixed inset-0 z-[9999] bg-black flex flex-col items-center justify-center">
        <h1 class="text-6xl md:text-9xl font-black text-white mb-2 tracking-tighter glitch" data-text="THIEU_OS">THIEU_OS</h1>
        <p class="text-cyan-500 font-mono text-sm tracking-[0.5em] mb-8">LOADING PLANETARY DATA...</p>
        <div class="w-64 h-1 bg-gray-900 overflow-hidden">
            <div id="load-bar" class="h-full bg-cyan-500 w-0"></div>
        </div>
        <button id="start-btn" onclick="enterSystem()" class="hidden cyber-glitch-btn mt-8">
            ENGAGE WARP
        </button>
    </div>

    <div id="main-interface" class="container mx-auto px-6 py-12 relative z-10 opacity-0 transition duration-1000">

        <header class="flex flex-col md:flex-row items-center justify-between mb-32 pt-20">
            <div class="md:w-6/12 order-2 md:order-1 text-center md:text-left relative">
                <!-- Decorative background elements -->
                <div class="hidden md:block absolute -top-20 -left-20 w-64 h-64 border-l border-t border-cyan-500/20 opacity-50"></div>
                <div class="hidden md:block absolute bottom-0 right-20 w-32 h-1 bg-gradient-to-r from-transparent to-cyan-500/50"></div>

                <div class="flex items-center justify-center md:justify-start gap-2 mb-4">
                    <span class="w-2 h-2 bg-red-500 rounded-full animate-ping"></span>
                    <div class="text-cyan-500 font-mono text-sm tracking-[0.3em] animate-pulse">TRANSMISSION ESTABLISHED</div>
                </div>

                <h1 class="text-6xl md:text-8xl font-black text-white mb-6 leading-none glitch" data-text="CAPTAIN THIEU">
                    CAPTAIN<br><span class="text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 to-blue-600">THIEU</span>
                </h1>

                <div class="p-6 bg-gray-900/40 border-l-4 border-cyan-500 backdrop-blur-sm mb-8 relative group hover:bg-gray-900/60 transition">
                    <div class="absolute top-0 right-0 p-1">
                        <i class="fas fa-quote-right text-gray-700 text-4xl opacity-20 group-hover:opacity-40 transition"></i>
                    </div>
                    <p class="text-gray-300 text-xl font-light leading-relaxed">
                        <span class="text-white font-bold tracking-wide">FULL-STACK WEB SOLUTION</span> <span class="text-cyan-500 mx-2">//</span> <span class="text-white font-bold tracking-wide">MOBILE APP COMMANDER</span>
                    </p>
                    <p class="text-gray-400 text-sm mt-2 font-mono">
                        > Combining <span class="text-cyan-400">Developer Logic</span> with <span class="text-purple-400">Content Creator Creativity</span>.
                    </p>
                </div>

                <div class="flex md:hidden justify-center gap-4 mb-6">
                    <a href="https://www.facebook.com/luong.thieu.161004" class="text-white text-2xl hover:text-cyan-400 transition"><i class="fab fa-facebook"></i></a>
                    <a href="https://zalo.me/0354053934" class="text-white text-2xl hover:text-blue-400 transition"><i class="fas fa-comment-dots"></i></a>
                    <a href="mailto:luongthieu.161004@gmail.com" class="text-white text-2xl hover:text-red-400 transition"><i class="fas fa-envelope"></i></a>
                </div>

                <div class="flex flex-wrap gap-4 justify-center md:justify-start">
                    <button onclick="openZaloModal(); playClick()" class="relative overflow-hidden bg-cyan-600 text-black font-bold px-8 py-4 hover:bg-white hover:text-cyan-900 transition clip-path-polygon tracking-widest group">
                        <span class="absolute inset-0 bg-white/20 translate-y-full group-hover:translate-y-0 transition duration-300"></span>
                        <span class="relative z-10"><i class="fas fa-signal mr-2"></i> ESTABLISH COMMS</span>
                    </button>
                    <a href="#mission-report" onclick="playClick()" class="relative overflow-hidden border border-gray-600 text-gray-300 font-bold px-8 py-4 hover:border-white hover:text-white transition clip-path-polygon tracking-widest group">
                        <span class="absolute inset-0 bg-white/10 translate-x-full group-hover:translate-x-0 transition duration-300"></span>
                        <span class="relative z-10"><i class="fas fa-file-alt mr-2"></i> ACCESS DOSSIER</span>
                    </a>
                </div>
            </div>

            <div class="md:w-6/12 flex justify-center order-1 md:order-2 mb-16 md:mb-0 relative">
                <!-- Holographic Avatar Container -->
                <div class="relative w-[350px] h-[350px] flex items-center justify-center">
                    <!-- Rotating Scanner Rings -->
                    <div class="absolute inset-0 border border-cyan-500/30 rounded-full animate-spin-slow-reverse" style="border-top-color: transparent; border-bottom-color: transparent;"></div>
                    <div class="absolute inset-4 border border-blue-500/30 rounded-full animate-spin-slow" style="border-left-color: transparent; border-right-color: transparent;"></div>

                    <!-- Scanner Line -->
                    <div class="absolute w-full h-1 bg-cyan-500/50 blur-md top-0 animate-scan-line z-20"></div>

                    <!-- Avatar Image with Hologram Effect -->
                    <div class="relative w-[280px] h-[280px] rounded-full overflow-hidden border-4 border-gray-800 shadow-[0_0_50px_rgba(0,243,255,0.3)] group cursor-pointer" onclick="toggleHologram(this)">
                        <div class="absolute inset-0 bg-cyan-900/20 z-10 mix-blend-overlay group-hover:bg-transparent transition duration-500"></div>
                        <div class="absolute inset-0 bg-[url('https://media.giphy.com/media/3o7aD2e1E06Gehj0PY/giphy.gif')] opacity-10 mix-blend-screen pointer-events-none z-10" style="background-size: cover;"></div> <!-- Static Noise Overlay -->
                        <img src="{{ asset('images/1.jpg') }}" alt="Captain Avatar" class="w-full h-full object-cover filter sepia-[0.5] hue-rotate-180 contrast-125 group-hover:filter-none transition duration-700 transform group-hover:scale-110">
                    </div>

                    <!-- Floating Data Tags -->
                    <div class="absolute -right-8 top-10 bg-black/80 border-l-2 border-cyan-500 pl-3 pr-2 py-1 text-[10px] font-mono text-cyan-400 backdrop-blur-sm shadow-lg animate-float-delay-1">
                        <div class="text-[8px] text-gray-500">IDENTITY_VERIFIED</div>
                        <div class="font-bold">CMDR. THIEU</div>
                    </div>
                    <div class="absolute -left-12 bottom-20 bg-black/80 border-r-2 border-purple-500 pr-3 pl-2 py-1 text-[10px] font-mono text-purple-400 backdrop-blur-sm shadow-lg animate-float-delay-2">
                        <div class="text-[8px] text-gray-500">ACCESS_LEVEL</div>
                        <div class="font-bold">ADMINISTRATOR</div>
                    </div>

                    <!-- Circular Progress HUD -->
                    <svg class="absolute top-0 left-0 w-full h-full pointer-events-none" viewBox="0 0 100 100">
                        <circle cx="50" cy="50" r="48" stroke="rgba(0,243,255,0.1)" stroke-width="0.5" fill="none" />
                        <circle cx="50" cy="50" r="38" stroke="rgba(0,243,255,0.1)" stroke-width="0.5" fill="none" stroke-dasharray="4 4" />
                    </svg>
                </div>
            </div>
        </header>

        <style>
            @keyframes scan-line {
                0% {
                    top: 0%;
                    opacity: 0;
                }

                10% {
                    opacity: 1;
                }

                90% {
                    opacity: 1;
                }

                100% {
                    top: 100%;
                    opacity: 0;
                }
            }

            .animate-scan-line {
                animation: scan-line 3s linear infinite;
            }

            .animate-spin-slow {
                animation: spin 15s linear infinite;
            }

            .animate-spin-slow-reverse {
                animation: spin 20s linear infinite reverse;
            }

            @keyframes spin {
                from {
                    transform: rotate(0deg);
                }

                to {
                    transform: rotate(360deg);
                }
            }

            @keyframes float {

                0%,
                100% {
                    transform: translateY(0);
                }

                50% {
                    transform: translateY(-5px);
                }
            }

            .animate-float-delay-1 {
                animation: float 4s ease-in-out infinite;
            }

            .animate-float-delay-2 {
                animation: float 5s ease-in-out infinite 0.5s;
            }
        </style>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-32" id="sec-stats">
            <div class="hud-border p-6 text-center hover:bg-cyan-900/10 transition">
                <h3 class="text-5xl font-bold text-white counter" data-target="57000">0</h3>
                <p class="text-cyan-500 text-sm tracking-widest mt-2 uppercase">Cộng Đồng (Followers)</p>
            </div>
            <div class="hud-border p-6 text-center hover:bg-purple-900/10 transition">
                <h3 class="text-5xl font-bold text-white counter" data-target="3">0</h3>
                <p class="text-purple-500 text-sm tracking-widest mt-2 uppercase">Năm Kinh Nghiệm</p>
            </div>
            <div class="hud-border p-6 text-center hover:bg-green-900/10 transition">
                <h3 class="text-5xl font-bold text-white counter" data-target="100">0</h3>
                <p class="text-green-500 text-sm tracking-widest mt-2 uppercase">% Độ Chính Xác</p>
            </div>
        </div>

        <div class="mb-32">
            <h2 class="text-3xl text-white mb-10 sci-fi-font flex items-center"><span class="w-10 h-1 bg-cyan-500 mr-4"></span>SERVICE DECK</h2>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                <!-- COL 1 -->
                <div class="glass-prism-card p-6 group" data-tilt>
                    <i class="fas fa-layer-group text-4xl text-cyan-500 mb-4 group-hover:scale-110 transition relative z-10"></i>
                    <h3 class="text-lg font-bold text-white mb-2 relative z-10">FULL-STACK WEB</h3>
                    <ul class="text-gray-400 text-xs space-y-1 relative z-10">
                        <li>> Laravel Core / PHP 8.2+</li>
                        <li>> Vue.js / React Integration</li>
                        <li>> Tailwind CSS Architecture</li>
                    </ul>
                </div>
                <!-- COL 2 -->
                <div class="glass-prism-card p-6 group" data-tilt>
                    <i class="fas fa-mobile-alt text-4xl text-purple-500 mb-4 group-hover:scale-110 transition relative z-10"></i>
                    <h3 class="text-lg font-bold text-white mb-2 relative z-10">MOBILE COMMAND</h3>
                    <ul class="text-gray-400 text-xs space-y-1 relative z-10">
                        <li>> React Native Cross-platform</li>
                        <li>> API Synchronization</li>
                        <li>> Offline-first Architecture</li>
                    </ul>
                </div>
                <!-- COL 3 -->
                <div class="glass-prism-card p-6 group" data-tilt>
                    <i class="fas fa-database text-4xl text-yellow-500 mb-4 group-hover:scale-110 transition relative z-10"></i>
                    <h3 class="text-lg font-bold text-white mb-2 relative z-10">DATA CORE</h3>
                    <ul class="text-gray-400 text-xs space-y-1 relative z-10">
                        <li>> MySQL / SQL Server / Redis</li>
                        <li>> Schema Optimization</li>
                        <li>> Massive Data Handling</li>
                    </ul>
                </div>
                <!-- COL 4 -->
                <div class="glass-prism-card p-6 group" data-tilt>
                    <i class="fas fa-server text-4xl text-green-500 mb-4 group-hover:scale-110 transition relative z-10"></i>
                    <h3 class="text-lg font-bold text-white mb-2 relative z-10">DEVOPS & CLOUD</h3>
                    <ul class="text-gray-400 text-xs space-y-1 relative z-10">
                        <li>> Docker Containerization</li>
                        <li>> CI/CD Pipelines</li>
                        <li>> AWS / VPS Deployment</li>
                    </ul>
                </div>
            </div>

            <!-- DB ARCHITECTURE DEEP DIVE -->
            <div class="mt-20">
                <h2 class="text-3xl text-white mb-10 sci-fi-font text-right flex items-center justify-end">DATABASE ARCHITECTURE <span class="w-10 h-1 bg-yellow-500 ml-4"></span></h2>
                <div class="bg-black/50 border border-gray-800 p-10 relative">
                    <div class="absolute top-0 left-0 bg-yellow-500 text-black text-xs font-bold px-3 py-1">SCHEMA VISUALIZATION</div>

                    <div class="flex flex-col md:flex-row items-center justify-center gap-10">
                        <!-- Visual Block 1 -->
                        <div class="text-center group">
                            <div class="w-32 h-32 border-2 border-dashed border-gray-600 rounded-full flex items-center justify-center mb-4 group-hover:border-cyan-500 group-hover:animate-spin-slow transition">
                                <i class="fas fa-project-diagram text-4xl text-gray-500 group-hover:text-cyan-400"></i>
                            </div>
                            <h4 class="text-white font-bold mb-1">NORMALIZATION</h4>
                            <p class="text-xs text-gray-500">3NF Standard to reduce redundancy.</p>
                        </div>

                        <div class="hidden md:block text-gray-700 text-2xl"><i class="fas fa-arrow-right"></i></div>

                        <!-- Visual Block 2 -->
                        <div class="text-center group">
                            <div class="w-32 h-32 border-2 border-dashed border-gray-600 rounded-full flex items-center justify-center mb-4 group-hover:border-purple-500 group-hover:animate-bounce transition">
                                <i class="fas fa-microchip text-4xl text-gray-500 group-hover:text-purple-400"></i>
                            </div>
                            <h4 class="text-white font-bold mb-1">INDEXING STRATEGY</h4>
                            <p class="text-xs text-gray-500">B-Tree indexes for < 50ms queries.</p>
                        </div>

                        <div class="hidden md:block text-gray-700 text-2xl"><i class="fas fa-arrow-right"></i></div>

                        <!-- Visual Block 3 -->
                        <div class="text-center group">
                            <div class="w-32 h-32 border-2 border-dashed border-gray-600 rounded-full flex items-center justify-center mb-4 group-hover:border-green-500 hover:scale-110 transition">
                                <i class="fas fa-shield-alt text-4xl text-gray-500 group-hover:text-green-400"></i>
                            </div>
                            <h4 class="text-white font-bold mb-1">ACID COMPLIANCE</h4>
                            <p class="text-xs text-gray-500">Transactions ensure data integrity.</p>
                        </div>
                    </div>

                    <!-- Code Snippet Decorative -->
                    <div class="mt-10 bg-gray-900 p-4 border-l-4 border-yellow-500 font-mono text-xs text-gray-400">
                        <span class="text-purple-400">CREATE TABLE</span> missions (<br>
                        &nbsp;&nbsp;id <span class="text-blue-400">BIGINT PRIMARY KEY</span>,<br>
                        &nbsp;&nbsp;status <span class="text-blue-400">VARCHAR(20) INDEX</span>,<br>
                        &nbsp;&nbsp;payload <span class="text-blue-400">JSON</span> -- Flexible NoSQL Capability<br>
                        ); <span class="text-gray-600">// Optimized for high-read/write</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="mb-32">
            <h2 class="text-3xl text-white mb-10 sci-fi-font flex items-center"><span class="w-10 h-1 bg-green-500 mr-4"></span>DEPLOYED MISSIONS</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Thiuu CarRental -->
                <div class="bg-gray-900 border border-gray-800 p-6 rounded-xl hover:border-green-500 transition group relative overflow-hidden">
                    <div class="absolute inset-0 bg-green-900/10 translate-y-full group-hover:translate-y-0 transition duration-500"></div>
                    <div class="flex justify-between items-start mb-6 relative z-10">
                        <div class="w-16 h-16 bg-blue-500 rounded-lg flex items-center justify-center text-3xl text-white font-bold shadow-lg">
                            <i class="fas fa-car-side"></i>
                        </div>
                        <span class="bg-green-900 text-green-400 text-xs font-bold px-3 py-1 rounded border border-green-500 animate-pulse">LIVE LINK</span>
                    </div>
                    <h3 class="text-2xl font-bold text-white mb-2 relative z-10">THIUU CARRENTAL</h3>
                    <p class="text-gray-400 mb-6 text-sm relative z-10">Smart Car Rental Platform. Real-time availability, secure booking flow, and admin dashboard.</p>
                    <button onclick="openIOSModal('https://4s64wwlc-8001.asse.devtunnels.ms/')" class="inline-block w-full text-center bg-green-600 text-black font-bold py-3 hover:bg-white hover:text-green-900 transition tracking-widest clip-path-polygon relative z-10">
                        LAUNCH APP <i class="fas fa-external-link-alt ml-2"></i>
                    </button>
                </div>

                <!-- Thieu OS Portfolio -->
                <div class="bg-gray-900 border border-gray-800 p-6 rounded-xl hover:border-cyan-500 transition group relative overflow-hidden">
                    <div class="absolute inset-0 bg-cyan-900/10 translate-y-full group-hover:translate-y-0 transition duration-500"></div>
                    <div class="flex justify-between items-start mb-6 relative z-10">
                        <div class="w-16 h-16 bg-cyan-900 rounded-lg flex items-center justify-center text-3xl text-cyan-400 font-bold shadow-lg border border-cyan-500">
                            <i class="fas fa-user-astronaut"></i>
                        </div>
                        <span class="bg-cyan-900 text-cyan-400 text-xs font-bold px-3 py-1 rounded border border-cyan-500">CURRENT</span>
                    </div>
                    <h3 class="text-2xl font-bold text-white mb-2 relative z-10">THIEU_OS PORTFOLIO</h3>
                    <p class="text-gray-400 mb-6 text-sm relative z-10">Next-gen personal branding platform with 3D visualization and AI-assistant integration.</p>
                    <button disabled class="inline-block w-full text-center bg-gray-700 text-gray-400 font-bold py-3 cursor-not-allowed tracking-widest clip-path-polygon relative z-10">
                        SYSTEM ACTIVE
                    </button>
                </div>
            </div>
        </div>

        <!-- COMMAND UTILITIES -->
        <div class="mb-32">
            <h2 class="text-3xl text-white mb-10 sci-fi-font flex items-center"><span class="w-10 h-1 bg-purple-500 mr-4"></span>COMMAND UTILITIES</h2>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                <!-- DOC FIXER -->
                <div class="glass-prism-card p-6 group relative overflow-hidden text-center">
                    <div class="absolute top-0 right-0 p-4 opacity-10"><i class="fas fa-file-word text-8xl text-blue-500 group-hover:scale-150 transition duration-700"></i></div>
                    <i class="fas fa-wrench text-5xl text-blue-500 mb-4 group-hover:rotate-12 transition duration-500 relative z-10"></i>
                    <h3 class="text-lg font-bold text-white mb-2 relative z-10">DOCX REPAIR</h3>
                    <p class="text-gray-400 mb-6 text-xs h-8 relative z-10">Fix legacy font encodings (TCVN3/VNI) & document structure.</p>
                    <button onclick="openIOSModal('/doc-fixer')" class="w-full bg-blue-600/10 border border-blue-500/50 text-blue-400 font-bold py-2 hover:bg-blue-500 hover:text-black transition clip-path-polygon text-xs">
                        OPEN TOOL
                    </button>
                </div>

                <!-- OCR -->
                <div class="glass-prism-card p-6 group relative overflow-hidden text-center">
                    <div class="absolute top-0 right-0 p-4 opacity-10"><i class="fas fa-eye text-8xl text-green-500 group-hover:scale-150 transition duration-700"></i></div>
                    <i class="fas fa-expand text-5xl text-green-500 mb-4 group-hover:scale-110 transition duration-500 relative z-10"></i>
                    <h3 class="text-lg font-bold text-white mb-2 relative z-10">OCR SCANNER</h3>
                    <p class="text-gray-400 mb-6 text-xs h-8 relative z-10">Extract editable text from images using AI vision.</p>
                    <button onclick="openIOSModal('/ocr')" class="w-full bg-green-600/10 border border-green-500/50 text-green-400 font-bold py-2 hover:bg-green-500 hover:text-black transition clip-path-polygon text-xs">
                        ACTIVATE
                    </button>
                </div>

                <!-- MUSIC -->
                <div class="glass-prism-card p-6 group relative overflow-hidden text-center">
                    <div class="absolute top-0 right-0 p-4 opacity-10"><i class="fas fa-music text-8xl text-purple-500 group-hover:scale-150 transition duration-700"></i></div>
                    <i class="fas fa-headphones text-5xl text-purple-500 mb-4 group-hover:animate-bounce transition duration-500 relative z-10"></i>
                    <h3 class="text-lg font-bold text-white mb-2 relative z-10">SONIC WAVE</h3>
                    <p class="text-gray-400 mb-6 text-xs h-8 relative z-10">Spotify integration & audio visualization interface.</p>
                    <button onclick="openIOSModal('/music')" class="w-full bg-purple-600/10 border border-purple-500/50 text-purple-400 font-bold py-2 hover:bg-purple-500 hover:text-black transition clip-path-polygon text-xs">
                        LISTEN
                    </button>
                </div>

                <!-- SOLAR -->
                <div class="glass-prism-card p-6 group relative overflow-hidden text-center">
                    <div class="absolute top-0 right-0 p-4 opacity-10"><i class="fas fa-globe text-8xl text-yellow-500 group-hover:scale-150 transition duration-700"></i></div>
                    <i class="fas fa-solar-panel text-5xl text-yellow-500 mb-4 group-hover:rotate-180 transition duration-700 relative z-10"></i>
                    <h3 class="text-lg font-bold text-white mb-2 relative z-10">SOLAR SYS</h3>
                    <p class="text-gray-400 mb-6 text-xs h-8 relative z-10">Interactive 3D planetary model simulation.</p>
                    <button onclick="openIOSModal('/solar')" class="w-full bg-yellow-600/10 border border-yellow-500/50 text-yellow-400 font-bold py-2 hover:bg-yellow-500 hover:text-black transition clip-path-polygon text-xs">
                        EXPLORE
                    </button>
                </div>
            </div>
        </div>

        <div id="mission-report" class="mb-32 relative">
            <div class="absolute -top-10 -left-10 text-[80px] font-black text-gray-800 opacity-20 -z-10 sci-fi-font hidden md:block">DEEP DIVE</div>
            <h2 class="text-3xl text-white mb-12 sci-fi-font border-b border-gray-800 pb-4 inline-block">MISSION REPORT</h2>

            <div class="bg-gray-900/50 border border-gray-700 p-8 rounded-xl relative overflow-hidden">
                <div class="absolute top-0 right-0 bg-red-600 text-white text-xs font-bold px-4 py-1" style="clip-path: polygon(10% 0, 100% 0, 100% 100%, 0 100%);">TOP SECRET</div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
                    <!-- MINI APP UI TRANSFORMATION -->
                    <div class="space-y-8">
                        <div class="bg-black/40 p-6 rounded-lg border border-red-900/30 relative">
                            <h3 class="text-red-400 font-bold mb-4 flex items-center text-lg"><i class="fas fa-times-circle mr-2"></i> MANUAL PROCESS</h3>
                            <div class="space-y-3 opacity-70">
                                <div class="flex items-center text-gray-500 text-sm"><span class="w-4 h-4 rounded-full border border-gray-600 mr-2"></span> Book via Phone Call</div>
                                <div class="flex items-center text-gray-500 text-sm"><span class="w-4 h-4 rounded-full border border-gray-600 mr-2"></span> Paper Contract</div>
                                <div class="flex items-center text-red-500 text-sm font-bold"><span class="w-4 h-4 rounded-full bg-red-500 mr-2 animate-pulse"></span> Double Booking Risk!</div>
                            </div>
                        </div>
                        <div class="text-center text-gray-600 rotate-90 md:rotate-0"><i class="fas fa-arrow-down md:fa-arrow-right text-2xl"></i></div>
                        <div class="bg-black/40 p-6 rounded-lg border border-green-900/30 relative">
                            <h3 class="text-green-400 font-bold mb-4 flex items-center text-lg"><i class="fas fa-check-circle mr-2"></i> MINI APP SOLUTION</h3>
                            <div class="space-y-3">
                                <div class="flex items-center text-gray-300 text-sm"><i class="fas fa-mobile-alt mr-2 text-cyan-500"></i> Instant Mobile Booking</div>
                                <div class="flex items-center text-gray-300 text-sm"><i class="fas fa-file-signature mr-2 text-cyan-500"></i> E-Contract & Payment</div>
                                <div class="flex items-center text-green-400 text-sm font-bold"><i class="fas fa-lock mr-2"></i> Real-time Locked Inventory</div>
                            </div>
                        </div>
                    </div>

                    <!-- PHONE MOCKUP -->
                    <div class="flex flex-col justify-center items-center">
                        <div class="relative w-[300px] h-[600px] bg-gray-900 rounded-[3rem] border-8 border-gray-800 shadow-2xl overflow-hidden ring-1 ring-gray-700">
                            <!-- NOTCH -->
                            <div class="absolute top-0 left-1/2 transform -translate-x-1/2 w-32 h-6 bg-black rounded-b-xl z-20"></div>

                            <!-- CONTENT -->
                            <div class="w-full h-full bg-gradient-to-b from-gray-800 to-black p-4 pt-10 flex flex-col items-center">
                                <div class="w-full flex justify-between items-center text-white mb-6 px-2">
                                    <i class="fas fa-bars"></i>
                                    <span class="font-bold tracking-widest text-xs">THIUU RENTAL</span>
                                    <i class="fas fa-user-circle"></i>
                                </div>

                                <!-- CAR CARD INSIDE PHONE -->
                                <div class="w-full bg-gray-800 rounded-xl overflow-hidden mb-4 shadow-lg group-mock cursor-pointer" onclick="openIOSModal('https://4s64wwlc-8001.asse.devtunnels.ms/')">
                                    <div class="h-32 bg-gray-700 relative">
                                        <img src="https://images.unsplash.com/photo-1549317661-bd32c8ce0db2?w=800&q=80" class="w-full h-full object-cover opacity-80 group-mock-hover:scale-110 transition">
                                        <div class="absolute bottom-2 left-2 bg-green-500 text-black text-[10px] font-bold px-2 py-0.5 rounded">AVAILABLE</div>
                                    </div>
                                    <div class="p-3">
                                        <div class="text-white font-bold text-sm">Tesla Model 3</div>
                                        <div class="text-gray-400 text-xs">$120 / day</div>
                                        <div class="mt-2 w-full bg-cyan-600 text-white text-xs font-bold py-1.5 rounded text-center">BOOK NOW</div>
                                    </div>
                                </div>

                                <div class="w-full bg-gray-800 rounded-xl overflow-hidden mb-4 shadow-lg opacity-50">
                                    <div class="h-32 bg-gray-700"></div>
                                    <div class="p-3 space-y-2">
                                        <div class="h-3 bg-gray-600 rounded w-2/3"></div>
                                        <div class="h-2 bg-gray-600 rounded w-1/3"></div>
                                    </div>
                                </div>
                            </div>

                            <!-- HOME BAR -->
                            <div class="absolute bottom-2 left-1/2 transform -translate-x-1/2 w-32 h-1 bg-gray-600 rounded-full"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="mb-32">
            <h2 class="text-3xl text-white mb-12 text-center sci-fi-font">OPERATION PROTOCOL</h2>
            <div class="flex flex-col md:flex-row justify-between items-center gap-4 relative">
                <div class="hidden md:block absolute top-1/2 left-0 w-full h-1 bg-gray-800 -z-10 transform -translate-y-1/2"></div>
                <div class="bg-gray-900 border border-cyan-500/50 p-6 w-full md:w-1/4 text-center hover:-translate-y-2 transition duration-300">
                    <div class="w-10 h-10 bg-cyan-900 text-cyan-400 rounded-full flex items-center justify-center mx-auto mb-4 font-bold border-2 border-cyan-500">1</div>
                    <h4 class="text-white font-bold mb-1">SIGNAL</h4>
                </div>
                <div class="bg-gray-900 border border-cyan-500/50 p-6 w-full md:w-1/4 text-center hover:-translate-y-2 transition duration-300">
                    <div class="w-10 h-10 bg-blue-900 text-blue-400 rounded-full flex items-center justify-center mx-auto mb-4 font-bold border-2 border-blue-500">2</div>
                    <h4 class="text-white font-bold mb-1">BLUEPRINT</h4>
                </div>
                <div class="bg-gray-900 border border-cyan-500/50 p-6 w-full md:w-1/4 text-center hover:-translate-y-2 transition duration-300">
                    <div class="w-10 h-10 bg-purple-900 text-purple-400 rounded-full flex items-center justify-center mx-auto mb-4 font-bold border-2 border-purple-500">3</div>
                    <h4 class="text-white font-bold mb-1">CODING</h4>
                </div>
                <div class="bg-gray-900 border border-cyan-500/50 p-6 w-full md:w-1/4 text-center hover:-translate-y-2 transition duration-300">
                    <div class="w-10 h-10 bg-green-900 text-green-400 rounded-full flex items-center justify-center mx-auto mb-4 font-bold border-2 border-green-500">4</div>
                    <h4 class="text-white font-bold mb-1">DEPLOY</h4>
                </div>
            </div>
        </div>

        <div id="booking-deck" class="mb-32">
            <h2 class="text-3xl text-white mb-12 text-center sci-fi-font"><span class="text-cyan-500">///</span> SECURE BOOKING CHANNEL</h2>
            <div class="max-w-4xl mx-auto bg-gray-900/50 border border-cyan-500/30 p-8 md:p-12 relative overflow-hidden group">
                <div class="absolute top-0 right-0 p-4 opacity-50"><i class="fas fa-lock text-6xl text-cyan-900"></i></div>
                <div class="absolute -bottom-10 -left-10 w-40 h-40 bg-cyan-500/10 rounded-full blur-3xl"></div>

                <form id="bookingForm" class="relative z-10 grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="space-y-6">
                        <div>
                            <label class="block text-cyan-400 text-xs font-bold mb-2 tracking-widest uppercase">Select Vehicle Class</label>
                            <div class="relative">
                                <select id="b_car_name" class="w-full bg-black/80 border border-gray-700 text-white p-4 focus:border-cyan-500 outline-none appearance-none cursor-pointer">
                                    <option value="VF9 - PRESIDENT">VF9 - PRESIDENT CLASS</option>
                                    <option value="LUX A2.0 - EXECUTIVE">LUX A2.0 - EXECUTIVE</option>
                                    <option value="VF8 - ECO SPORT">VF8 - ECO SPORT</option>
                                    <option value="SHUTTLE - TRANSPORTER">SHUTTLE - TRANSPORTER</option>
                                </select>
                                <div class="absolute right-4 top-4 text-cyan-500 pointer-events-none"><i class="fas fa-caret-down"></i></div>
                            </div>
                        </div>
                        <div>
                            <label class="block text-cyan-400 text-xs font-bold mb-2 tracking-widest uppercase">Secure Comms (Phone)</label>
                            <input type="tel" id="b_phone" placeholder="09xx..." class="w-full bg-black/80 border border-gray-700 text-white p-4 focus:border-cyan-500 outline-none placeholder-gray-600 font-mono">
                        </div>
                    </div>

                    <div class="flex flex-col justify-end">
                        <div class="bg-cyan-900/20 border border-cyan-900/50 p-4 mb-6 text-xs text-cyan-200/70 font-mono">
                            <p class="mb-2">> ENCRYPTION: AES-256</p>
                            <p class="mb-2">> STATUS: READY TO TRANSMIT</p>
                            <p>> WAITING FOR INPUT...</p>
                        </div>
                        <button type="button" onclick="submitBooking()" class="w-full bg-cyan-600 text-black font-black py-4 hover:bg-white hover:text-cyan-900 transition tracking-[0.2em] uppercase clip-path-polygon">
                            INITIATE BOOKING
                        </button>
                    </div>
                </form>
                <div id="booking-status" class="hidden mt-6 p-4 text-center font-bold"></div>
            </div>
        </div>

        <div class="mb-20 border border-green-900 bg-black/80 p-2 shadow-[0_0_30px_rgba(0,255,0,0.1)]">
            <div class="bg-green-900/20 px-4 py-2 flex justify-between items-center mb-2"><span class="text-green-500 text-xs">ROOT@THIEU_SERVER:~</span></div>
            <div class="font-mono text-sm h-40 overflow-y-auto p-4" id="footer-terminal" onclick="document.getElementById('cmd-input').focus()">
                <div class="text-gray-500">System online. Waiting for command...</div>
                <div id="cmd-output"></div>
                <div class="flex mt-2"><span class="text-green-500 mr-2">➜</span><input type="text" id="cmd-input" class="bg-transparent border-none outline-none text-green-400 flex-1 focus:ring-0" autocomplete="off"></div>
            </div>
        </div>

        <footer class="text-center py-10 border-t border-gray-800 text-gray-600 text-xs font-mono uppercase">
            &copy; 2026 Captain Lương Khánh Thiệu. All Systems Operational.
        </footer>
    </div>

    <div id="zaloModal" class="fixed inset-0 z-[100] hidden flex items-center justify-center">
        <div class="absolute inset-0 bg-black/90 backdrop-blur-md" onclick="closeZaloModal()"></div>
        <div class="relative bg-gray-900 border border-cyan-500 p-8 max-w-sm w-full text-center shadow-[0_0_50px_rgba(6,182,212,0.4)] transform scale-0 transition duration-300" id="zaloContent">
            <h3 class="text-2xl font-bold text-white mb-4 sci-fi-font">SECURE LINK</h3>
            <img src="{{ asset('images/QRzalo.jpg') }}" class="w-48 h-48 mx-auto border-2 border-dashed border-gray-700 p-2 mb-4">
            <p class="text-cyan-400 text-xl font-bold mb-6 font-mono tracking-widest">0354.053.934</p>
            <a href="https://zalo.me/0354053934" target="_blank" onclick="playClick()" class="block w-full py-3 bg-blue-600 text-white font-bold hover:bg-blue-500 transition">KẾT NỐI NGAY</a>
        </div>
    </div>

    <div id="demoModal" class="fixed inset-0 z-[200] hidden">
        <div class="absolute inset-0 bg-black/95 backdrop-blur-md" onclick="closeDemoModal()"></div>
        <div id="demoContent" class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 bg-gray-900 w-[95%] md:w-4/5 h-[85%] border-2 border-cyan-500 shadow-[0_0_60px_rgba(6,182,212,0.3)] flex flex-col scale-0 transition duration-300">
            <div class="bg-black p-4 flex justify-between items-center border-b border-gray-800">
                <h3 class="text-cyan-400 font-bold">LIVE ACCESS</h3><button onclick="closeDemoModal()" class="text-red-500 hover:text-white">X</button>
            </div>
            <div class="flex-1 bg-gray-900 p-8 text-center flex flex-col justify-center">
                <i class="fas fa-satellite-dish text-6xl text-gray-700 mb-6 animate-pulse"></i>
                <h2 class="text-2xl text-white mb-4">CHỌN CHẾ ĐỘ</h2>
                <div class="flex gap-4 justify-center">
                    <button onclick="searchCars(''); playClick()" class="px-6 py-3 border border-cyan-500 text-cyan-400 hover:bg-cyan-500 hover:text-black transition">MINI APP</button>
                    <a href="http://127.0.0.1:8001" onclick="openFullSitePopup(event, this.href); playClick(); return false;" class="px-6 py-3 bg-purple-600 text-white hover:bg-purple-500 transition">FULL WEBSITE</a>
                </div>
                <div id="miniAppResult" class="mt-8 w-full max-w-2xl mx-auto text-left hidden">
                    <input type="text" id="searchCarInput" placeholder="Nhập tên xe..." class="w-full bg-black border border-gray-700 text-white p-3 mb-4 focus:border-cyan-500 outline-none">
                    <div id="carResults" class="grid grid-cols-2 gap-4"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- AI COMM OFFICER -->
    <div id="ai-assistant" class="fixed bottom-6 right-6 z-[100] flex flex-col items-end">
        <!-- Chat Window -->
        <div id="ai-chat-window" class="mb-4 w-72 bg-gray-900/90 border border-cyan-500/50 backdrop-blur-md rounded-lg overflow-hidden shadow-[0_0_30px_rgba(6,182,212,0.2)] transform scale-0 origin-bottom-right transition-all duration-300">
            <div class="bg-cyan-900/40 p-3 border-b border-cyan-500/30 flex justify-between items-center">
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></span>
                    <span class="text-cyan-400 font-bold text-xs tracking-widest">AI COMM OFFICER</span>
                </div>
                <button onclick="toggleAI()" class="text-gray-400 hover:text-white"><i class="fas fa-times"></i></button>
            </div>
            <div id="ai-messages" class="p-4 h-60 overflow-y-auto space-y-3 font-mono text-xs">
                <!-- Messages will be injected here -->
            </div>

            <!-- Quick Chips -->
            <div class="px-3 pb-2 flex gap-2 overflow-x-auto" id="ai-chips">
                <button onclick="sendQuickMessage('Who is Captain Thieu?')" class="whitespace-nowrap bg-cyan-900/40 border border-cyan-500/30 text-cyan-400 text-[10px] px-2 py-1 rounded hover:bg-cyan-500 hover:text-black transition">IDENTIFY CAPTAIN</button>
                <button onclick="sendQuickMessage('Show me your projects')" class="whitespace-nowrap bg-cyan-900/40 border border-cyan-500/30 text-cyan-400 text-[10px] px-2 py-1 rounded hover:bg-cyan-500 hover:text-black transition">PROJECT MANIFEST</button>
                <button onclick="sendQuickMessage('How do I contact you?')" class="whitespace-nowrap bg-cyan-900/40 border border-cyan-500/30 text-cyan-400 text-[10px] px-2 py-1 rounded hover:bg-cyan-500 hover:text-black transition">OPEN COMMS</button>
            </div>
            <div class="p-3 border-t border-gray-800 bg-black/50">
                <div class="holo-input-group">
                    <input type="text" id="ai-input" placeholder="TRANSMIT DATA COMMAND..." class="holo-input">
                    <button onclick="sendAIMessage()" class="holo-submit-btn">SEND</button>
                </div>
            </div>
        </div>

        <!-- Floating Orb Trigger -->
        <button onclick="toggleAI()" class="group relative w-16 h-16 flex items-center justify-center pointer-events-auto" onmouseenter="audio.playHover()" onmousedown="audio.playClick()">
            <!-- Orb Effects -->
            <div class="absolute inset-0 bg-cyan-500/20 rounded-full animate-ping"></div>
            <div class="absolute inset-0 border border-cyan-400 rounded-full animate-spin-slow"></div>
            <div class="absolute inset-2 bg-black rounded-full flex items-center justify-center border border-cyan-500 overflow-hidden">
                <div class="w-full h-full bg-[url('https://media.giphy.com/media/26xBI7O5M2e8yJ1Sw/giphy.gif')] opacity-30 bg-cover mix-blend-screen"></div>
                <i class="fas fa-robot text-cyan-400 text-xl relative z-10 group-hover:scale-110 transition"></i>
            </div>
            <!-- Notification Dot -->
            <div class="absolute -top-1 -right-1 w-4 h-4 bg-red-500 rounded-full border-2 border-black animate-bounce hidden" id="ai-notify"></div>
        </button>
    </div>

    <style>
        /* Chat Scrollbar */
        #ai-messages::-webkit-scrollbar {
            width: 4px;
        }

        #ai-messages::-webkit-scrollbar-thumb {
            background: #06b6d4;
        }

        .ai-msg-in {
            animation: slideInRight 0.3s ease-out forwards;
        }

        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(20px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
    </style>

    <script>
        // --- AUDIO FX SYSTEM (Web Audio API) ---
        class AudioController {
            constructor() {
                this.ctx = new(window.AudioContext || window.webkitAudioContext)();
                this.enabled = false;
                this.masterGain = this.ctx.createGain();
                this.masterGain.gain.value = 0.1; // Low volume default
                this.masterGain.connect(this.ctx.destination);
            }

            enable() {
                if (this.ctx.state === 'suspended') this.ctx.resume();
                this.enabled = true;
                document.getElementById('sound-btn').innerText = '[ AUDIO: ON ]';
            }

            disable() {
                this.enabled = false;
                document.getElementById('sound-btn').innerText = '[ AUDIO: OFF ]';
            }

            toggle() {
                this.enabled ? this.disable() : this.enable();
                this.playClick();
            }

            // Sound Synthesis Methods
            playHover() {
                if (!this.enabled) return;
                const osc = this.ctx.createOscillator();
                const gain = this.ctx.createGain();

                osc.type = 'sine';
                osc.frequency.setValueAtTime(800, this.ctx.currentTime);
                osc.frequency.exponentialRampToValueAtTime(1200, this.ctx.currentTime + 0.05);

                gain.gain.setValueAtTime(0.05, this.ctx.currentTime);
                gain.gain.exponentialRampToValueAtTime(0.001, this.ctx.currentTime + 0.05);

                osc.connect(gain);
                gain.connect(this.masterGain);

                osc.start();
                osc.stop(this.ctx.currentTime + 0.05);
            }

            playClick() {
                if (!this.enabled) return;
                const osc = this.ctx.createOscillator();
                const gain = this.ctx.createGain();

                osc.type = 'square';
                osc.frequency.setValueAtTime(200, this.ctx.currentTime);
                osc.frequency.exponentialRampToValueAtTime(50, this.ctx.currentTime + 0.1);

                gain.gain.setValueAtTime(0.1, this.ctx.currentTime);
                gain.gain.exponentialRampToValueAtTime(0.001, this.ctx.currentTime + 0.1);

                osc.connect(gain);
                gain.connect(this.masterGain);

                osc.start();
                osc.stop(this.ctx.currentTime + 0.1);
            }

            playTyping() {
                if (!this.enabled) return;
                const osc = this.ctx.createOscillator();
                const gain = this.ctx.createGain();

                // Randomize pitch slightly for realism
                const freq = 600 + Math.random() * 200;

                osc.type = 'triangle';
                osc.frequency.setValueAtTime(freq, this.ctx.currentTime);

                gain.gain.setValueAtTime(0.02, this.ctx.currentTime);
                gain.gain.exponentialRampToValueAtTime(0.001, this.ctx.currentTime + 0.03);

                osc.connect(gain);
                gain.connect(this.masterGain);

                osc.start();
                osc.stop(this.ctx.currentTime + 0.03);
            }

            playMessageIncoming() {
                if (!this.enabled) return;
                const osc = this.ctx.createOscillator();
                const gain = this.ctx.createGain();

                osc.type = 'sine';
                osc.frequency.setValueAtTime(400, this.ctx.currentTime);
                osc.frequency.linearRampToValueAtTime(800, this.ctx.currentTime + 0.1);
                osc.frequency.linearRampToValueAtTime(400, this.ctx.currentTime + 0.2);

                gain.gain.setValueAtTime(0.1, this.ctx.currentTime);
                gain.gain.linearRampToValueAtTime(0, this.ctx.currentTime + 0.3);

                osc.connect(gain);
                gain.connect(this.masterGain);

                osc.start();
                osc.stop(this.ctx.currentTime + 0.3);
            }
        }

        const audio = new AudioController();

        // Global Event Listeners for Audio
        document.querySelectorAll('a, button, select, input').forEach(el => {
            el.addEventListener('mouseenter', () => audio.playHover());
            el.addEventListener('click', () => audio.playClick());
        });

        function toggleSound() {
            audio.toggle();
        }

        function playClick() {
            audio.playClick();
        }

        function playSound() {
            // Legacy support if needed, redirects to click
            audio.playClick();
        }

        // --- AI ASSISTANT LOGIC (REAL AI) ---
        const aiChatParams = {
            isOpen: false,
            hasGreeted: false
        };

        function toggleAI() {
            const win = document.getElementById('ai-chat-window');
            aiChatParams.isOpen = !aiChatParams.isOpen;

            if (aiChatParams.isOpen) {
                win.classList.remove('scale-0');
                if (!aiChatParams.hasGreeted) {
                    aiChatParams.hasGreeted = true;
                    // Initial greeting
                    addAIMessage("Greetings, Commander. I am the ship's AI. Connected to Neural Network (Gemini). How may I assist you?");
                    document.getElementById('ai-notify').classList.add('hidden');
                }
                setTimeout(() => document.getElementById('ai-input').focus(), 300);
            } else {
                if (aiChatParams.isOpen) {
                    win.classList.remove('scale-0');
                    if (!aiChatParams.hasGreeted) {
                        aiChatParams.hasGreeted = true;
                        // Initial greeting
                        addAIMessage("Greetings, Commander. I am the ship's AI. Connected to Neural Network (Gemini). How may I assist you?");
                        document.getElementById('ai-notify').classList.add('hidden');
                    }
                    setTimeout(() => document.getElementById('ai-input').focus(), 300);
                } else {
                    win.classList.add('scale-0');
                }
                audio.playClick();
            }

            let chatHistory = []; // Local history storage

            function sendQuickMessage(msg) {
                document.getElementById('ai-input').value = msg;
                sendAIMessage();
            }

            async function sendAIMessage() {
                const input = document.getElementById('ai-input');
                const msg = input.value.trim();
                if (!msg) return;

                // User Message
                addUserMessage(msg);
                input.value = '';
                audio.playClick();

                // Typing indicator
                const thinkingId = 'thinking-' + Date.now();
                document.getElementById('ai-messages').innerHTML += `<div class="bg-cyan-900/20 text-cyan-500 p-2 text-[10px] animate-pulse mb-2" id="${thinkingId}">> PROCESSING DATA STREAM...</div>`;
                const box = document.getElementById('ai-messages');
                box.scrollTop = box.scrollHeight;

                try {


                    const res = await fetch('/api/ai-chat', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken
                        },
                        body: JSON.stringify({
                            message: msg,
                            history: chatHistory // Send history for context
                        })
                    });

                    document.getElementById(thinkingId).remove();

                    if (res.ok) {
                        const data = await res.json();
                        addAIMessage(data.reply);
                        // Update History
                        chatHistory.push({
                            role: 'user',
                            content: msg
                        });
                        chatHistory.push({
                            role: 'model',
                            content: data.reply
                        });
                    } else {
                        const err = await res.json();
                        addAIMessage("SYSTEM ALERT: " + (err.reply || "Connection interrupted."));
                    }
                } catch (e) {
                    document.getElementById(thinkingId).remove();
                    addAIMessage("SYSTEM FAILURE: Signal lost. " + e.message);
                }
            }

            function addUserMessage(text) {
                const box = document.getElementById('ai-messages');
                box.innerHTML += `<div class="text-right mb-2"><span class="bg-gray-700 text-white p-2 rounded-bl-lg rounded-tr-lg text-xs inline-block border-r-2 border-gray-500 font-sans">${text}</span></div>`;
                box.scrollTop = box.scrollHeight;
            }

            function addAIMessage(text) {
                const box = document.getElementById('ai-messages');
                const msgId = 'msg-' + Date.now();
                box.innerHTML += `<div class="bg-cyan-900/20 text-cyan-100 p-2 rounded-br-lg rounded-tl-lg mb-2 ai-msg-in border-l-2 border-cyan-500" id="${msgId}"></div>`;

                typeMessage(document.getElementById(msgId), text, () => {
                    box.scrollTop = box.scrollHeight;
                });

                if (typeof audio !== 'undefined') audio.playMessageIncoming();
            }

            function typeMessage(element, text, callback) {
                let index = 0;
                element.innerHTML = '<span class="text-cyan-500">>_ </span>';

                // Simple Markdown Parser (Bold, Code, Links)
                const parseMarkdown = (raw) => {
                    return raw
                        .replace(/\*\*(.*?)\*\*/g, '<b class="text-cyan-300">$1</b>') // Bold
                        .replace(/`(.*?)`/g, '<code class="bg-gray-800 text-yellow-400 px-1 rounded">$1</code>') // Inline Code
                        .replace(/\[(.*?)\]\((.*?)\)/g, '<a href="$2" target="_blank" class="text-blue-400 hover:underline">$1</a>') // Links
                        .replace(/\n/g, '<br>'); // Newlines
                };

                const interval = setInterval(() => {
                    if (index < text.length) {
                        // Just type raw chars first to keep typing effect simple
                        // Real-time markdown typing is complex, so we type text then render markdown at the end
                        element.innerHTML += text.charAt(index);
                        index++;
                        if (index % 3 === 0 && typeof audio !== 'undefined') audio.playTyping();
                    } else {
                        clearInterval(interval);
                        // Final Render with Markdown
                        element.innerHTML = '<span class="text-cyan-500">>_ </span>' + parseMarkdown(text);
                        if (callback) callback();
                    }
                }, 5); // Faster typing
            }

            document.getElementById('ai-input')?.addEventListener('keydown', (e) => {
                if (e.key === 'Enter') sendAIMessage();
            });


            // Notify user after a delay
            setTimeout(() => {
                if (!aiChatParams.isOpen) {
                    document.getElementById('ai-notify').classList.remove('hidden');
                    if (typeof audio !== 'undefined') audio.playMessageIncoming();
                }
            }, 8000);

            // INTRO
            const bar = document.getElementById('load-bar');
            let w = 0;
            const loadInt = setInterval(() => {
                w++;
                bar.style.width = w + '%';
                if (w > 99) {
                    clearInterval(loadInt);
                    document.getElementById('start-btn').classList.remove('hidden');
                }
            }, 15);

            function enterSystem() {
                // Enable audio context on first user interaction
                if (audio.ctx.state === 'suspended') {
                    audio.ctx.resume();
                }

                playClick();
                document.getElementById('intro-overlay').style.opacity = 0;
                setTimeout(() => {
                    document.getElementById('intro-overlay').style.display = 'none';
                    document.getElementById('main-interface').style.opacity = 1;
                    typeWriter();
                    animateCounters();

                    // Re-attach listeners to new elements if needed
                    document.querySelectorAll('a, button, select, input').forEach(el => {
                        el.addEventListener('mouseenter', () => audio.playHover());
                        el.addEventListener('click', () => audio.playClick());
                    });
                }, 800);
            }

            // ... (Existing Functions: animateCounters, anim, typeWriter, eraseWriter, Modals, etc.) ...
            // Keeping existing logic but removing duplications handled by AudioController

            function animateCounters() {
                document.querySelectorAll('.counter').forEach(c => {
                    anime({
                        targets: c,
                        innerHTML: [0, c.getAttribute('data-target')],
                        round: 1,
                        easing: 'easeOutExpo',
                        duration: 3000
                    });
                });
            }

            // Stars
            const cvs = document.getElementById('space-canvas'),
                ctx = cvs.getContext('2d');
            cvs.width = window.innerWidth;
            cvs.height = window.innerHeight;
            const stars = Array(200).fill().map(() => ({
                x: Math.random() * cvs.width,
                y: Math.random() * cvs.height,
                s: Math.random() * 2
            }));

            function anim() {
                ctx.fillStyle = '#050505';
                ctx.fillRect(0, 0, cvs.width, cvs.height);
                ctx.fillStyle = '#fff';
                stars.forEach(s => {
                    s.y += s.s * 0.2;
                    if (s.y > cvs.height) s.y = 0;
                    ctx.beginPath();
                    ctx.arc(s.x, s.y, s.s, 0, Math.PI * 2);
                    ctx.fill();
                });
                requestAnimationFrame(anim);
            }
            anim();

            // Typewriter (Header)
            const roles = ["Full-stack Solution", "Mobile Commander", "Content Strategist"];
            let rI = 0,
                cI = 0;

            function typeWriter() {
                const el = document.getElementById('typewriter');
                if (!el) return; // Guard clause
                if (cI < roles[rI].length) {
                    el.innerHTML += roles[rI].charAt(cI);
                    cI++;
                    setTimeout(typeWriter, 80);
                } else setTimeout(eraseWriter, 2000);
            }

            function eraseWriter() {
                const el = document.getElementById('typewriter');
                if (!el) return; // Guard clause
                if (cI > 0) {
                    el.innerHTML = roles[rI].substring(0, cI - 1);
                    cI--;
                    setTimeout(eraseWriter, 40);
                } else {
                    rI = (rI + 1) % roles.length;
                    setTimeout(typeWriter, 500);
                }
            }

            // Modal & Other logic
            function openZaloModal() {
                document.getElementById('zaloModal').classList.remove('hidden');
                setTimeout(() => document.getElementById('zaloContent').classList.remove('scale-0'), 50);
            }

            function closeZaloModal() {
                document.getElementById('zaloContent').classList.add('scale-0');
                setTimeout(() => document.getElementById('zaloModal').classList.add('hidden'), 300);
            }

            // ... (Keep existing Search/Terminal logic) ...

            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            // BOOKING LOGIC
            async function submitBooking() {
                const car = document.getElementById('b_car_name').value;
                const phone = document.getElementById('b_phone').value;
                const status = document.getElementById('booking-status');

                if (!phone) {
                    alert('REQUIRED: Phone Number');
                    return;
                }

                status.classList.remove('hidden');
                status.innerHTML = `<span class="text-yellow-400 animate-pulse">TRANSMITTING DATA...</span>`;

                try {
                    const res = await fetch('/api/book-car', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken
                        },
                        body: JSON.stringify({
                            car_name: car,
                            phone: phone
                        })
                    });
                    const data = await res.json();
                    if (data.success) {
                        status.innerHTML = `<span class="text-green-400">SUCCESS: ${data.message}</span>`;
                        document.getElementById('bookingForm').reset();
                        if (typeof audio !== 'undefined') audio.playMessageIncoming(); // Play success sound
                        setTimeout(() => status.classList.add('hidden'), 5000);
                    } else {
                        status.innerHTML = `<span class="text-red-500">ERROR: ${data.message}</span>`;
                    }
                } catch (e) {
                    status.innerHTML = `<span class="text-red-500">SYSTEM FAILURE</span>`;
                }
            }

            // TERMINAL
            const cmdInput = document.getElementById('cmd-input'),
                cmdOut = document.getElementById('cmd-output');

            if (cmdInput) {
                cmdInput.addEventListener('keydown', async (e) => {
                    if (e.key === 'Enter') {
                        if (typeof audio !== 'undefined') audio.playTyping();
                        const val = cmdInput.value.trim();
                        cmdOut.innerHTML += `<div class="text-gray-500">> ${val}</div>`;

                        if (val === 'help') {
                            cmdOut.innerHTML += `<div class="text-cyan-400 mb-2">CMDS: status, projects, skills, login [code], clear</div>`;
                        } else if (val === 'clear') {
                            cmdOut.innerHTML = '';
                        } else if (val === 'status') {
                            cmdOut.innerHTML += `<div class="text-green-500">SYSTEM NORMAL. ALL DECKS OPERATIONAL.</div>`;
                        } else if (val === 'projects') {
                            cmdOut.innerHTML += `<div class="text-blue-400">LOADING PROJECT MANIFEST...</div>`;
                            setTimeout(() => {
                                cmdOut.innerHTML += `<div class="text-white ml-2">- THIEU_OS (Laravel 12/Tailwind)</div><div class="text-white ml-2">- SOLAR_VIS (ThreeJS)</div><div class="text-white ml-2">- RENTAL_CORE (PHP)</div>`;
                                document.getElementById('footer-terminal').scrollTop = 9999;
                            }, 500);
                        } else if (val.startsWith('login ')) {
                            cmdOut.innerHTML += `<div class="text-yellow-500">AUTHENTICATING...</div>`;
                            window.location.href = '/command-center';
                        } else if (val.startsWith('send ')) {
                            await fetch('/api/send-message', {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': csrfToken
                                },
                                body: JSON.stringify({
                                    message: val.substring(5)
                                })
                            });
                            cmdOut.innerHTML += `<div class="text-green-500">Transmitted.</div>`;
                        } else {
                            cmdOut.innerHTML += `<div class="text-red-500">UNKNOWN COMMAND. TRY 'help'</div>`;
                        }
                        cmdInput.value = '';
                        document.getElementById('footer-terminal').scrollTop = 9999;
                    }
                });
            }

            VanillaTilt.init(document.querySelectorAll("[data-tilt]"), {
                max: 10,
                speed: 400,
                glare: true,
                "max-glare": 0.2
            });
    </script>
</body>

</html>