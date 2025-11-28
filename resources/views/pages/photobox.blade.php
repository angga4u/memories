@extends('layouts.app')

@section('title', 'Photobox • 포토박스')

@section('content')
    <x-navbar />

    <main class="bg-gradient-to-br from-gray-50 to-purple-50 min-h-screen py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Header -->
            <div class="text-center mb-6">
                <div class="inline-flex items-center gap-2 px-4 py-2 bg-white rounded-full shadow-sm border border-purple-200 mb-3">
                    <span class="text-xl">📷</span>
                    <span class="text-sm font-semibold text-gray-700">포토박스 • Photobox</span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-2">
                    Virtual Photo Booth
                </h1>
                <p class="text-gray-600 text-sm">
                    Ambil foto dengan berbagai filter dan frame aesthetic
                </p>
            </div>

            <!-- Main Card -->
            <div class="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden">

                <!-- Camera Section - Compact -->
                <div class="relative bg-gray-900 p-3">
                    <div id="cameraView" class="relative aspect-video max-h-[350px] bg-gray-800 flex items-center justify-center rounded-lg overflow-hidden">

                        <!-- Video Element -->
                        <video id="video" autoplay playsinline class="w-full h-full object-cover hidden"></video>

                        <!-- Canvas -->
                        <canvas id="canvas" class="hidden"></canvas>

                        <!-- Placeholder -->
                        <div id="placeholder" class="flex flex-col items-center gap-3 text-gray-400">
                            <svg class="w-16 h-16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                      d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                      d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <p class="text-sm font-medium">Camera Ready</p>
                        </div>

                        <!-- Captured Photo -->
                        <img id="capturedPhoto" class="w-full h-full object-cover hidden" alt="Captured">

                        <!-- Frame Overlay -->
                        <div id="frameOverlay" class="absolute inset-0 pointer-events-none"></div>
                    </div>

                    <!-- Status -->
                    <div id="cameraStatus" class="hidden absolute top-5 left-5 px-3 py-1 bg-red-500 rounded-full flex items-center gap-1.5 shadow-lg">
                        <span class="w-1.5 h-1.5 bg-white rounded-full animate-pulse"></span>
                        <span class="text-xs text-white font-medium">REC</span>
                    </div>

                    <!-- Capture Button Overlay - Di tengah bawah kamera -->
                    <div id="captureOverlay" class="hidden absolute bottom-6 left-1/2 transform -translate-x-1/2">
                        <button onclick="capturePhoto()"
                                class="w-16 h-16 bg-white hover:bg-gray-100 rounded-full flex items-center justify-center shadow-xl border-4 border-purple-500 transition-all hover:scale-110">
                            <div class="w-12 h-12 bg-purple-600 rounded-full"></div>
                        </button>
                    </div>
                </div>

                <!-- Controls -->
                <div class="p-4 space-y-4 bg-gray-50">

                    <!-- Frames -->
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-2">🖼️ Frames</label>
                        <div class="grid grid-cols-4 sm:grid-cols-8 gap-2">
                            <button onclick="selectFrame('none')" class="frame-btn group aspect-square rounded-lg border-2 border-gray-200 hover:border-purple-400 p-1.5 transition-all bg-white active">
                                <div class="w-full h-full bg-gray-100 rounded flex items-center justify-center text-lg">
                                    ✨
                                </div>
                                <p class="text-[10px] mt-0.5 text-gray-600">None</p>
                            </button>
                            <button onclick="selectFrame('hearts')" class="frame-btn group aspect-square rounded-lg border-2 border-gray-200 hover:border-purple-400 p-1.5 transition-all bg-white">
                                <div class="w-full h-full bg-pink-50 rounded flex items-center justify-center text-lg">
                                    💕
                                </div>
                                <p class="text-[10px] mt-0.5 text-gray-600">Hearts</p>
                            </button>
                            <button onclick="selectFrame('stars')" class="frame-btn group aspect-square rounded-lg border-2 border-gray-200 hover:border-purple-400 p-1.5 transition-all bg-white">
                                <div class="w-full h-full bg-yellow-50 rounded flex items-center justify-center text-lg">
                                    ⭐
                                </div>
                                <p class="text-[10px] mt-0.5 text-gray-600">Stars</p>
                            </button>
                            <button onclick="selectFrame('flowers')" class="frame-btn group aspect-square rounded-lg border-2 border-gray-200 hover:border-purple-400 p-1.5 transition-all bg-white">
                                <div class="w-full h-full bg-purple-50 rounded flex items-center justify-center text-lg">
                                    🌸
                                </div>
                                <p class="text-[10px] mt-0.5 text-gray-600">Flowers</p>
                            </button>
                            <button onclick="selectFrame('kawaii')" class="frame-btn group aspect-square rounded-lg border-2 border-gray-200 hover:border-purple-400 p-1.5 transition-all bg-white">
                                <div class="w-full h-full bg-blue-50 rounded flex items-center justify-center text-lg">
                                    🐰
                                </div>
                                <p class="text-[10px] mt-0.5 text-gray-600">Kawaii</p>
                            </button>
                            <button onclick="selectFrame('party')" class="frame-btn group aspect-square rounded-lg border-2 border-gray-200 hover:border-purple-400 p-1.5 transition-all bg-white">
                                <div class="w-full h-full bg-green-50 rounded flex items-center justify-center text-lg">
                                    🎉
                                </div>
                                <p class="text-[10px] mt-0.5 text-gray-600">Party</p>
                            </button>
                            <button onclick="selectFrame('rainbow')" class="frame-btn group aspect-square rounded-lg border-2 border-gray-200 hover:border-purple-400 p-1.5 transition-all bg-white">
                                <div class="w-full h-full bg-gradient-to-br from-red-50 via-yellow-50 to-blue-50 rounded flex items-center justify-center text-lg">
                                    🌈
                                </div>
                                <p class="text-[10px] mt-0.5 text-gray-600">Rainbow</p>
                            </button>
                            <button onclick="selectFrame('sparkle')" class="frame-btn group aspect-square rounded-lg border-2 border-gray-200 hover:border-purple-400 p-1.5 transition-all bg-white">
                                <div class="w-full h-full bg-gradient-to-br from-purple-50 to-pink-50 rounded flex items-center justify-center text-lg">
                                    ✨
                                </div>
                                <p class="text-[10px] mt-0.5 text-gray-600">Sparkle</p>
                            </button>
                        </div>
                    </div>

                    <!-- Filters -->
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-2">🎨 Filters</label>
                        <div class="flex flex-wrap gap-2">
                            <button onclick="applyFilter('none')" class="filter-btn px-3 py-1.5 rounded-lg bg-purple-100 hover:bg-purple-200 text-xs font-medium text-gray-700 transition-all active">
                                Normal
                            </button>
                            <button onclick="applyFilter('grayscale')" class="filter-btn px-3 py-1.5 rounded-lg bg-gray-100 hover:bg-gray-200 text-xs font-medium text-gray-700 transition-all">
                                B&W
                            </button>
                            <button onclick="applyFilter('sepia')" class="filter-btn px-3 py-1.5 rounded-lg bg-gray-100 hover:bg-gray-200 text-xs font-medium text-gray-700 transition-all">
                                Vintage
                            </button>
                            <button onclick="applyFilter('contrast')" class="filter-btn px-3 py-1.5 rounded-lg bg-gray-100 hover:bg-gray-200 text-xs font-medium text-gray-700 transition-all">
                                Vivid
                            </button>
                            <button onclick="applyFilter('brightness')" class="filter-btn px-3 py-1.5 rounded-lg bg-gray-100 hover:bg-gray-200 text-xs font-medium text-gray-700 transition-all">
                                Bright
                            </button>
                            <button onclick="applyFilter('soft')" class="filter-btn px-3 py-1.5 rounded-lg bg-gray-100 hover:bg-gray-200 text-xs font-medium text-gray-700 transition-all">
                                Soft
                            </button>
                            <button onclick="applyFilter('dreamy')" class="filter-btn px-3 py-1.5 rounded-lg bg-gray-100 hover:bg-gray-200 text-xs font-medium text-gray-700 transition-all">
                                Dreamy
                            </button>
                            <button onclick="applyFilter('cool')" class="filter-btn px-3 py-1.5 rounded-lg bg-gray-100 hover:bg-gray-200 text-xs font-medium text-gray-700 transition-all">
                                Cool
                            </button>
                            <button onclick="applyFilter('warm')" class="filter-btn px-3 py-1.5 rounded-lg bg-gray-100 hover:bg-gray-200 text-xs font-medium text-gray-700 transition-all">
                                Warm
                            </button>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex gap-2">
                        <button id="startCamera" onclick="startCamera()"
                                class="flex-1 flex items-center justify-center gap-2 px-4 py-2.5 bg-purple-600 hover:bg-purple-700 text-white rounded-lg text-sm font-semibold transition-all">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" />
                            </svg>
                            Start Camera
                        </button>

                        <button id="retakeBtn" onclick="retakePhoto()"
                                class="hidden flex-1 flex items-center justify-center gap-2 px-4 py-2.5 bg-gray-600 hover:bg-gray-700 text-white rounded-lg text-sm font-semibold transition-all">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                            </svg>
                            Retake
                        </button>

                        <button id="downloadBtn" onclick="downloadPhoto()"
                                class="hidden flex-1 flex items-center justify-center gap-2 px-4 py-2.5 bg-green-600 hover:bg-green-700 text-white rounded-lg text-sm font-semibold transition-all">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                            </svg>
                            Download
                        </button>
                    </div>

                    <!-- Tips -->
                    <div class="flex items-start gap-2 p-3 bg-purple-50 rounded-lg border border-purple-100">
                        <svg class="w-4 h-4 text-purple-600 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <div class="text-xs text-purple-800">
                            <p class="font-semibold mb-0.5">Tips:</p>
                            <p class="text-purple-700">Pastikan pencahayaan cukup untuk hasil terbaik. Gunakan filter dan frame untuk tampilan lebih aesthetic.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <x-footer />
