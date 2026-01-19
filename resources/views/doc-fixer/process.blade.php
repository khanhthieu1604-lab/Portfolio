<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đang xử lý tài liệu | Smart Doc Fixer</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>

<body class="bg-gray-50 text-gray-800 antialiased min-h-screen flex flex-col">

    <!-- Header -->
    <header class="bg-white shadow-sm border-b border-gray-100 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <a href="{{ url('/doc-fixer') }}" class="flex items-center gap-2">
                    <div class="bg-blue-600 text-white p-1.5 rounded-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                    <span class="text-xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-blue-600 to-indigo-600">Smart Doc Fixer</span>
                </a>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-grow flex items-center justify-center p-4" x-data="processLogic()">
        <div class="max-w-2xl w-full text-center space-y-8 bg-white p-10 rounded-3xl shadow-xl border border-gray-100">

            <!-- Loading State -->
            <div x-show="!finished" class="space-y-6">
                <h2 class="text-2xl font-bold text-gray-800 animate-pulse">Đang xử lý tài liệu...</h2>
                <div class="w-full bg-gray-100 rounded-full h-4 overflow-hidden">
                    <div class="bg-blue-600 h-4 rounded-full transition-all duration-300 ease-out" :style="`width: ${progress}%`"></div>
                </div>
                <p class="text-gray-500 text-sm">Vui lòng không đóng trình duyệt. Quá trình này có thể mất vài giây.</p>
                <div class="flex justify-center gap-2">
                    <span class="w-2 h-2 bg-blue-600 rounded-full animate-bounce"></span>
                    <span class="w-2 h-2 bg-blue-600 rounded-full animate-bounce delay-75"></span>
                    <span class="w-2 h-2 bg-blue-600 rounded-full animate-bounce delay-150"></span>
                </div>
            </div>

            <!-- Finished State -->
            <div x-show="finished" x-transition:enter="transition ease-out duration-500" x-transition:enter-start="opacity-0 transform scale-95" x-transition:enter-end="opacity-100 transform scale-100" class="space-y-6 hidden">
                <div class="w-20 h-20 bg-green-100 text-green-600 rounded-full flex items-center justify-center mx-auto">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                </div>

                <h2 class="text-3xl font-bold text-gray-900">Hoàn tất!</h2>
                <p class="text-gray-600">Tài liệu của bạn đã được sửa lỗi font thành công.</p>

                <div class="py-4">
                    <a :href="`{{ route('doc-fixer.download') }}?file=${filename}&id=${convertID}`" class="inline-flex items-center gap-2 bg-blue-600 text-white px-8 py-4 rounded-xl font-bold text-lg shadow-lg hover:bg-blue-700 hover:shadow-xl transition transform hover:-translate-y-1">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                        </svg>
                        Tải xuống ngay
                    </a>
                </div>

                <a href="{{ url('/doc-fixer') }}" class="text-blue-500 hover:underline text-sm font-medium">Sửa tài liệu khác</a>
            </div>

        </div>
    </main>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('processLogic', () => ({
                progress: 0,
                finished: false,
                convertID: '{{ request()->query("id") }}',
                filename: '{{ request()->query("file") }}',

                init() {
                    if (!this.convertID) {
                        // Simulation Fallback
                        this.simulate();
                        return;
                    }
                    this.pollStatus();
                },

                simulate() {
                    const interval = setInterval(() => {
                        this.progress += Math.random() * 15;
                        if (this.progress >= 100) {
                            this.progress = 100;
                            clearInterval(interval);
                            setTimeout(() => {
                                this.finished = true;
                                document.querySelector('[x-show="finished"]').classList.remove('hidden');
                            }, 500);
                        }
                    }, 300);
                },

                pollStatus() {
                    const check = () => {
                        fetch(`{{ url("/doc-fixer/status") }}?id=${this.convertID}`)
                            .then(res => res.json())
                            .then(data => {
                                if (data.progress) {
                                    this.progress = data.progress;
                                }

                                if (data.step === 'finish' || this.progress >= 100) {
                                    this.progress = 100;
                                    this.finished = true;
                                    document.querySelector('[x-show="finished"]').classList.remove('hidden');
                                } else if (data.step === 'error') {
                                    alert('Error: ' + data.message);
                                } else {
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