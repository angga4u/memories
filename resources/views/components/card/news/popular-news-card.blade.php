<article
    class="group relative flex items-start gap-3 sm:gap-4 pb-4 border-b-2 border-purple-100 last:border-b-0 last:pb-0 transition-all duration-300 hover:translate-x-2 hover:scale-[1.02]">

    <!-- 💜 Nomor Urutan dengan Sparkle -->
    <div class="relative flex-shrink-0">
        <div
            class="size-8 sm:size-10 rounded-2xl bg-gradient-to-br from-purple-400 via-pink-400 to-violet-500 text-white font-bold text-sm sm:text-base flex items-center justify-center shadow-lg group-hover:scale-110 group-hover:rotate-6 transition-all duration-300 border-2 border-white">
            {{ $number }}
        </div>
        <!-- Sparkle decoration -->
        <span class="absolute -top-1 -right-1 text-xs opacity-0 group-hover:opacity-100 transition-opacity duration-300">✨</span>
    </div>

    <!-- 📰 Konten Berita -->
    <div class="flex-1 min-w-0 relative z-10">
        <a href="{{ route('news.show', [$post->category->slug, $post->slug]) }}"
            class="stretched-link block text-sm sm:text-base font-bold text-gray-800 leading-snug group-hover:text-transparent group-hover:bg-gradient-to-r group-hover:from-purple-600 group-hover:to-pink-600 group-hover:bg-clip-text transition-all duration-300 line-clamp-2">
            {{ $post->title }}
        </a>

        <div class="flex items-center gap-2 text-xs sm:text-sm text-purple-400 font-medium mt-1.5">
            <span class="flex items-center gap-1 bg-purple-50 px-2 py-0.5 rounded-full">
                <span class="text-xs">👁️</span>
                {{ \Illuminate\Support\Number::forHumans($post->views) }}
            </span>
            <span class="text-purple-300">•</span>
            <span class="flex items-center gap-1">
                <span class="text-xs">⏱️</span>
                {{ $post->published_at->diffForHumans() }}
            </span>
        </div>
    </div>

    <!-- ✨ Hover Accent yang Lucu -->
    <div
        class="absolute inset-0 opacity-0 group-hover:opacity-100 bg-gradient-to-r from-purple-100/30 via-pink-100/30 to-violet-100/20 rounded-2xl pointer-events-none transition-opacity duration-500">
    </div>

    <!-- 💫 Extra Sparkle Effect -->
    <div class="absolute -right-2 top-1/2 -translate-y-1/2 opacity-0 group-hover:opacity-100 transition-all duration-300 text-xl">
        💜
    </div>
</article>
