@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
    {{-- Navbar --}}
    <x-navbar />

    {{-- Carousel --}}
    @if (!empty($carousel) && !request('search'))
        <x-carousel.carousel :carousel="$carousel" />
    @endif

    <main class="bg-gradient-to-br from-purple-50 via-pink-50 to-purple-100">
        {{-- Koleksi Memories - Purple Theme --}}
        @if (!request('search'))
            <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-20 relative">
                <!-- Decorative Background Elements -->
                <div class="absolute top-20 left-10 w-32 h-32 bg-purple-200/30 rounded-full blur-3xl"></div>
                <div class="absolute bottom-20 right-10 w-40 h-40 bg-pink-200/30 rounded-full blur-3xl"></div>

                <div data-aos="fade-up" class="text-center mb-10 relative z-10">
                    <div class="inline-flex items-center gap-2 px-5 py-2 bg-gradient-to-r from-purple-100 to-pink-100 border-2 border-purple-300 rounded-full mb-4 shadow-sm">
                        <span class="w-2 h-2 bg-purple-600 rounded-full animate-pulse"></span>
                        <span class="text-xs font-bold text-purple-700 tracking-wide">✨ COLLECTION ✨</span>
                    </div>
                    <h2 class="text-2xl sm:text-3xl lg:text-4xl font-bold bg-gradient-to-r from-purple-600 via-pink-600 to-purple-600 bg-clip-text text-transparent mb-3">
                        추억 컬렉션 • Memory Collection
                    </h2>
                    <p class="text-gray-700 text-sm sm:text-base max-w-2xl mx-auto font-medium">
                        소중한 순간들을 담은 우리의 이야기 💜
                    </p>
                </div>

                {{-- Grid Layout --}}
                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3 sm:gap-4 relative z-10">
                    @foreach ($categories as $category)
                     @php
                            $categoryEmojis = [
                                'movie-kdrama' => '🎬',
                                'cerita' => '📖',
                                'dracin' => '🎭',
                                'memories' => '💭',
                                'romance' => '💕',
                                'horror' => '👻',
                                'action' => '⚡',
                                'comedy' => '😂',
                                'psikopat' => '🔪',
                                '양가' => '🎯',
                                '자스민' => '🌺'
                            ];
                            $emoji = $categoryEmojis[$category->slug] ?? '💫';
                        @endphp
                        <div data-aos="fade-up" data-aos-delay="{{ $loop->index * 30 }}">
                            <a href="{{ route('news.index', $category->slug) }}"
                                class="group block bg-gradient-to-br from-white to-purple-50 rounded-2xl p-4 sm:p-5 border-2 border-purple-200 hover:border-purple-400 hover:shadow-xl hover:-translate-y-1 transition-all duration-300">

                                {{-- Icon --}}
                                <div class="mb-3">
                                    <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-purple-100 to-pink-100 flex items-center justify-center text-2xl group-hover:scale-110 group-hover:rotate-6 transition-transform duration-300 shadow-sm">
                                        {{ $emoji }}
                                    </div>
                                </div>

                                {{-- Title --}}
                                <h3 class="text-sm sm:text-base font-bold text-gray-900 mb-1 group-hover:text-transparent group-hover:bg-clip-text group-hover:bg-gradient-to-r group-hover:from-purple-600 group-hover:to-pink-600 transition-all line-clamp-1">
                                    {{ $category->name }}
                                </h3>

                                {{-- Description --}}
                                <p class="text-xs text-gray-600 line-clamp-2 mb-2 leading-relaxed">
                                    {{ $category->description }}
                                </p>

                                {{-- Indicator --}}
                                <div class="h-1 w-8 bg-gradient-to-r from-purple-500 via-pink-500 to-purple-500 rounded-full group-hover:w-full transition-all duration-300"></div>
                            </a>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

        {{-- Kenangan Terbaru / Hasil Pencarian --}}
        <section class="py-8 -mx-4 sm:-mx-6 lg:-mx-8 px-4 sm:px-6 lg:px-8 bg-gradient-to-br from-purple-100/50 via-pink-100/30 to-purple-100/50 relative">
            <!-- Decorative Elements -->
            <div class="absolute top-10 right-20 w-24 h-24 bg-purple-300/20 rounded-full blur-2xl"></div>
            <div class="absolute bottom-10 left-20 w-32 h-32 bg-pink-300/20 rounded-full blur-2xl"></div>

            <div class="max-w-7xl mx-auto relative z-10">
                <div data-aos="fade-up" class="text-center mb-6">
                    @if (request('search'))
                        <span class="inline-block px-3 py-1 bg-gradient-to-r from-purple-100 to-pink-100 text-purple-700 text-xs font-bold rounded-full mb-2 border-2 border-purple-300">
                            🔍 검색 결과
                        </span>
                        <h2 class="text-xl lg:text-2xl font-bold bg-gradient-to-r from-purple-600 to-pink-600 bg-clip-text text-transparent tracking-tight">
                            "{{ request('search') }}"
                        </h2>
                    @else
                        <div class="inline-flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-purple-500 to-pink-500 rounded-full mb-3 shadow-lg">
                            <span class="text-xl">✨</span>
                            <h2 class="text-lg lg:text-xl font-bold text-white tracking-tight">
                                최신 이야기 • Latest Stories
                            </h2>
                        </div>
                    @endif
                </div>

                @if (!$posts->isEmpty())
                    @if (!request('search'))
                        {{-- Carousel untuk Kenangan Terbaru --}}
                        <div data-aos="fade-up" data-aos-delay="100" class="relative px-12">
                            <div class="overflow-hidden">
                                <div id="newsCarousel" class="flex transition-transform duration-500 ease-out gap-5">
                                    @foreach ($posts as $post)
                                        <div class="w-full sm:w-1/2 lg:w-1/4 flex-shrink-0">
                                            <x-card.news.news-card :post="$post" />
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            {{-- Navigation Buttons --}}
                            <button id="prevBtn"
                                class="absolute left-0 top-1/2 -translate-y-1/2 bg-gradient-to-br from-purple-500 to-pink-500 hover:from-purple-600 hover:to-pink-600 text-white rounded-full p-3 shadow-xl hover:shadow-2xl transition-all duration-300 z-10 group disabled:opacity-50 disabled:cursor-not-allowed hover:scale-110">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                                </svg>
                            </button>

                            <button id="nextBtn"
                                class="absolute right-0 top-1/2 -translate-y-1/2 bg-gradient-to-br from-purple-500 to-pink-500 hover:from-purple-600 hover:to-pink-600 text-white rounded-full p-3 shadow-xl hover:shadow-2xl transition-all duration-300 z-10 group disabled:opacity-50 disabled:cursor-not-allowed hover:scale-110">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                                </svg>
                            </button>
                        </div>

                        {{-- Carousel Scripts --}}
                        <script>
                            document.addEventListener('DOMContentLoaded', function() {
                                const carousel = document.getElementById('newsCarousel');
                                const prevBtn = document.getElementById('prevBtn');
                                const nextBtn = document.getElementById('nextBtn');

                                let currentIndex = 0;
                                const totalItems = {{ $posts->count() }};

                                function getItemsPerView() {
                                    if (window.innerWidth >= 1024) return 4;
                                    if (window.innerWidth >= 640) return 2;
                                    return 1;
                                }

                                let itemsPerView = getItemsPerView();
                                let maxIndex = Math.max(0, totalItems - itemsPerView);

                                window.addEventListener('resize', function() {
                                    itemsPerView = getItemsPerView();
                                    maxIndex = Math.max(0, totalItems - itemsPerView);
                                    currentIndex = Math.min(currentIndex, maxIndex);
                                    updateCarousel();
                                });

                                function updateCarousel() {
                                    const cardWidth = carousel.querySelector('.flex-shrink-0').offsetWidth;
                                    const gap = 20;
                                    const offset = currentIndex * (cardWidth + gap);
                                    carousel.style.transform = `translateX(-${offset}px)`;

                                    prevBtn.disabled = currentIndex === 0;
                                    nextBtn.disabled = currentIndex >= maxIndex;
                                }

                                prevBtn.addEventListener('click', function() {
                                    if (currentIndex > 0) {
                                        currentIndex--;
                                        updateCarousel();
                                    }
                                });

                                nextBtn.addEventListener('click', function() {
                                    if (currentIndex < maxIndex) {
                                        currentIndex++;
                                        updateCarousel();
                                    }
                                });

                                updateCarousel();
                            });
                        </script>
                    @else
                        {{-- Grid untuk Hasil Pencarian --}}
                        <div data-aos="fade-up" data-aos-delay="100"
                            class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                            @foreach ($posts as $post)
                                <x-card.news.news-card :post="$post" />
                            @endforeach
                        </div>
                    @endif
                @else
                    <div data-aos="zoom-in"
                        class="bg-gradient-to-br from-white to-purple-50 rounded-2xl shadow-lg px-6 py-8 text-center max-w-sm mx-auto border-2 border-purple-200">
                        <div class="w-16 h-16 bg-gradient-to-br from-purple-100 to-pink-100 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-sm">
                            <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                @if (request('search'))
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                @else
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                @endif
                            </svg>
                        </div>
                        @if (request('search'))
                            <h3 class="text-base font-bold text-gray-900 mb-1">검색 결과 없음 😢</h3>
                            <p class="text-gray-600 text-sm">다른 키워드를 시도해보세요</p>
                        @else
                            <h3 class="text-base font-bold text-gray-900 mb-1">추억 없음 📭</h3>
                            <p class="text-gray-600 text-sm">곧 새로운 이야기가 올라올 거예요!</p>
                        @endif
                    </div>
                @endif

                @if (request('search'))
                    <div class="mt-6 flex justify-center">
                        {{ $posts->links() }}
                    </div>
                @endif
            </div>
        </section>

       {{-- Welcome & Message Section --}}
