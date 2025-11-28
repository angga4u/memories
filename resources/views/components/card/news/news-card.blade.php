<article
    class="news-card group relative bg-gradient-to-br from-purple-50 to-pink-50 rounded-2xl border-2 border-purple-200 shadow-md hover:shadow-2xl hover:border-purple-300 transition-all duration-300 overflow-hidden opacity-0 translate-y-6 hover:-translate-y-1"
    data-id="{{ $post->id }}">

    {{-- Gambar --}}
    <div class="relative h-44 overflow-hidden bg-gradient-to-br from-purple-100 to-pink-100">
        <img src="{{ asset("/storage/$post->thumbnail") }}"
             alt="Foto {{ $post->title }}"
             class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110 group-hover:rotate-1">

        {{-- Overlay gradient --}}
        <div class="absolute inset-0 bg-gradient-to-t from-purple-900/60 via-purple-500/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>

        {{-- Cute sparkles overlay --}}
        <div class="absolute inset-0 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
            <div class="absolute top-4 right-4 w-2 h-2 bg-white rounded-full animate-ping"></div>
            <div class="absolute bottom-6 left-6 w-1.5 h-1.5 bg-pink-300 rounded-full animate-pulse"></div>
        </div>

        {{-- Category badge --}}
        <div class="absolute top-3 left-3">
            <span class="inline-flex items-center gap-1 px-3 py-1 bg-gradient-to-r from-purple-600 to-pink-600 text-white text-[10px] font-bold rounded-full shadow-lg backdrop-blur-sm border border-white/20">
                <span class="w-1 h-1 bg-white rounded-full animate-pulse"></span>
                {{ $post->category->name }}
            </span>
        </div>

        {{-- Cute corner decoration --}}
        <div class="absolute top-0 right-0 w-12 h-12 bg-purple-400/20 rounded-bl-full"></div>
    </div>

    {{-- Konten --}}
    <div class="p-4 relative bg-white/60 backdrop-blur-sm">
        {{-- Tanggal - Cute style --}}
        <div class="flex items-center gap-2 text-[10px] text-purple-600 mb-2 font-semibold">
            <div class="p-1 bg-purple-100 rounded-md">
                <svg class="w-3 h-3 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
            </div>
            <span class="whitespace-nowrap">{{ $post->published_at->format('d F Y') }}</span>
            <span class="w-1 h-1 rounded-full bg-purple-400 flex-shrink-0"></span>
            <span class="whitespace-nowrap">{{ $post->published_at->format('H:i') }}</span>
        </div>

        {{-- Judul berita --}}
        <a href="{{ route('news.show', [$post->category->slug, $post->slug]) }}"
           class="block text-sm font-bold text-gray-900 leading-tight group-hover:text-transparent group-hover:bg-clip-text group-hover:bg-gradient-to-r group-hover:from-purple-600 group-hover:to-pink-600 transition-all duration-300 line-clamp-2 mb-2 min-h-[2.5rem]"
           title="{{ $post->title }}">
            {{ $post->title }}
        </a>

        {{-- Deskripsi singkat --}}
        <p class="text-gray-600 text-[11px] line-clamp-2 leading-relaxed mb-3">
            {!! str($post->excerpt)->sanitizeHtml() !!}
        </p>

        {{-- Read more button --}}
        <div class="flex items-center gap-1 text-purple-600 text-[10px] font-bold group-hover:gap-2 transition-all duration-300">
            <span>자세히 보기 • Read More</span>
            <svg class="w-3 h-3 group-hover:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
            </svg>
        </div>
    </div>

    {{-- Cute accent lines --}}
    <div class="absolute bottom-0 left-0 right-0 h-1 bg-gradient-to-r from-purple-500 via-pink-500 to-purple-500 transform scale-x-0 group-hover:scale-x-100 transition-transform duration-300 origin-center"></div>

    {{-- Corner decoration --}}
    <div class="absolute -bottom-1 -right-1 w-8 h-8 bg-gradient-to-br from-purple-400 to-pink-400 rounded-tl-full opacity-0 group-hover:opacity-20 transition-opacity duration-300"></div>
</article>

{{-- ==== Animasi saat muncul - Enhanced ==== --}}
<style>
@keyframes fadeInUp {
  0% {
    opacity: 0;
    transform: translateY(24px) scale(0.95);
  }
  100% {
    opacity: 1;
    transform: translateY(0) scale(1);
  }
}

@keyframes shimmer {
  0% {
    background-position: -200% center;
  }
  100% {
    background-position: 200% center;
  }
}

.news-card {
  animation: fadeInUp 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards;
  animation-delay: calc(var(--card-index, 0) * 0.1s);
}

.news-card.animate {
  opacity: 1;
  transform: translateY(0) scale(1);
}

.news-card:hover {
  box-shadow: 0 20px 40px rgba(168, 85, 247, 0.15), 0 10px 20px rgba(236, 72, 153, 0.1);
}

/* Cute border animation */
.news-card::before {
  content: '';
  position: absolute;
  inset: -2px;
  background: linear-gradient(90deg, transparent, rgba(168, 85, 247, 0.4), transparent);
  background-size: 200% 100%;
  border-radius: 1rem;
  opacity: 0;
  z-index: -1;
  transition: opacity 0.3s;
  animation: shimmer 2s linear infinite;
}

.news-card:hover::before {
  opacity: 1;
}
</style>

<script>
document.addEventListener("DOMContentLoaded", () => {
  const cards = document.querySelectorAll(".news-card");
  cards.forEach((card, index) => {
    card.style.setProperty("--card-index", index);
    const observer = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            card.classList.add("animate");
          }
        });
      },
      { threshold: 0.1 }
    );
    observer.observe(card);
  });
});
</script>
