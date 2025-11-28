<article class="group cursor-pointer relative bg-white rounded-xl border border-gray-100 overflow-hidden hover:border-indigo-200 hover:shadow-lg transition-all duration-300">
    <a href="{{ route('news.show', [$post->category->slug, $post->slug]) }}" class="block">
        <!-- Thumbnail -->
        <div class="relative w-full h-32 sm:h-36 overflow-hidden bg-gradient-to-br from-gray-50 to-gray-100">
            <img src="{{ asset("storage/$post->thumbnail") }}"
                 alt="Foto {{ $post->title }}"
                 class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500 ease-out">

            <!-- Subtle gradient overlay -->
            <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-black/10 to-transparent opacity-60 group-hover:opacity-80 transition-opacity duration-300"></div>

            <!-- Category badge -->
            <div class="absolute top-2 left-2">
                <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-medium bg-white/90 backdrop-blur-sm text-gray-700 shadow-sm">
                    {{ $post->category->name }}
                </span>
            </div>
        </div>

        <!-- Content -->
        <div class="p-3.5 sm:p-4">
            <!-- Title -->
            <h4 class="text-sm sm:text-base font-semibold text-gray-900 group-hover:text-indigo-600 transition-colors duration-200 line-clamp-2 mb-2 leading-snug">
                {{ $post->title }}
            </h4>

            <!-- Meta info -->
            <div class="flex items-center gap-2 text-xs text-gray-500">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
                <span>{{ $post->published_at->format('d M Y') }}</span>
                <span class="text-gray-300">•</span>
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span>{{ $post->published_at->format('H:i') }}</span>
            </div>
        </div>

        <!-- Hover indicator -->
        <div class="absolute bottom-0 left-0 right-0 h-0.5 bg-gradient-to-r from-blue-500 to-indigo-600 transform scale-x-0 group-hover:scale-x-100 transition-transform duration-300 origin-left"></div>
    </a>
</article>