@if (!request('search'))
<section class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12 relative" data-aos="fade-up">
    <!-- Background decoration -->
    <div class="absolute top-0 left-1/4 w-40 h-40 bg-purple-300/20 rounded-full blur-3xl"></div>
    <div class="absolute bottom-0 right-1/4 w-40 h-40 bg-pink-300/20 rounded-full blur-3xl"></div>

    <div class="bg-gradient-to-r from-purple-500 via-pink-500 to-purple-500 rounded-3xl p-6 sm:p-8 relative overflow-hidden shadow-2xl hover:shadow-purple-500/50 transition-all duration-300 z-10">
        <!-- Decorative cute elements -->
        <div class="absolute top-0 right-0 w-32 h-32 bg-white/10 rounded-full -translate-y-1/2 translate-x-1/2"></div>
        <div class="absolute bottom-0 left-0 w-24 h-24 bg-white/10 rounded-full translate-y-1/2 -translate-x-1/2"></div>
        <div class="absolute top-1/2 right-1/4 w-3 h-3 bg-white/40 rounded-full animate-pulse"></div>
        <div class="absolute top-1/4 left-1/3 w-2 h-2 bg-white/40 rounded-full animate-pulse delay-100"></div>
        <div class="absolute bottom-1/3 right-1/3 w-2 h-2 bg-white/30 rounded-full animate-pulse delay-200"></div>

        <div class="relative z-10 flex flex-col lg:flex-row items-center justify-between gap-6">
            <!-- Left Side - Welcome -->
            <div class="flex-1 text-center lg:text-left">
                <div class="flex items-center justify-center lg:justify-start gap-3 mb-3">
                    <span class="text-4xl animate-bounce">👋</span>
                    <h3 class="text-2xl sm:text-3xl font-bold text-white drop-shadow-lg">
                        환영해요! 💜
                    </h3>
                </div>

                <p class="text-white/95 text-sm sm:text-base mb-2 font-semibold">
                    Welcome to <span class="font-extrabold text-yellow-200">Swet Hero</span> ✨
                </p>

                <p class="text-white/85 text-xs sm:text-sm leading-relaxed">
                    소중한 추억을 함께 나누는 특별한 공간이에요 🌟
                </p>
            </div>

            <!-- Divider -->
            <div class="hidden lg:block w-px h-24 bg-white/30"></div>
            <div class="lg:hidden w-full h-px bg-white/30"></div>

            <!-- Right Side - Message CTA -->
            <div class="flex-1 text-center lg:text-right">
                <div class="flex items-center justify-center lg:justify-end gap-3 mb-3">
                    <span class="text-4xl animate-bounce delay-150">💌</span>
                    <h3 class="text-2xl sm:text-3xl font-bold text-white drop-shadow-lg">
                        메시지 보내기!
                    </h3>
                </div>

                <p class="text-white/95 text-sm sm:text-base mb-4 font-semibold">
                    특별한 고백이나 이야기를 남겨주세요 💝
                </p>

                <a href="{{ route('confes.index') }}"
                    class="inline-flex items-center gap-2 px-6 py-3 bg-white text-purple-600 rounded-full font-bold text-sm hover:bg-yellow-100 hover:scale-105 hover:-translate-y-1 transition-all duration-300 shadow-xl hover:shadow-2xl">
                    <span>✍️ 메시지 쓰러가기</span>
                    <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                    </svg>
                </a>
            </div>
        </div>
    </div>
