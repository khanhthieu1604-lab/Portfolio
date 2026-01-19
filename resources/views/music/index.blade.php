<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Spotify Music Player</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .glass {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .music-card:hover .play-overlay {
            opacity: 1;
        }

        @keyframes pulse-ring {
            0% {
                transform: scale(0.8);
                opacity: 0.5;
            }

            100% {
                transform: scale(1.2);
                opacity: 0;
            }
        }

        .animate-pulse-ring {
            animation: pulse-ring 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }
    </style>
</head>

<body class="bg-gradient-to-br from-gray-900 via-black to-gray-900 text-white min-h-screen font-sans antialiased selection:bg-green-500 selection:text-black">

    <!-- Header -->
    <header class="fixed w-full top-0 z-50 glass border-b border-white/5">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex justify-between items-center">
            <div class="flex items-center gap-3">
                <i class="fab fa-spotify text-3xl text-green-500"></i>
                <h1 class="text-xl font-bold tracking-tight">Music<span class="text-green-500">Discovery</span></h1>
            </div>
            <nav class="flex gap-4 text-sm font-medium text-gray-400">
                <a href="{{ url('/') }}" class="hover:text-white transition-colors">Home</a>
                <a href="{{ url('/doc-fixer') }}" class="hover:text-white transition-colors">Tools</a>
            </nav>
        </div>
    </header>

    <!-- Main Content -->
    <main class="pt-24 pb-32 px-4 max-w-7xl mx-auto" x-data="musicPlayer()">

        <!-- Search Section -->
        <div class="text-center mb-16 py-10">
            <h2 class="text-4xl md:text-5xl font-extrabold mb-6 bg-clip-text text-transparent bg-gradient-to-r from-green-400 to-emerald-600">
                Play your favorite previews
            </h2>
            <div class="max-w-2xl mx-auto relative group">
                <div class="absolute -inset-1 bg-gradient-to-r from-green-600 to-emerald-600 rounded-full blur opacity-25 group-hover:opacity-100 transition duration-1000 group-hover:duration-200"></div>
                <div class="relative flex items-center">
                    <input
                        type="text"
                        x-model="query"
                        @keydown.enter="search()"
                        placeholder="Search for a song, artist, or album..."
                        class="w-full bg-gray-900 text-white border-none rounded-full py-4 pl-6 pr-14 shadow-2xl focus:ring-2 focus:ring-green-500 placeholder-gray-500 text-lg">
                    <button
                        @click="search()"
                        class="absolute right-2 p-2 bg-green-500 hover:bg-green-400 text-black rounded-full transition-colors w-10 h-10 flex items-center justify-center">
                        <i class="fas fa-search" x-show="!loading"></i>
                        <i class="fas fa-spinner fa-spin" x-show="loading" style="display: none;"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Results Grid -->
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6" x-show="tracks.length > 0" x-transition.duration.500ms>
            <template x-for="track in tracks" :key="track.id">
                <div class="music-card bg-gray-800/50 rounded-xl overflow-hidden hover:bg-gray-700/50 transition-all duration-300 group cursor-pointer" @click="playTrack(track)">
                    <div class="relative aspect-square">
                        <img :src="track.album.images[0]?.url" class="w-full h-full object-cover shadow-lg" alt="Album Art">

                        <!-- Play Overlay -->
                        <div class="play-overlay absolute inset-0 bg-black/60 opacity-0 flex items-center justify-center transition-opacity duration-300">
                            <div class="w-14 h-14 bg-green-500 rounded-full flex items-center justify-center shadow-lg transform group-hover:scale-110 transition-transform">
                                <i class="fas fa-play text-black text-xl ml-1" x-show="currentTrack?.id !== track.id || !isPlaying"></i>
                                <i class="fas fa-pause text-black text-xl" x-show="currentTrack?.id === track.id && isPlaying"></i>
                            </div>
                        </div>
                    </div>

                    <div class="p-4">
                        <h3 class="font-bold text-white truncate text-lg" x-text="track.name"></h3>
                        <p class="text-sm text-gray-400 truncate" x-text="track.artists[0].name"></p>
                    </div>
                </div>
            </template>
        </div>

        <!-- Empty State / Welcome -->
        <div x-show="tracks.length === 0 && !hasSearched" class="text-center text-gray-500 mt-10">
            <i class="fas fa-music text-6xl mb-4 opacity-20"></i>
            <p>Start listening by searching for a track above.</p>
        </div>

        <!-- No Results -->
        <div x-show="tracks.length === 0 && hasSearched && !loading" class="text-center text-gray-500 mt-10" style="display: none;">
            <p>No tracks found. Try a different search.</p>
        </div>

        <!-- Player Bar -->
        <div class="fixed bottom-0 left-0 w-full glass border-t border-white/10 p-4 transform translate-y-full transition-transform duration-500" :class="{ 'translate-y-0': currentTrack }">
            <div class="max-w-7xl mx-auto flex items-center justify-between">

                <!-- Track Info -->
                <div class="flex items-center gap-4 w-1/3">
                    <img :src="currentTrack?.album.images[0]?.url" class="w-14 h-14 rounded-md shadow-lg bg-gray-800" alt="Now Playing">
                    <div class="overflow-hidden">
                        <h4 class="font-bold text-white truncate" x-text="currentTrack?.name"></h4>
                        <p class="text-xs text-gray-400 truncate" x-text="currentTrack?.artists[0].name"></p>
                    </div>
                </div>

                <!-- Controls -->
                <div class="flex flex-col items-center w-1/3">
                    <div class="flex items-center gap-6 mb-2">
                        <button class="text-gray-400 hover:text-white transition"><i class="fas fa-step-backward"></i></button>
                        <button
                            @click="togglePlay()"
                            class="w-10 h-10 bg-white rounded-full flex items-center justify-center hover:scale-105 transition text-black">
                            <i class="fas fa-play ml-1" x-show="!isPlaying"></i>
                            <i class="fas fa-pause" x-show="isPlaying"></i>
                        </button>
                        <button class="text-gray-400 hover:text-white transition"><i class="fas fa-step-forward"></i></button>
                    </div>
                    <div class="w-full max-w-sm bg-gray-700 h-1 rounded-full overflow-hidden">
                        <div class="bg-white h-full transition-all duration-100" :style="'width: ' + progress + '%'"></div>
                    </div>
                </div>

                <!-- Volume / Misc -->
                <div class="w-1/3 flex justify-end gap-4 text-gray-400">
                    <i class="fas fa-volume-up hover:text-white cursor-pointer"></i>
                </div>
            </div>
        </div>

        <!-- Simulation Toast -->
        <div x-show="isSimulation" x-transition.opacity.duration.500ms class="fixed bottom-24 right-4 bg-yellow-500/90 text-black px-4 py-2 rounded-lg shadow-lg text-sm font-bold flex items-center gap-2" style="display: none;">
            <i class="fas fa-exclamation-triangle"></i> Simulation Mode (No API Keys)
        </div>

    </main>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('musicPlayer', () => ({
                query: '',
                tracks: [],
                loading: false,
                hasSearched: false,
                currentTrack: null,
                audio: null,
                isPlaying: false,
                progress: 0,
                isSimulation: false,
                progressInterval: null,

                search() {
                    if (!this.query.trim()) return;

                    this.loading = true;
                    this.hasSearched = true;
                    this.tracks = []; // Clear previous

                    fetch('{{ route("music.search") }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: JSON.stringify({
                                query: this.query
                            })
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.tracks) {
                                this.tracks = data.tracks.items;
                                this.isSimulation = data.simulation || false;
                            }
                            this.loading = false;
                        })
                        .catch(error => {
                            console.error('Search error:', error);
                            this.loading = false;
                        });
                },

                playTrack(track) {
                    if (this.currentTrack?.id === track.id) {
                        this.togglePlay();
                        return;
                    }

                    if (this.audio) {
                        this.audio.pause();
                        clearInterval(this.progressInterval);
                    }

                    this.currentTrack = track;
                    this.isPlaying = true;
                    this.progress = 0;

                    if (this.isSimulation) {
                        // Simulate playback
                        this.simulatePlayback();
                    } else if (track.preview_url) {
                        this.audio = new Audio(track.preview_url);
                        this.audio.play();

                        this.audio.addEventListener('ended', () => {
                            this.isPlaying = false;
                            this.progress = 0;
                            clearInterval(this.progressInterval);
                        });

                        this.progressInterval = setInterval(() => {
                            if (this.audio.duration) {
                                this.progress = (this.audio.currentTime / this.audio.duration) * 100;
                            }
                        }, 100);
                    } else {
                        alert('No preview available for this track.');
                        this.isPlaying = false;
                    }
                },

                togglePlay() {
                    if (!this.currentTrack) return;

                    if (this.isPlaying) {
                        this.isPlaying = false;
                        if (this.audio) this.audio.pause();
                    } else {
                        this.isPlaying = true;
                        if (this.audio) this.audio.play();
                        else if (this.isSimulation) this.simulatePlayback();
                    }
                },

                simulatePlayback() {
                    // Just move the progress bar for demo
                    this.progressInterval = setInterval(() => {
                        if (!this.isPlaying) return;
                        this.progress += 1;
                        if (this.progress >= 100) {
                            this.progress = 0;
                            this.isPlaying = false;
                            clearInterval(this.progressInterval);
                        }
                    }, 300); // 30s approx duration simulation
                }
            }))
        })
    </script>
</body>

</html>