<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>COMMAND CENTER | DASHBOARD</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Rajdhani:wght@400;600;700&display=swap');

        body {
            background: #050505;
            color: #e0e6ed;
            font-family: 'Rajdhani', sans-serif;
        }
    </style>
</head>

<body class="p-6">
    <header class="flex justify-between items-center mb-10 border-b border-gray-800 pb-6">
        <div>
            <h1 class="text-3xl font-bold text-white tracking-widest"><span class="text-cyan-500">///</span> CAPTAIN'S BRIDGE</h1>
            <p class="text-gray-500 text-sm font-mono mt-1">SYSTEM STATUS: <span class="text-green-500">OPTIMAL</span></p>
        </div>
        <form action="/command-center/logout" method="POST">
            @csrf
            <button class="border border-red-900 text-red-500 px-6 py-2 hover:bg-red-900 hover:text-white transition text-sm font-bold tracking-widest">
                ABORT SESSION
            </button>
        </form>
    </header>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <!-- BOOKINGS -->
        <div class="border border-gray-800 bg-gray-900/30 p-6">
            <h2 class="text-xl text-cyan-400 mb-6 font-bold flex items-center gap-3">
                <i class="fas fa-rocket"></i> MISSION REQUESTS (BOOKINGS)
            </h2>
            <div class="space-y-4 max-h-[600px] overflow-y-auto">
                @forelse($bookings as $booking)
                <div class="bg-black/50 border border-gray-800 p-4 hover:border-cyan-500/50 transition">
                    <div class="flex justify-between items-start mb-2">
                        <span class="text-white font-bold text-lg">{{ $booking->car_name }}</span>
                        <span class="text-xs text-gray-500 font-mono">{{ $booking->created_at->diffForHumans() }}</span>
                    </div>
                    <div class="flex items-center text-gray-400 text-sm">
                        <i class="fas fa-phone-alt mr-2 text-cyan-700"></i> {{ $booking->customer_phone }}
                    </div>
                </div>
                @empty
                <div class="text-center text-gray-600 py-10 font-mono">NO MISSIONS PENDING</div>
                @endforelse
            </div>
        </div>

        <!-- MESSAGES -->
        <div class="border border-gray-800 bg-gray-900/30 p-6">
            <h2 class="text-xl text-purple-400 mb-6 font-bold flex items-center gap-3">
                <i class="fas fa-satellite-dish"></i> INCOMING SIGNALS (MESSAGES)
            </h2>
            <div class="space-y-4 max-h-[600px] overflow-y-auto">
                @forelse($messages as $msg)
                <div class="bg-black/50 border border-gray-800 p-4 hover:border-purple-500/50 transition">
                    <div class="flex justify-between items-start mb-2">
                        <span class="text-gray-300">{{ $msg->content }}</span>
                        <span class="text-xs text-gray-500 font-mono">{{ $msg->created_at->diffForHumans() }}</span>
                    </div>
                    <div class="text-xs text-gray-600 font-mono mt-2">
                        IP: {{ $msg->sender_ip }}
                    </div>
                </div>
                @empty
                <div class="text-center text-gray-600 py-10 font-mono">SILENCE IN THE VOID</div>
                @endforelse
            </div>
        </div>
    </div>
</body>

</html>