</section>

{{-- Photobox Section --}}
<section class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8 relative" data-aos="fade-up" data-aos-delay="100">
    <!-- Background decoration -->
    <div class="absolute top-1/2 left-0 w-36 h-36 bg-blue-300/20 rounded-full blur-3xl"></div>
    <div class="absolute top-1/2 right-0 w-36 h-36 bg-cyan-300/20 rounded-full blur-3xl"></div>

    <div class="bg-gradient-to-r from-cyan-400 via-blue-400 to-purple-400 rounded-3xl p-6 sm:p-8 relative overflow-hidden shadow-2xl hover:shadow-blue-500/50 transition-all duration-300 z-10 group">
        <!-- Decorative camera flashes -->
        <div class="absolute top-4 right-4 w-4 h-4 bg-yellow-300 rounded-full animate-ping"></div>
        <div class="absolute top-8 right-12 w-3 h-3 bg-yellow-200 rounded-full animate-ping delay-150"></div>
        <div class="absolute bottom-4 left-4 w-3 h-3 bg-white/60 rounded-full animate-pulse"></div>

        <!-- Film strip decoration -->
        <div class="absolute left-0 top-0 bottom-0 w-8 bg-black/20 flex flex-col justify-around py-4">
            <div class="w-4 h-3 bg-white/30 rounded-sm mx-auto"></div>
            <div class="w-4 h-3 bg-white/30 rounded-sm mx-auto"></div>
            <div class="w-4 h-3 bg-white/30 rounded-sm mx-auto"></div>
            <div class="w-4 h-3 bg-white/30 rounded-sm mx-auto"></div>
            <div class="w-4 h-3 bg-white/30 rounded-sm mx-auto"></div>
        </div>

        <div class="relative z-10 ml-0 sm:ml-6">
            <div class="flex flex-col lg:flex-row items-center justify-between gap-6">
                <!-- Left Side - Photobox Info -->
                <div class="flex-1 text-center lg:text-left">
                    <div class="flex items-center justify-center lg:justify-start gap-3 mb-3">
                        <span class="text-4xl animate-bounce">📸</span>
                        <h3 class="text-2xl sm:text-3xl font-bold text-white drop-shadow-lg">
                            포토박스 타임! 📷
                        </h3>
                    </div>

                    <p class="text-white/95 text-sm sm:text-base mb-2 font-semibold">
                        Abadikan momen spesialmu sekarang! ✨
                    </p>

                    <p class="text-white/90 text-xs sm:text-sm leading-relaxed mb-4">
                        Bikin foto keren dengan berbagai filter & sticker lucu 🎨<br class="hidden sm:block">
                        Langsung simpan ke galeri memory kita! 💫
                    </p>

                    <div class="flex flex-wrap items-center justify-center lg:justify-start gap-2 text-xs text-white/80">
                        <span class="px-3 py-1 bg-white/20 rounded-full backdrop-blur-sm">🎭 Fun Filters</span>
                        <span class="px-3 py-1 bg-white/20 rounded-full backdrop-blur-sm">🎪 Cute Stickers</span>
                        <span class="px-3 py-1 bg-white/20 rounded-full backdrop-blur-sm">🎨 Free Edit</span>
                    </div>
                </div>

                <!-- Divider -->
                <div class="hidden lg:block w-px h-32 bg-white/30"></div>
                <div class="lg:hidden w-full h-px bg-white/30"></div>

                <!-- Right Side - CTA Button -->
                <div class="flex-1 flex flex-col items-center lg:items-end">
                    <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-4 mb-4 border-2 border-white/30">
                        <div class="flex items-center gap-2 mb-2">
                            <span class="text-2xl">🎬</span>
                            <p class="text-white font-bold text-sm">Say Cheese!</p>
                        </div>
                        <p class="text-white/90 text-xs">
                            3... 2... 1... SMILE! 😄
                        </p>
                    </div>

                    <a href="{{ route('photobox') }}"
                        class="inline-flex items-center gap-3 px-8 py-4 bg-white text-blue-600 rounded-full font-bold text-base hover:bg-yellow-100 hover:scale-110 hover:-translate-y-1 transition-all duration-300 shadow-2xl hover:shadow-yellow-400/50 group">
                        <span class="text-2xl group-hover:rotate-12 transition-transform">📸</span>
                        <span>포토 찍으러 가기!</span>
                        <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                        </svg>
                    </a>

                    <p class="text-white/70 text-xs mt-3 animate-pulse">
                        ⚡ Cepetan sebelum kehabisan slot!
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>
@endif
        {{-- Quote Section --}}
        @if (!request('search'))
        <section class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-16 mb-10 relative" data-aos="fade-up">
            <!-- Background decoration -->
            <div class="absolute top-1/2 left-10 w-32 h-32 bg-purple-300/20 rounded-full blur-3xl"></div>
            <div class="absolute top-1/2 right-10 w-32 h-32 bg-pink-300/20 rounded-full blur-3xl"></div>

            <div class="bg-gradient-to-br from-purple-100 via-pink-100 to-purple-100 rounded-3xl p-8 sm:p-10 border-2 border-purple-300 relative shadow-xl hover:shadow-2xl transition-all duration-300 z-10">
                <!-- Top accent -->
                <div class="absolute top-0 left-1/2 -translate-x-1/2 w-24 h-1.5 bg-gradient-to-r from-purple-500 via-pink-500 to-purple-500 rounded-full shadow-lg"></div>

                <!-- Decorative corners -->
                <div class="absolute top-3 left-3 w-3 h-3 bg-purple-400 rounded-full animate-pulse"></div>
                <div class="absolute top-3 right-3 w-3 h-3 bg-pink-400 rounded-full animate-pulse delay-100"></div>
                <div class="absolute bottom-3 left-3 w-3 h-3 bg-pink-400 rounded-full animate-pulse delay-200"></div>
                <div class="absolute bottom-3 right-3 w-3 h-3 bg-purple-400 rounded-full animate-pulse delay-300"></div>

                <div class="text-center pt-6">
                    <div class="mb-6">
                        <div class="w-16 h-16 bg-gradient-to-br from-purple-200 to-pink-200 rounded-2xl flex items-center justify-center mx-auto mb-3 shadow-lg">
                            <svg class="w-8 h-8 text-purple-600" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z"/>
                            </svg>
                        </div>
                    </div>

                    <p class="text-base sm:text-lg font-bold text-gray-800 mb-4 leading-relaxed">
                        네가 한 행동엔 반드시 결과가 따라와
                    </p>

                    <div class="flex items-center justify-center gap-2 mb-4">
                        <div class="w-16 h-px bg-gradient-to-r from-transparent via-purple-400 to-transparent"></div>
                        <span class="text-purple-400">✨</span>
                        <div class="w-16 h-px bg-gradient-to-r from-transparent via-pink-400 to-transparent"></div>
                    </div>

                    <p class="text-sm sm:text-base text-gray-700 leading-relaxed font-medium">
                        "Setiap aksi punya reaksi yang sama besar<br class="hidden sm:block">
                        dan berlawanan arah"
                    </p>

                    <div class="flex items-center justify-center gap-2 mt-6">
                        <div class="w-2 h-2 rounded-full bg-purple-400 animate-bounce"></div>
                        <div class="w-2 h-2 rounded-full bg-pink-400 animate-bounce delay-100"></div>
                        <div class="w-2 h-2 rounded-full bg-purple-400 animate-bounce delay-200"></div>
                    </div>
                </div>
            </div>
        </section>
        @endif
    </main>

    {{-- Footer --}}
    <x-footer />

    <style>
        /* Animation delays */
        .delay-100 { animation-delay: 100ms; }
        .delay-150 { animation-delay: 150ms; }
        .delay-200 { animation-delay: 200ms; }
        .delay-300 { animation-delay: 300ms; }
    </style>
@endsection
