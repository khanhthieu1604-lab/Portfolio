<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sửa Lỗi Font Word | Công cụ miễn phí</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        .drop-zone {
            transition: all 0.3s ease;
        }

        .drop-zone.dragover {
            border-color: #3B82F6;
            background-color: #EFF6FF;
        }
    </style>
</head>

<body class="bg-gray-50 text-gray-800 antialiased min-h-screen flex flex-col">

    <!-- Header -->
    <header class="bg-white shadow-sm border-b border-gray-100 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <div class="bg-blue-600 text-white p-1.5 rounded-lg">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                </div>
                <span class="text-xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-blue-600 to-indigo-600">Smart Doc Fixer</span>
            </div>
            <nav class="hidden md:flex gap-6">
                <a href="#" class="text-gray-500 hover:text-blue-600 font-medium transition">Trang chủ</a>
                <a href="#" class="text-gray-500 hover:text-blue-600 font-medium transition">Công cụ khác</a>
                <a href="#" class="text-gray-500 hover:text-blue-600 font-medium transition">Liên hệ</a>
            </nav>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-grow flex items-center justify-center p-4">
        <div class="max-w-4xl w-full text-center space-y-8" x-data="fileUpload()">

            <div class="space-y-4">
                <h1 class="text-4xl md:text-5xl font-extrabold text-gray-900 tracking-tight">
                    Sửa lỗi font chữ <span class="text-blue-600">Word</span> trực tuyến
                </h1>
                <p class="text-lg text-gray-600 max-w-2xl mx-auto">
                    Công cụ mạnh mẽ để sửa lỗi hiển thị font chữ, chuyển đổi mã font (VNI, TCVN3 sang Unicode) nhanh chóng và miễn phí.
                </p>
            </div>

            <!-- Upload Area -->
            <div
                class="drop-zone border-4 border-dashed border-gray-300 rounded-3xl p-10 md:p-16 bg-white shadow-xl hover:shadow-2xl transition-all duration-300 relative overflow-hidden group cursor-pointer"
                :class="{ 'border-blue-500 bg-blue-50': isDragging }"
                @dragover.prevent="isDragging = true"
                @dragleave.prevent="isDragging = false"
                @drop.prevent="handleDrop($event)"
                @click="$refs.fileInput.click()">
                <input type="file" x-ref="fileInput" class="hidden" accept=".doc,.docx" @change="handleFileSelect($event)">

                <div class="relative z-10 flex flex-col items-center justify-center space-y-6">
                    <div class="w-20 h-20 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center mb-2 group-hover:scale-110 transition-transform duration-300">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                        </svg>
                    </div>

                    <div class="space-y-2">
                        <p class="text-2xl font-bold text-gray-800 group-hover:text-blue-600 transition-colors">
                            Chọn tập tin Word
                        </p>
                        <p class="text-gray-500">
                            hoặc kéo thả vào đây
                        </p>
                        <p class="text-xs text-blue-400 font-medium bg-blue-50 inline-block px-3 py-1 rounded-full mt-2">
                            Hỗ trợ .DOC, .DOCX (Max 10MB)
                        </p>
                    </div>

                    <button class="bg-gray-900 text-white px-8 py-3 rounded-xl font-semibold shadow-lg group-hover:bg-blue-600 transition-colors duration-300 flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        Chọn từ máy tính
                    </button>
                </div>

                <!-- Decorative elements -->
                <div class="absolute -bottom-10 -right-10 w-40 h-40 bg-blue-50 rounded-full blur-3xl opacity-50 pointer-events-none"></div>
                <div class="absolute -top-10 -left-10 w-40 h-40 bg-indigo-50 rounded-full blur-3xl opacity-50 pointer-events-none"></div>
            </div>

            <!-- Features Grid -->
            <div class="grid md:grid-cols-3 gap-6 mt-16 text-left">
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition">
                    <div class="w-10 h-10 bg-green-100 text-green-600 rounded-lg flex items-center justify-center mb-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h3 class="font-bold text-lg mb-2">Chính xác th tuyệt đối</h3>
                    <p class="text-gray-500 text-sm">Thuật toán thông minh nhận diện và sửa lỗi font chữ chính xác, giữ nguyên định dạng văn bản.</p>
                </div>
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition">
                    <div class="w-10 h-10 bg-amber-100 text-amber-600 rounded-lg flex items-center justify-center mb-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                    </div>
                    <h3 class="font-bold text-lg mb-2">Bảo mật & Riêng tư</h3>
                    <p class="text-gray-500 text-sm">Tập tin của bạn được mã hóa và tự động xóa khỏi hệ thống sau 1 giờ. An toàn tuyệt đối.</p>
                </div>
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition">
                    <div class="w-10 h-10 bg-purple-100 text-purple-600 rounded-lg flex items-center justify-center mb-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                    </div>
                    <h3 class="font-bold text-lg mb-2">Xử lý siêu tốc</h3>
                    <p class="text-gray-500 text-sm">Công nghệ đám mây giúp xử lý hàng trăm trang tài liệu chỉ trong vài giây.</p>
                </div>
            </div>

        </div>
    </main>

    <footer class="bg-white border-t border-gray-100 py-8 mt-12">
        <div class="max-w-7xl mx-auto px-4 text-center text-gray-400 text-sm">
            &copy; 2024 Smart Doc Fixer. All rights reserved.
        </div>
    </footer>

    <!-- Logic -->
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('fileUpload', () => ({
                isDragging: false,

                handleDrop(e) {
                    this.isDragging = false;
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
                    console.log('Uploading:', file.name);

                    let formData = new FormData();
                    formData.append('file', file);
                    formData.append('_token', '{{ csrf_token() }}'); // Laravel CSRF

                    fetch('{{ route("doc-fixer.upload") }}', {
                            method: 'POST',
                            body: formData,
                            headers: {
                                'X-Requested-With': 'XMLHttpRequest'
                            }
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                // Redirect or show success
                                console.log('Success:', data);
                                alert('Upload thành công: ' + data.filename);
                            } else {
                                alert('Lỗi: ' + data.message);
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            alert('Có lỗi xảy ra khi upload.');
                        });
                }
            }))
        })
    </script>
</body>

</html>