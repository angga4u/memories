<footer class="relative bg-gradient-to-br from-purple-50 to-pink-50 border-t-2 border-purple-200">
    {{-- Decorative top accent --}}
    <div class="absolute top-0 left-0 right-0 h-0.5 bg-gradient-to-r from-transparent via-purple-400 to-transparent"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-6">

            {{-- Brand Section - Compact --}}
            <div class="lg:col-span-5">
                <div class="flex items-center gap-2.5 mb-3">
                    <div class="w-9 h-9 bg-gradient-to-br from-purple-500 to-pink-500 rounded-xl flex items-center justify-center shadow-md">
                        <span class="text-lg font-bold text-white">SH</span>
                    </div>
                    <div>
                        <h3 class="text-base font-bold bg-gradient-to-r from-purple-600 to-pink-600 bg-clip-text text-transparent">SWET HERO</h3>
                        <p class="text-[10px] text-purple-600 font-medium">우리의 추억 • Our Memories</p>
                    </div>
                </div>
                <p class="text-xs text-gray-700 leading-relaxed mb-4">
                    추억이 머무는 공간, SWET HERO 💜<br>
                    Tempat di mana setiap kenangan disimpan dengan hati.
                    여기엔 우리의 드라마가 있어 ✨
                </p>

                @if (!empty($socialMedias) && !$socialMedias->isEmpty())
                    <div class="space-y-2">
                        <p class="text-[10px] font-bold text-purple-600 uppercase tracking-wide">팔로우 • Follow Us</p>
                        <div class="flex flex-wrap gap-1.5">
                            @foreach ($socialMedias as $social)
                                <x-social-media-icon :social="$social" />
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            {{-- Categories Section - Compact --}}
            <div class="lg:col-span-3">
                <h3 class="text-xs font-bold text-gray-900 mb-3 flex items-center gap-2">
                    <span class="w-1 h-3 bg-gradient-to-b from-purple-500 to-pink-500 rounded-full"></span>
                    카테고리 • Categories
                </h3>

                <div class="space-y-1.5" x-data="{ openAKD: false, openParipurna: false }">

                    {{-- Cerita Dropdown --}}
                    <div class="border border-purple-200 rounded-lg overflow-hidden bg-white/60 hover:border-purple-300 transition-colors">
                        <button @click="openAKD = !openAKD"
                            class="w-full flex justify-between items-center px-3 py-2 text-xs font-semibold text-purple-700 hover:text-pink-600 transition-colors">
                            <span>🗣️ Cerita</span>
                            <svg :class="{'rotate-180': openAKD}" class="w-3 h-3 transform transition-transform duration-200"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                        <div x-show="openAKD" x-transition class="px-3 pb-2 space-y-1 bg-white">
                            <a href="{{ route('news.index', 'romance') }}" class="block text-xs text-gray-600 hover:text-purple-600 transition-colors py-0.5">💕 Romance</a>
                            <a href="{{ route('news.index', 'horror') }}" class="block text-xs text-gray-600 hover:text-purple-600 transition-colors py-0.5">👻 Horror</a>
                            <a href="{{ route('news.index', 'action') }}" class="block text-xs text-gray-600 hover:text-purple-600 transition-colors py-0.5">💥 Action</a>
                            <a href="{{ route('news.index', 'comedy') }}" class="block text-xs text-gray-600 hover:text-purple-600 transition-colors py-0.5">😄 Comedy</a>
                            <a href="{{ route('news.index', 'psikopat') }}" class="block text-xs text-gray-600 hover:text-purple-600 transition-colors py-0.5">🔪 Psikopat</a>
                        </div>
                    </div>

                    {{-- Heroes Dropdown --}}
                    <div class="border border-purple-200 rounded-lg overflow-hidden bg-white/60 hover:border-purple-300 transition-colors">
                        <button @click="openParipurna = !openParipurna"
                            class="w-full flex justify-between items-center px-3 py-2 text-xs font-semibold text-purple-700 hover:text-pink-600 transition-colors">
                            <span>🦸 Heroes</span>
                            <svg :class="{'rotate-180': openParipurna}" class="w-3 h-3 transform transition-transform duration-200"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                        <div x-show="openParipurna" x-transition class="px-3 pb-2 space-y-1 bg-white">
                            <a href="{{ route('news.index', '앙가') }}" class="block text-xs text-gray-600 hover:text-purple-600 transition-colors py-0.5">🦸🏻‍♂️ 앙가</a>
                            <a href="{{ route('news.index', '자스민') }}" class="block text-xs text-gray-600 hover:text-purple-600 transition-colors py-0.5">🦸🏻‍♀️ 자스민</a>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Navigation Section - Compact --}}
            <div class="lg:col-span-4">
                <h3 class="text-xs font-bold text-gray-900 mb-3 flex items-center gap-2">
                    <span class="w-1 h-3 bg-gradient-to-b from-purple-500 to-pink-500 rounded-full"></span>
                    메뉴 • Menu
                </h3>
                <ul class="grid grid-cols-2 gap-1.5">
                    <li>
                        <a href="{{ route('home') }}"
                            class="group flex items-center text-xs text-gray-600 hover:text-purple-600 transition-colors py-1">
                            <svg class="w-3 h-3 mr-1.5 opacity-0 group-hover:opacity-100 transform -translate-x-1 group-hover:translate-x-0 transition-all duration-200"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                            <span>Home</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('profile.index') }}"
                            class="group flex items-center text-xs text-gray-600 hover:text-purple-600 transition-colors py-1">
                            <svg class="w-3 h-3 mr-1.5 opacity-0 group-hover:opacity-100 transform -translate-x-1 group-hover:translate-x-0 transition-all duration-200"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                            <span>About Us</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('news.index', 'movie-kdrama') }}"
                            class="group flex items-center text-xs text-gray-600 hover:text-purple-600 transition-colors py-1">
                            <svg class="w-3 h-3 mr-1.5 opacity-0 group-hover:opacity-100 transform -translate-x-1 group-hover:translate-x-0 transition-all duration-200"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                            <span>Kdrama</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('photobox') }}"
                            class="group flex items-center text-xs text-gray-600 hover:text-purple-600 transition-colors py-1">
                            <svg class="w-3 h-3 mr-1.5 opacity-0 group-hover:opacity-100 transform -translate-x-1 group-hover:translate-x-0 transition-all duration-200"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                            <span>Photobox</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('news.index', 'memories') }}"
                            class="group flex items-center text-xs text-gray-600 hover:text-purple-600 transition-colors py-1">
                            <svg class="w-3 h-3 mr-1.5 opacity-0 group-hover:opacity-100 transform -translate-x-1 group-hover:translate-x-0 transition-all duration-200"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                            <span>Memories</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('confes.index') }}"
                            class="group flex items-center text-xs text-gray-600 hover:text-purple-600 transition-colors py-1">
                            <svg class="w-3 h-3 mr-1.5 opacity-0 group-hover:opacity-100 transform -translate-x-1 group-hover:translate-x-0 transition-all duration-200"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                            <span>Message</span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        {{-- Bottom Section - Compact --}}
        <div class="mt-6 pt-4 border-t border-purple-200">
            <div class="flex flex-col md:flex-row justify-between items-center gap-3 text-center md:text-left">
                <p class="text-[10px] text-gray-600">
                    © {{ date('Y') }} <span class="font-bold bg-gradient-to-r from-purple-600 to-pink-600 bg-clip-text text-transparent">{{ env('APP_NAME') }}</span>. Made with 💜
                </p>
                <div class="flex items-center gap-3 text-[10px] text-gray-600">
                    <a href="#" class="hover:text-purple-600 transition-colors font-medium">Privacy</a>
                    <span class="text-purple-300">•</span>
                    <a href="#" class="hover:text-purple-600 transition-colors font-medium">Terms</a>
                    <span class="text-purple-300">•</span>
                    <a href="#" class="hover:text-purple-600 transition-colors font-medium">Contact</a>
                </div>
            </div>
        </div>
    </div>

    {{-- Decorative bottom elements --}}
    <div class="absolute bottom-0 left-0 right-0 h-0.5 bg-gradient-to-r from-transparent via-pink-400 to-transparent"></div>
    <div class="absolute bottom-0 left-10 w-20 h-20 bg-purple-300/10 rounded-full blur-2xl"></div>
    <div class="absolute bottom-0 right-10 w-20 h-20 bg-pink-300/10 rounded-full blur-2xl"></div>
</footer>
