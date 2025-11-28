@extends('layouts.app')

@section('title', $category->name)

@section('content')
    <x-navbar :category="$category" />

    @if (!empty($carousel))
        <x-carousel.carousel :carousel="$carousel" />
    @endif

    <main class="bg-gradient-to-br from-purple-50 via-pink-50 to-violet-50 min-h-screen">
        <!-- Category Header -->
        <div class="bg-white border-b-4 border-purple-200 shadow-sm">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12">
                <div class="flex items-center gap-4 mb-3">
                    <div class="w-3 h-16 bg-gradient-to-b from-purple-400 via-pink-400 to-violet-500 rounded-full shadow-lg animate-pulse"></div>
                    <h1 class="text-3xl sm:text-5xl font-bold bg-gradient-to-r from-purple-600 via-pink-500 to-violet-600 bg-clip-text text-transparent">
                        ✨ {{ $category->name }} ✨
                    </h1>
                </div>
                <p class="text-base text-purple-400 ml-7 font-medium">💜 주요 콘텐츠 • Featured Content 💜</p>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 lg:py-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">

                <!-- MAIN CONTENT -->
                <div class="lg:col-span-8 space-y-8">
                    <!-- FEATURED POST -->
                    @if (!is_null($featuredPosts))
                        <section>
                            <div class="flex items-center gap-2 mb-4 bg-gradient-to-r from-purple-100 to-pink-100 p-3 rounded-2xl border-2 border-purple-200">
                                <span class="text-2xl">⭐</span>
                                <h2 class="text-lg font-bold bg-gradient-to-r from-purple-600 to-pink-600 bg-clip-text text-transparent">주요 게시물 • Featured</h2>
                            </div>
                            <x-card.news.news-card :post="$featuredPosts" />
                        </section>
                    @endif

                    <!-- LATEST POSTS -->
                    <section>
                        <div class="flex items-center justify-between mb-5 bg-gradient-to-r from-violet-100 to-purple-100 p-3 rounded-2xl border-2 border-purple-200">
                            <div class="flex items-center gap-2">
                                <span class="text-2xl">✨</span>
                                <h2 class="text-lg font-bold bg-gradient-to-r from-violet-600 to-purple-600 bg-clip-text text-transparent">최신 게시물 • Latest Posts</h2>
                            </div>
                            <span class="text-xs font-semibold text-purple-500 bg-white px-3 py-1 rounded-full shadow-sm">{{ $posts->total() }} posts 💫</span>
                        </div>

                        @if (!$posts->isEmpty())
                            <!-- Grid Layout -->
                            <div class="space-y-4">
                                @foreach ($posts as $post)
                                    <article class="bg-white rounded-2xl border-2 border-purple-100 overflow-hidden hover:shadow-xl hover:border-purple-300 hover:-translate-y-1 transition-all duration-300">
                                        <a href="{{ route('news.show', [$post->category->slug, $post->slug]) }}" class="flex flex-col sm:flex-row">
                                            <!-- Thumbnail -->
                                            <div class="relative sm:w-64 h-40 sm:h-auto flex-shrink-0 bg-gradient-to-br from-purple-100 to-pink-100">
                                                <img src="{{ asset("storage/$post->thumbnail") }}"
                                                     alt="{{ $post->title }}"
                                                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                                <div class="absolute top-2 right-2 bg-white/90 backdrop-blur-sm rounded-full px-2 py-1">
                                                    <span class="text-xs">💜</span>
                                                </div>
                                            </div>

                                            <!-- Content -->
                                            <div class="flex-1 p-5">
                                                <div class="flex items-center gap-2 mb-2">
                                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-gradient-to-r from-purple-100 to-pink-100 text-purple-700 border border-purple-200">
                                                        🌸 {{ $post->category->name }}
                                                    </span>
                                                    <span class="text-xs text-purple-300">✦</span>
                                                    <time class="text-xs text-purple-400 font-medium">{{ $post->published_at->format('d M Y') }}</time>
                                                </div>

                                                <h3 class="text-base sm:text-lg font-bold text-gray-800 hover:text-purple-600 transition-colors mb-2 line-clamp-2">
                                                    {{ $post->title }}
                                                </h3>

                                                <p class="text-sm text-gray-600 line-clamp-2 mb-3">
                                                    {{ $post->excerpt }}
                                                </p>

                                                <div class="flex items-center gap-4 text-xs text-purple-400 font-medium">
                                                    <div class="flex items-center gap-1 bg-purple-50 px-2 py-1 rounded-lg">
                                                        <span>⏱️</span>
                                                        <span>{{ $post->reading_time }} min</span>
                                                    </div>
                                                    <div class="flex items-center gap-1 bg-pink-50 px-2 py-1 rounded-lg">
                                                        <span>👁️</span>
                                                        <span>{{ number_format($post->views) }}</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </a>
                                    </article>
                                @endforeach
                            </div>

                            <!-- Pagination -->
                            <div class="mt-8 flex justify-center">
                                <div class="inline-flex rounded-2xl border-2 border-purple-200 bg-white shadow-lg overflow-hidden">
                                    {{ $posts->links() }}
                                </div>
                            </div>
                        @else
                            <!-- Empty State -->
                            <div class="bg-white rounded-3xl border-2 border-purple-200 py-16 shadow-lg">
                                <div class="flex flex-col items-center gap-4">
                                    <div class="w-24 h-24 bg-gradient-to-br from-purple-100 to-pink-100 rounded-full flex items-center justify-center shadow-lg">
                                        <span class="text-5xl">🌸</span>
                                    </div>
                                    <div class="text-center">
                                        <h3 class="text-base font-bold text-purple-600 mb-1">게시물이 없습니다 ✨</h3>
                                        <p class="text-sm text-purple-400">No posts available at the moment 💜</p>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </section>
                </div>

                <!-- SIDEBAR -->
                <aside class="lg:col-span-4 space-y-6">
                    <!-- Popular Posts -->
                    <div class="bg-white rounded-3xl shadow-xl border-2 border-purple-200 p-6 hover:shadow-2xl transition-shadow duration-300">
                        <div class="flex items-center gap-2 mb-5 pb-3 border-b-2 border-purple-100">
                            <span class="text-2xl">🔥</span>
                            <h3 class="text-base font-bold bg-gradient-to-r from-purple-600 to-pink-600 bg-clip-text text-transparent">인기 게시물 • Popular</h3>
                        </div>

                        <div class="space-y-4">
                            @foreach ($popularPosts as $post)
                                <x-card.news.popular-news-card :number="$loop->iteration" :post="$post" />
                            @endforeach
                        </div>
                    </div>

                    <!-- Info Card -->
                    <div class="bg-gradient-to-br from-purple-100 via-pink-100 to-violet-100 rounded-3xl border-2 border-purple-200 p-6 shadow-xl hover:shadow-2xl transition-all duration-300 hover:-translate-y-1">
                        <div class="flex items-center gap-2 mb-3">
                            <div class="w-10 h-10 bg-gradient-to-br from-purple-400 via-pink-400 to-violet-500 rounded-2xl flex items-center justify-center shadow-lg">
                                <span class="text-xl">💡</span>
                            </div>
                            <h4 class="font-bold text-purple-700 text-sm">✨ Info ✨</h4>
                        </div>
                        <p class="text-xs text-purple-600 leading-relaxed font-medium">
                            스웻 히어로는 소중한 추억이 가득한 공간이에요. 💜 SWET HERO adalah ruang penuh kenangan indah. 🌸
                        </p>
                    </div>

                    <!-- Categories Quick Links -->
                    <div class="bg-white rounded-3xl shadow-xl border-2 border-purple-200 p-6 hover:shadow-2xl transition-shadow duration-300">
                        <div class="flex items-center gap-2 mb-4 pb-3 border-b-2 border-purple-100">
                            <span class="text-2xl">🎀</span>
                            <h3 class="text-base font-bold bg-gradient-to-r from-purple-600 to-pink-600 bg-clip-text text-transparent">카테고리 • Categories</h3>
                        </div>

                        <div class="space-y-2">
                            <a href="{{ route('news.index', 'movie-kdrama') }}"
                               class="flex items-center gap-3 px-4 py-3 rounded-2xl text-sm font-semibold text-purple-700 bg-gradient-to-r from-purple-50 to-pink-50 hover:from-purple-100 hover:to-pink-100 border-2 border-transparent hover:border-purple-200 transition-all duration-300 hover:shadow-md">
                                <span class="text-lg">🎬</span>
                                <span>Movie Kdrama</span>
                            </a>
                            <a href="{{ route('news.index', 'dracin') }}"
                               class="flex items-center gap-3 px-4 py-3 rounded-2xl text-sm font-semibold text-purple-700 bg-gradient-to-r from-violet-50 to-purple-50 hover:from-violet-100 hover:to-purple-100 border-2 border-transparent hover:border-purple-200 transition-all duration-300 hover:shadow-md">
                                <span class="text-lg">🎭</span>
                                <span>Dracin</span>
                            </a>
                            <a href="{{ route('news.index', 'memories') }}"
                               class="flex items-center gap-3 px-4 py-3 rounded-2xl text-sm font-semibold text-purple-700 bg-gradient-to-r from-pink-50 to-violet-50 hover:from-pink-100 hover:to-violet-100 border-2 border-transparent hover:border-purple-200 transition-all duration-300 hover:shadow-md">
                                <span class="text-lg">🌟</span>
                                <span>Memories</span>
                            </a>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </main>

    <x-footer />
@endsection