@endsection

@push('scripts')
<script>
    let videoStream = null;
    let currentFilter = 'none';
    let currentFrame = 'none';
    let capturedImageData = null;

    const video = document.getElementById('video');
    const canvas = document.getElementById('canvas');
    const placeholder = document.getElementById('placeholder');
    const capturedPhoto = document.getElementById('capturedPhoto');
    const cameraStatus = document.getElementById('cameraStatus');
    const frameOverlay = document.getElementById('frameOverlay');
    const captureOverlay = document.getElementById('captureOverlay');
    const startCameraBtn = document.getElementById('startCamera');
    const retakeBtn = document.getElementById('retakeBtn');
    const downloadBtn = document.getElementById('downloadBtn');

    // Filters
    const filters = {
        'none': '',
        'grayscale': 'grayscale(100%)',
        'sepia': 'sepia(80%)',
        'contrast': 'contrast(150%) saturate(150%)',
        'brightness': 'brightness(120%)',
        'soft': 'brightness(110%) contrast(90%) saturate(120%)',
        'dreamy': 'brightness(110%) contrast(85%) saturate(130%) blur(0.5px)',
        'cool': 'brightness(105%) contrast(110%) saturate(110%) hue-rotate(10deg)',
        'warm': 'brightness(105%) contrast(105%) saturate(130%) sepia(20%)'
    };

    // Frames
    const frames = {
        'none': '',
        'hearts': `
            <div class="absolute top-2 left-2 text-3xl">💕</div>
            <div class="absolute top-2 right-2 text-3xl">💕</div>
            <div class="absolute bottom-2 left-2 text-3xl">💕</div>
            <div class="absolute bottom-2 right-2 text-3xl">💕</div>
            <div class="absolute top-1/2 left-4 text-2xl opacity-60">💖</div>
            <div class="absolute top-1/2 right-4 text-2xl opacity-60">💖</div>
        `,
        'stars': `
            <div class="absolute top-2 left-2 text-3xl">⭐</div>
            <div class="absolute top-2 right-2 text-3xl">⭐</div>
            <div class="absolute bottom-2 left-2 text-3xl">⭐</div>
            <div class="absolute bottom-2 right-2 text-3xl">⭐</div>
            <div class="absolute top-1/4 left-1/4 text-2xl opacity-70">✨</div>
            <div class="absolute bottom-1/4 right-1/4 text-2xl opacity-70">✨</div>
        `,
        'flowers': `
            <div class="absolute top-1 left-1 text-3xl">🌸</div>
            <div class="absolute top-1 right-1 text-3xl">🌸</div>
            <div class="absolute bottom-1 left-1 text-3xl">🌸</div>
            <div class="absolute bottom-1 right-1 text-3xl">🌸</div>
            <div class="absolute top-1/3 left-6 text-2xl opacity-60">🌺</div>
            <div class="absolute bottom-1/3 right-6 text-2xl opacity-60">🌺</div>
            <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 text-xl opacity-30">🌼</div>
        `,
        'kawaii': `
            <div class="absolute top-2 left-2 text-3xl">🐰</div>
            <div class="absolute top-2 right-2 text-3xl">🐻</div>
            <div class="absolute bottom-2 left-2 text-3xl">🐱</div>
            <div class="absolute bottom-2 right-2 text-3xl">🐼</div>
            <div class="absolute top-1/3 left-1/3 text-xl opacity-50">🎀</div>
            <div class="absolute bottom-1/3 right-1/3 text-xl opacity-50">🎀</div>
        `,
        'party': `
            <div class="absolute top-2 left-2 text-3xl">🎉</div>
            <div class="absolute top-2 right-2 text-3xl">🎊</div>
            <div class="absolute bottom-2 left-2 text-3xl">🎈</div>
            <div class="absolute bottom-2 right-2 text-3xl">🎁</div>
            <div class="absolute top-1/2 left-8 text-2xl opacity-60">🎵</div>
            <div class="absolute top-1/2 right-8 text-2xl opacity-60">🎶</div>
        `,
        'rainbow': `
            <div class="absolute top-3 left-3 text-2xl">🌈</div>
            <div class="absolute top-3 right-3 text-2xl">🌈</div>
            <div class="absolute bottom-3 left-3 text-2xl">🌈</div>
            <div class="absolute bottom-3 right-3 text-2xl">🌈</div>
            <div class="absolute top-1/4 left-1/2 transform -translate-x-1/2 text-3xl opacity-40">☁️</div>
            <div class="absolute bottom-1/4 left-1/2 transform -translate-x-1/2 text-3xl opacity-40">☁️</div>
            <div class="absolute top-1/2 left-6 text-xl">✨</div>
            <div class="absolute top-1/2 right-6 text-xl">✨</div>
        `,
        'sparkle': `
            <div class="absolute top-4 left-4 text-3xl">✨</div>
            <div class="absolute top-4 right-4 text-3xl">✨</div>
            <div class="absolute bottom-4 left-4 text-3xl">✨</div>
            <div class="absolute bottom-4 right-4 text-3xl">✨</div>
            <div class="absolute top-1/4 left-1/3 text-2xl opacity-60">⭐</div>
            <div class="absolute top-1/4 right-1/3 text-2xl opacity-60">⭐</div>
            <div class="absolute bottom-1/4 left-1/3 text-2xl opacity-60">💫</div>
            <div class="absolute bottom-1/4 right-1/3 text-2xl opacity-60">💫</div>
            <div class="absolute top-1/2 left-1/4 text-xl opacity-40">✨</div>
            <div class="absolute top-1/2 right-1/4 text-xl opacity-40">✨</div>
        `
    };

    async function startCamera() {
        try {
            videoStream = await navigator.mediaDevices.getUserMedia({
                video: {
                    facingMode: 'user',
                    width: { ideal: 1280 },
                    height: { ideal: 720 }
                }
            });

            video.srcObject = videoStream;
            video.classList.remove('hidden');
            placeholder.classList.add('hidden');
            cameraStatus.classList.remove('hidden');
            captureOverlay.classList.remove('hidden');

            startCameraBtn.classList.add('hidden');

            if(typeof notyf !== 'undefined') {
                notyf.success('Camera started!');
            }
        } catch (error) {
            console.error('Error accessing camera:', error);
            if(typeof notyf !== 'undefined') {
                notyf.error('Cannot access camera. Please check permissions.');
            }
        }
    }

    function selectFrame(frameName) {
        currentFrame = frameName;
        frameOverlay.innerHTML = frames[frameName];

        // Update active state
        document.querySelectorAll('.frame-btn').forEach(btn => {
            btn.classList.remove('active', 'border-purple-500', 'ring-2', 'ring-purple-200');
            btn.classList.add('border-gray-200');
        });
        event.target.closest('.frame-btn').classList.add('active', 'border-purple-500', 'ring-2', 'ring-purple-200');
        event.target.closest('.frame-btn').classList.remove('border-gray-200');
    }

    function applyFilter(filterName) {
        currentFilter = filterName;
        video.style.filter = filters[filterName];

        // Update active state
        document.querySelectorAll('.filter-btn').forEach(btn => {
            btn.classList.remove('active', 'bg-purple-600', 'text-white');
            btn.classList.add('bg-gray-100', 'text-gray-700');
        });
        event.target.classList.add('active', 'bg-purple-600', 'text-white');
        event.target.classList.remove('bg-gray-100', 'text-gray-700');
    }

    function capturePhoto() {
        canvas.width = video.videoWidth;
        canvas.height = video.videoHeight;

        const ctx = canvas.getContext('2d');

        // Flip the canvas horizontally to fix mirror effect
        ctx.translate(canvas.width, 0);
        ctx.scale(-1, 1);

        ctx.filter = filters[currentFilter];
        ctx.drawImage(video, 0, 0, canvas.width, canvas.height);

        // Reset transform
        ctx.setTransform(1, 0, 0, 1, 0, 0);

        if (currentFrame !== 'none') {
            drawFrameOnCanvas(ctx, currentFrame, canvas.width, canvas.height);
        }

        capturedImageData = canvas.toDataURL('image/png');
        capturedPhoto.src = capturedImageData;

        video.classList.add('hidden');
        capturedPhoto.classList.remove('hidden');
        cameraStatus.classList.add('hidden');
        captureOverlay.classList.add('hidden');

        retakeBtn.classList.remove('hidden');
        downloadBtn.classList.remove('hidden');

        if(typeof notyf !== 'undefined') {
            notyf.success('Photo captured!');
        }
    }

    function drawFrameOnCanvas(ctx, frameName, width, height) {
        const emojiSize = Math.min(width, height) * 0.06;
        ctx.font = `${emojiSize}px Arial`;

        const margin = emojiSize * 0.3;
        const smallSize = emojiSize * 0.7;

        switch(frameName) {
            case 'hearts':
                ctx.fillText('💕', margin, emojiSize + margin);
                ctx.fillText('💕', width - emojiSize - margin, emojiSize + margin);
                ctx.fillText('💕', margin, height - margin);
                ctx.fillText('💕', width - emojiSize - margin, height - margin);
                ctx.globalAlpha = 0.6;
                ctx.font = `${smallSize}px Arial`;
                ctx.fillText('💖', emojiSize * 2, height / 2);
                ctx.fillText('💖', width - emojiSize * 2.5, height / 2);
                ctx.globalAlpha = 1.0;
                break;
            case 'stars':
                ctx.fillText('⭐', margin, emojiSize + margin);
                ctx.fillText('⭐', width - emojiSize - margin, emojiSize + margin);
                ctx.fillText('⭐', margin, height - margin);
                ctx.fillText('⭐', width - emojiSize - margin, height - margin);
                ctx.globalAlpha = 0.7;
                ctx.font = `${smallSize}px Arial`;
                ctx.fillText('✨', width / 4, height / 4);
                ctx.fillText('✨', width * 3 / 4, height * 3 / 4);
                ctx.globalAlpha = 1.0;
                break;
            case 'flowers':
                ctx.fillText('🌸', margin, emojiSize + margin);
                ctx.fillText('🌸', width - emojiSize - margin, emojiSize + margin);
                ctx.fillText('🌸', margin, height - margin);
                ctx.fillText('🌸', width - emojiSize - margin, height - margin);
                ctx.globalAlpha = 0.6;
                ctx.font = `${smallSize}px Arial`;
                ctx.fillText('🌺', emojiSize * 3, height / 3);
                ctx.fillText('🌺', width - emojiSize * 3.5, height * 2 / 3);
                ctx.globalAlpha = 0.3;
                ctx.fillText('🌼', width / 2 - emojiSize / 2, height / 2);
                ctx.globalAlpha = 1.0;
                break;
            case 'kawaii':
                ctx.fillText('🐰', margin, emojiSize + margin);
                ctx.fillText('🐻', width - emojiSize - margin, emojiSize + margin);
                ctx.fillText('🐱', margin, height - margin);
                ctx.fillText('🐼', width - emojiSize - margin, height - margin);
                ctx.globalAlpha = 0.5;
                ctx.font = `${smallSize * 0.8}px Arial`;
                ctx.fillText('🎀', width / 3, height / 3);
                ctx.fillText('🎀', width * 2 / 3, height * 2 / 3);
                ctx.globalAlpha = 1.0;
                break;
            case 'party':
                ctx.fillText('🎉', margin, emojiSize + margin);
                ctx.fillText('🎊', width - emojiSize - margin, emojiSize + margin);
                ctx.fillText('🎈', margin, height - margin);
                ctx.fillText('🎁', width - emojiSize - margin, height - margin);
                ctx.globalAlpha = 0.6;
                ctx.font = `${smallSize}px Arial`;
                ctx.fillText('🎵', emojiSize * 4, height / 2);
                ctx.fillText('🎶', width - emojiSize * 4.5, height / 2);
                ctx.globalAlpha = 1.0;
                break;
            case 'rainbow':
                ctx.font = `${smallSize}px Arial`;
                ctx.fillText('🌈', emojiSize, emojiSize * 1.5);
                ctx.fillText('🌈', width - emojiSize * 1.8, emojiSize * 1.5);
                ctx.fillText('🌈', emojiSize, height - emojiSize * 0.8);
                ctx.fillText('🌈', width - emojiSize * 1.8, height - emojiSize * 0.8);
                ctx.globalAlpha = 0.4;
                ctx.font = `${emojiSize}px Arial`;
                ctx.fillText('☁️', width / 2 - emojiSize / 2, height / 4);
                ctx.fillText('☁️', width / 2 - emojiSize / 2, height * 3 / 4);
                ctx.globalAlpha = 1.0;
                ctx.font = `${smallSize * 0.7}px Arial`;
                ctx.fillText('✨', emojiSize * 3, height / 2);
                ctx.fillText('✨', width - emojiSize * 3.5, height / 2);
                break;
            case 'sparkle':
                ctx.fillText('✨', emojiSize * 2, emojiSize * 2);
                ctx.fillText('✨', width - emojiSize * 2.5, emojiSize * 2);
                ctx.fillText('✨', emojiSize * 2, height - emojiSize * 1.5);
                ctx.fillText('✨', width - emojiSize * 2.5, height - emojiSize * 1.5);
                ctx.globalAlpha = 0.6;
                ctx.font = `${smallSize}px Arial`;
                ctx.fillText('⭐', width / 3, height / 4);
                ctx.fillText('⭐', width * 2 / 3, height / 4);
                ctx.fillText('💫', width / 3, height * 3 / 4);
                ctx.fillText('💫', width * 2 / 3, height * 3 / 4);
                ctx.globalAlpha = 0.4;
                ctx.font = `${smallSize * 0.7}px Arial`;
                ctx.fillText('✨', width / 4, height / 2);
                ctx.fillText('✨', width * 3 / 4, height / 2);
                ctx.globalAlpha = 1.0;
                break;
        }
    }

    function retakePhoto() {
        video.classList.remove('hidden');
        capturedPhoto.classList.add('hidden');
        cameraStatus.classList.remove('hidden');
        captureOverlay.classList.remove('hidden');

        retakeBtn.classList.add('hidden');
        downloadBtn.classList.add('hidden');
    }

    function downloadPhoto() {
        if (!capturedImageData) return;

        const link = document.createElement('a');
        link.download = `photobox-${Date.now()}.png`;
        link.href = capturedImageData;
        link.click();

        if(typeof notyf !== 'undefined') {
            notyf.success('Photo downloaded!');
        }
    }

    // Cleanup
    window.addEventListener('beforeunload', () => {
        if (videoStream) {
            videoStream.getTracks().forEach(track => track.stop());
        }
    });
</script>

<style>
    .filter-btn.active {
        @apply bg-purple-600 text-white;
    }

    .frame-btn.active {
        @apply border-purple-500 ring-2 ring-purple-200;
    }

    #video {
        transform: scaleX(-1) !important;
    }

    #capturedPhoto {
        transform: scaleX(1) !important;
    }
</style>
@endpush
