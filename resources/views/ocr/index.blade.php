<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart OCR | Image to Text</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        @keyframes fade-in-down {
            0% {
                opacity: 0;
                transform: translateY(-20px);
            }

            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fade-in-down {
            animation: fade-in-down 0.8s ease-out;
        }
    </style>
</head>

<body class="bg-gradient-to-br from-gray-900 via-purple-900 to-violet-900 text-white min-h-screen flex flex-col font-sans antialiased">

    <!-- Header -->
    <header class="w-full p-6 flex justify-between items-center bg-black/20 backdrop-blur-md sticky top-0 z-50">
        <div class="flex items-center gap-2">
            <div class="bg-teal-500 text-white p-1.5 rounded-lg">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path>
                </svg>
            </div>
            <span class="text-xl font-bold tracking-wider">Smart OCR</span>
        </div>
        <nav>
            <a href="{{ url('/doc-fixer') }}" class="text-gray-300 hover:text-teal-400 transition-colors">Doc Fixer</a>
        </nav>
    </header>

    <!-- Main Content -->
    <main class="flex-grow flex flex-col items-center justify-center p-4">

        <div class="text-center mb-10 animate-fade-in-down">
            <h1 class="text-5xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-teal-400 to-cyan-300 mb-4 drop-shadow-lg">
                Image to Text Converter
            </h1>
            <p class="text-xl text-gray-300 max-w-2xl mx-auto leading-relaxed">
                Extract text from scanned documents and images. <br>
                Convert to editable Word (DOCX) instantly.
            </p>
        </div>

        <div x-data="fileUpload()" class="w-full max-w-3xl bg-white/10 backdrop-blur-xl border border-white/20 rounded-3xl shadow-2xl overflow-hidden relative group">

            <div class="p-10 text-center relative z-10">
                <!-- Upload Area -->
                <div
                    class="border-4 border-dashed border-teal-500/30 rounded-2xl p-12 transition-all duration-300 ease-out hover:border-teal-400 hover:bg-teal-500/5 group-hover:shadow-[0_0_30px_rgba(45,212,191,0.2)] cursor-pointer"
                    @dragover.prevent="dragOver = true"
                    @dragleave.prevent="dragOver = false"
                    @drop.prevent="handleDrop"
                    @click="$refs.fileInput.click()"
                    :class="{ 'border-teal-400 bg-teal-500/10 scale-[1.02]': dragOver }">
                    <input type="file" x-ref="fileInput" class="hidden" @change="handleFileSelect" accept="image/*">

                    <div class="mb-6 flex justify-center">
                        <div class="w-24 h-24 bg-gradient-to-tr from-teal-400 to-emerald-400 rounded-full flex items-center justify-center shadow-lg transform group-hover:rotate-12 transition-transform duration-500">
                            <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                    </div>

                    <h3 class="text-2xl font-bold text-white mb-2">Drag & Drop Image Here</h3>
                    <p class="text-gray-400 mb-6">or click to browse (JPG, PNG)</p>

                    <button
                        @click.stop="$refs.fileInput.click()"
                        class="px-8 py-3 bg-gradient-to-r from-teal-500 to-emerald-500 hover:from-teal-400 hover:to-emerald-400 text-white font-bold rounded-full shadow-lg hover:shadow-teal-500/50 transform hover:-translate-y-1 transition-all duration-300">
                        Select Image
                    </button>
                </div>

                <!-- Error Message -->
                <template x-if="errorMessage">
                    <div class="mt-4 p-3 bg-red-500/20 border border-red-500/50 rounded-lg text-red-200 text-sm" x-text="errorMessage"></div>
                </template>
            </div>

            <!-- Loading Overlay -->
            <div x-show="uploading" class="absolute inset-0 bg-black/60 backdrop-blur-sm flex items-center justify-center z-50 rounded-3xl" x-transition.opacity style="display: none;">
                <div class="text-center">
                    <div class="w-16 h-16 border-4 border-teal-400 border-t-transparent rounded-full animate-spin mx-auto mb-4"></div>
                    <p class="text-teal-200 font-medium animate-pulse">Uploading & Analyzing...</p>
                </div>
            </div>

        </div>

        <div class="mt-8 text-gray-500 text-sm">
            Supports JPG, PNG, BMP, WEBP • Max file size 10MB
        </div>
    </main>

    <footer class="p-6 text-center text-gray-500 text-sm">
        &copy; 2024 Smart Tools. All rights reserved.
    </footer>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('fileUpload', () => ({
                dragOver: false,
                uploading: false,
                errorMessage: '',

                handleDrop(e) {
                    this.dragOver = false;
                    const files = e.dataTransfer.files;
                    if (files.length > 0) {
                        this.uploadFile(files[0]);
                    }
                },

                handleFileSelect(e) {
                    const files = e.target.files;
                    if (files.length > 0) {
                        this.uploadFile(files[0]);
                    }
                },

                uploadFile(file) {
                    // Validate Image
                    if (!file.type.match('image.*')) {
                        this.errorMessage = 'Please upload a valid image file.';
                        return;
                    }

                    if (file.size > 10 * 1024 * 1024) {
                        this.errorMessage = 'File size exceeds 10MB limit.';
                        return;
                    }

                    this.uploading = true;
                    this.errorMessage = '';

                    let formData = new FormData();
                    formData.append('file', file);
                    formData.append('_token', '{{ csrf_token() }}');

                    fetch('{{ route("ocr.upload") }}', {
                            method: 'POST',
                            body: formData,
                            headers: {
                                'X-Requested-With': 'XMLHttpRequest'
                            }
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                window.location.href = data.redirect_url;
                            } else {
                                this.errorMessage = data.message || 'Upload failed.';
                                this.uploading = false;
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            this.errorMessage = 'An unexpected error occurred.';
                            this.uploading = false;
                        });
                }
            }))
        })
    </script>
</body>

</html>