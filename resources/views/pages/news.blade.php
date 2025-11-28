@extends('layouts.app')

@section('title', $news->title)
@section('description', $news->excerpt)

@section('content')
    <x-navbar />

    <main class="bg-gradient-to-br from-purple-50 via-pink-50 to-violet-50 min-h-screen">
        <!-- ===== HERO SECTION ===== -->
        <div class="bg-white border-b-4 border-purple-200 shadow-sm">
            <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10">
                <!-- Category Badge -->
                <div class="mb-5">
                    <span class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full text-xs font-bold bg-gradient-to-r from-purple-100 to-pink-100 text-purple-700 border-2 border-purple-200 shadow-sm">
                        <span class="text-sm">🌸</span>
                        {{ $news->category->name }}
                    </span>
                </div>

                <!-- Title -->
                <h1 class="text-2xl sm:text-3xl lg:text-4xl font-bold bg-gradient-to-r from-purple-700 via-pink-600 to-violet-700 bg-clip-text text-transparent leading-[1.3] mb-6 tracking-tight">
                    {{ $news->title }}
                </h1>

                <!-- Meta Information -->
                <div class="flex flex-wrap items-center gap-3 text-xs sm:text-sm">
                    <div class="flex items-center gap-1.5 bg-purple-50 px-3 py-1.5 rounded-full border border-purple-100">
                        <span class="text-sm">📅</span>
                        <span class="font-semibold text-purple-600">{{ $news->published_at->format('d M Y') }}</span>
                    </div>
                    <span class="text-purple-300">✦</span>
                    <div class="flex items-center gap-1.5 bg-pink-50 px-3 py-1.5 rounded-full border border-pink-100">
                        <span class="text-sm">⏱️</span>
                        <span class="font-semibold text-pink-600">{{ $news->reading_time }} min</span>
                    </div>
                    <span class="text-purple-300">✦</span>
                    <div class="flex items-center gap-1.5 bg-violet-50 px-3 py-1.5 rounded-full border border-violet-100">
                        <span class="text-sm">👁️</span>
                        <span class="font-semibold text-violet-600">{{ number_format($news->views) }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- ===== MAIN CONTENT AREA ===== -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 lg:py-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">

                <!-- === LEFT SIDEBAR (Hidden on mobile) === -->
                <aside class="hidden lg:block lg:col-span-2">
                    <div class="sticky top-24 space-y-3">
                        <!-- Share Buttons - Vertical -->
                        <div class="flex flex-col items-center gap-3 p-4 bg-white rounded-2xl border-2 border-purple-200 shadow-lg">
                            <p class="text-[10px] font-bold text-purple-400 uppercase tracking-wide">✨ Share ✨</p>
                            <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->fullUrl()) }}"
                                target="_blank"
                                class="w-10 h-10 flex items-center justify-center rounded-xl bg-[#1877F2] text-white hover:bg-[#0d5dbf] hover:scale-110 transition-all duration-300 shadow-md">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                                </svg>
                            </a>
                            <a href="https://twitter.com/intent/tweet?url={{ urlencode(request()->fullUrl()) }}&text={{ urlencode($news->title) }}"
                                target="_blank"
                                class="w-10 h-10 flex items-center justify-center rounded-xl bg-black text-white hover:bg-gray-800 hover:scale-110 transition-all duration-300 shadow-md">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/>
                                </svg>
                            </a>
                            <a href="https://wa.me/?text={{ urlencode($news->title . ' ' . request()->fullUrl()) }}"
                                target="_blank"
                                class="w-10 h-10 flex items-center justify-center rounded-xl bg-[#25D366] text-white hover:bg-[#1da851] hover:scale-110 transition-all duration-300 shadow-md">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                                </svg>
                            </a>
                            <button onclick="copyUrl()"
                                class="w-10 h-10 flex items-center justify-center rounded-xl bg-gradient-to-br from-purple-100 to-pink-100 text-purple-600 hover:from-purple-200 hover:to-pink-200 hover:scale-110 transition-all duration-300 border-2 border-purple-200 shadow-md">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                                </svg>
                            </button>
                            <span class="text-xs mt-1">💜</span>
                        </div>
                    </div>
                </aside>

                <!-- === MAIN ARTICLE === -->
                <article class="lg:col-span-7">
                    <div class="bg-white rounded-3xl border-2 border-purple-200 overflow-hidden shadow-xl">
                        <!-- Featured Image -->
                        <div class="relative w-full aspect-[16/9] bg-gradient-to-br from-purple-100 to-pink-100 overflow-hidden">
                            <img src="{{ asset("/storage/$news->thumbnail") }}"
                                 alt="{{ $news->title }}"
                                 class="w-full h-full object-cover">
                            <!-- Cute corner decoration -->
                            <div class="absolute top-4 right-4 bg-white/90 backdrop-blur-sm rounded-full px-3 py-1 shadow-lg">
                                <span class="text-lg">✨</span>
                            </div>
                        </div>

                        <!-- Article Content -->
                        <div class="p-8 sm:p-10 lg:p-12">
                            <div class="prose prose-lg max-w-none prose-headings:text-purple-700 prose-a:text-purple-600 prose-strong:text-purple-700">
                                {!! str($news->content)->sanitizeHtml() !!}
                            </div>

                            <!-- Thumbnail Information -->
                            @if (!is_null($news->thumbnail_information))
                                <div class="mt-8 p-5 bg-gradient-to-r from-purple-50 to-pink-50 rounded-2xl border-l-4 border-purple-400 shadow-sm">
                                    <div class="flex items-start gap-2">
                                        <span class="text-lg mt-0.5">💡</span>
                                        <p class="text-sm text-purple-700 leading-relaxed font-medium">
                                            {{ $news->thumbnail_information }}
                                        </p>
                                    </div>
                                </div>
                            @endif

                            <!-- Share Section (Mobile Only) -->
                            <div class="mt-8 pt-6 border-t-2 border-purple-100 lg:hidden">
                                <div class="flex items-center gap-2 mb-4">
                                    <span class="text-lg">💜</span>
                                    <h3 class="text-base font-bold bg-gradient-to-r from-purple-600 to-pink-600 bg-clip-text text-transparent">공유 • Share</h3>
                                </div>
                                <div class="flex flex-wrap gap-2">
                                    <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->fullUrl()) }}"
                                        target="_blank"
                                        class="flex-1 min-w-[120px] flex items-center justify-center gap-2 px-4 py-3 rounded-xl bg-[#1877F2] text-white hover:opacity-90 transition-all text-sm font-bold shadow-md hover:shadow-lg">
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                                        </svg>
                                        <span>Facebook</span>
                                    </a>
                                    <a href="https://twitter.com/intent/tweet?url={{ urlencode(request()->fullUrl()) }}&text={{ urlencode($news->title) }}"
                                        target="_blank"
                                        class="flex-1 min-w-[120px] flex items-center justify-center gap-2 px-4 py-3 rounded-xl bg-black text-white hover:opacity-90 transition-all text-sm font-bold shadow-md hover:shadow-lg">
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/>
                                        </svg>
                                        <span>Twitter</span>
                                    </a>
                                    <a href="https://wa.me/?text={{ urlencode($news->title . ' ' . request()->fullUrl()) }}"
                                        target="_blank"
                                        class="flex-1 min-w-[120px] flex items-center justify-center gap-2 px-4 py-3 rounded-xl bg-[#25D366] text-white hover:opacity-90 transition-all text-sm font-bold shadow-md hover:shadow-lg">
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                                        </svg>
                                        <span>WhatsApp</span>
                                    </a>
                                    <button onclick="copyUrl()"
                                        class="flex-1 min-w-[120px] flex items-center justify-center gap-2 px-4 py-3 rounded-xl bg-gradient-to-r from-purple-100 to-pink-100 text-purple-700 hover:from-purple-200 hover:to-pink-200 transition-all text-sm font-bold border-2 border-purple-200 shadow-md hover:shadow-lg">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                                        </svg>
                                        <span>Copy</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </article>

                <!-- === RIGHT SIDEBAR === -->
                <aside class="lg:col-span-3 space-y-6">
                    <!-- Popular News -->
                    <div class="bg-white rounded-3xl shadow-xl border-2 border-purple-200 p-6 hover:shadow-2xl transition-shadow duration-300">
                        <div class="flex items-center gap-2 mb-5 pb-4 border-b-2 border-purple-100">
                            <span class="text-xl">🔥</span>
                            <h3 class="text-base font-bold bg-gradient-to-r from-purple-600 to-pink-600 bg-clip-text text-transparent">인기 • Populer</h3>
                        </div>
                        <div class="space-y-4">
                            @foreach ($popularNews as $news)
                                <x-card.news.popular-news-card :number="$loop->iteration" :post="$news" />
                            @endforeach
                        </div>
                    </div>

                    <!-- Related News -->
                    <div class="bg-white rounded-3xl shadow-xl border-2 border-purple-200 p-6 hover:shadow-2xl transition-shadow duration-300">
                        <div class="flex items-center gap-2 mb-5 pb-4 border-b-2 border-purple-100">
                            <span class="text-xl">✨</span>
                            <h3 class="text-base font-bold bg-gradient-to-r from-violet-600 to-purple-600 bg-clip-text text-transparent">관련 • Terkait</h3>
                        </div>
                        <div class="space-y-4">
                            @foreach ($relatedNews as $news)
                                <x-card.news.related-news-card :post="$news" />
                            @endforeach
                        </div>
                    </div>

                    <!-- Info Card -->
                    <div class="bg-gradient-to-br from-purple-100 via-pink-100 to-violet-100 rounded-3xl border-2 border-purple-200 p-6 shadow-xl hover:shadow-2xl transition-all duration-300 hover:-translate-y-1">
                        <div class="flex items-center gap-3 mb-3">
                            <div class="w-11 h-11 bg-gradient-to-br from-purple-400 via-pink-400 to-violet-500 rounded-2xl flex items-center justify-center shadow-lg">
                                <span class="text-xl">💡</span>
                            </div>
                            <h4 class="font-bold text-purple-700 text-sm">✨ Info ✨</h4>
                        </div>
                        <p class="text-xs text-purple-600 leading-relaxed font-medium">
                            Dapatkan berita terkini dan terpercaya seputar DPRD Kabupaten Banyuwangi hanya di SWET HERO. 💜🌸
                        </p>
                    </div>
                </aside>
            </div>
        </div>
    </main>

    <x-footer />
@endsection

@push('scripts')
    <script>
        async function copyUrl() {
            try {
                await navigator.clipboard.writeText(window.location.href);
                notyf.success("✅ Link berhasil disalin! 💜");
            } catch (error) {
                console.error('Gagal menyalin link:', error);
                notyf.error("❌ Gagal menyalin link");
            }
        }
    </script>
@endpush
