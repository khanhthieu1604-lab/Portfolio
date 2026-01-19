<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Processing | Smart OCR</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        @keyframes shimmer {
            0% {
                transform: translateX(-100%);
            }

            100% {
                transform: translateX(100%);
            }
        }

        .animate-fade-in-up {
            animation: fade-in-up 0.8s ease-out;
        }

        @keyframes fade-in-up {
            0% {
                opacity: 0;
                transform: translateY(20px);
            }

            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>

<body class="bg-gradient-to-br from-gray-900 via-purple-900 to-violet-900 text-white min-h-screen flex flex-col font-sans antialiased">

    <!-- Main Content -->
    <main class="flex-grow flex flex-col items-center justify-center p-4">

        <div x-data="ocrProcess()" x-init="init()" class="w-full max-w-xl text-center">

            <!-- Status Icon -->
            <div class="mb-8 relative inline-block">
                <div class="absolute inset-0 bg-teal-500 blur-2xl opacity-20 rounded-full animate-pulse"></div>
                <div class="w-24 h-24 bg-gray-800 rounded-full flex items-center justify-center border-4 border-teal-500/30 relative z-10 shadow-2xl">
                    <!-- Spin/Check Icon -->
                    <svg x-show="!completed && !error" class="w-10 h-10 text-teal-400 animate-spin" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    <svg x-show="completed" class="w-12 h-12 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" x-transition:enter="transition ease-out duration-500" x-transition:enter-start="opacity-0 scale-50" x-transition:enter-end="opacity-100 scale-100" style="display: none;">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                    <svg x-show="error" class="w-12 h-12 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="display: none;">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </div>
            </div>

            <h2 class="text-3xl font-bold text-white mb-2" x-text="statusText">Processing...</h2>
            <p class="text-gray-400 mb-8" x-text="statusSubtext">Analyzing text in your image...</p>

            <!-- Progress Bar -->
            <div x-show="!completed && !error" class="w-full bg-gray-700 rounded-full h-4 mb-8 overflow-hidden relative shadow-inner">
                <div class="bg-gradient-to-r from-teal-400 to-emerald-400 h-full rounded-full transition-all duration-500 ease-out shadow-[0_0_10px_rgba(45,212,191,0.5)]" :style="'width: ' + progress + '%'"></div>
                <div class="absolute inset-0 bg-white/10 w-full h-full animate-[shimmer_2s_infinite]"></div>
            </div>

            <!-- Download Button -->
            <div x-show="completed" class="animate-fade-in-up" style="display: none;">
                <a :href="downloadUrl" class="inline-flex items-center px-8 py-4 bg-gradient-to-r from-emerald-500 to-teal-500 hover:from-emerald-400 hover:to-teal-400 text-white font-bold rounded-full shadow-lg hover:shadow-emerald-500/50 transform hover:-translate-y-1 transition-all duration-300">
                    <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                    </svg>
                    Download Word Document
                </a>
                <p class="mt-4 text-gray-500 text-sm">Convert another image? <a href="{{ url('/ocr') }}" class="text-teal-400 hover:underline">Click here</a></p>
            </div>

            <!-- Error Action -->
            <div x-show="error" class="animate-fade-in-up" style="display: none;">
                <a href="{{ url('/ocr') }}" class="inline-flex items-center px-6 py-3 bg-gray-700 hover:bg-gray-600 text-white font-medium rounded-lg transition-colors">
                    Try Again
                </a>
            </div>

        </div>
    </main>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('ocrProcess', () => ({
                convertID: null,
                filename: null,
                progress: 0,
                completed: false,
                error: false,
                statusText: 'Processing...',
                statusSubtext: 'Uploading to OCR engine...',
                downloadUrl: '#',

                init() {
                    const urlParams = new URLSearchParams(window.location.search);
                    this.convertID = urlParams.get('id');
                    this.filename = urlParams.get('file');

                    if (!this.convertID && !this.filename) {
                        this.error = true;
                        this.statusText = 'Invalid Request';
                        this.statusSubtext = 'Missing file information.';
                        return;
                    }

                    if (!this.convertID && this.filename) {
                        this.simulateProgress();
                    } else {
                        this.pollStatus();
                    }
                },

                simulateProgress() {
                    this.statusSubtext = 'Simulating OCR analysis...';
                    let interval = setInterval(() => {
                        this.progress += Math.floor(Math.random() * 10) + 5;
                        if (this.progress >= 100) {
                            this.progress = 100;
                            clearInterval(interval);
                            this.completed = true;
                            this.statusText = 'OCR Complete!';
                            this.statusSubtext = 'Your document is ready.';
                            this.downloadUrl = '{{ route("ocr.download") }}' + '?file=' + this.filename + '&id=';
                        }
                    }, 500);
                },

                pollStatus() {
                    const check = () => {
                        fetch('{{ route("ocr.status") }}' + '?id=' + this.convertID)
                            .then(response => response.json())
                            .then(data => {
                                if (data.step === 'error') {
                                    this.error = true;
                                    this.statusText = 'Conversion Failed';
                                    this.statusSubtext = data.message;
                                } else if (data.step === 'finish') {
                                    this.progress = 100;
                                    this.completed = true;
                                    this.statusText = 'OCR Complete!';
                                    this.statusSubtext = 'Your document is ready.';
                                    this.downloadUrl = '{{ route("ocr.download") }}' + '?file=' + this.filename + '&id=' + this.convertID;
                                } else {
                                    this.progress = data.progress || this.progress;
                                    this.statusText = data.step === 'convert' ? 'Converting...' : 'Uploading...';
                                    this.statusSubtext = 'please wait...';
                                    setTimeout(check, 2000);
                                }
                            })
                            .catch(err => {
                                console.error(err);
                                setTimeout(check, 3000);
                            });
                    };
                    check();
                }
            }))
        })
    </script>
</body>

</html>