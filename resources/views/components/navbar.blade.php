<div x-data="{ isOpen: false, searchOpen: false }" class="relative">
    <!-- HEADER - Cute Purple Style -->
    <header class="bg-gradient-to-r from-purple-50 via-pink-50 to-purple-50 shadow-lg sticky top-0 z-50 border-b-2 border-purple-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between py-4">
                <!-- Welcome Text - Left Side -->
                <div class="hidden lg:flex items-center space-x-2">
                    <span class="text-2xl">👋</span>
                    <div>
                        <p class="text-sm font-bold text-purple-600">환영합니다!</p>
                        <p class="text-xs text-purple-500 font-medium">Welcome to SWET HERO</p>
                    </div>
                </div>

                <!-- Logo - Center (Hidden on mobile, shown on desktop) -->
                <a href="{{ route('home') }}" class="hidden md:flex absolute left-1/2 transform -translate-x-1/2 items-center space-x-3 group">
                    <div class="relative">
                        <img src="{{ asset('assets/img/duo.png') }}" alt="Memories"
                            class="h-12 w-auto object-contain transition-transform duration-300 group-hover:scale-110 group-hover:rotate-3">
                    </div>
                    <div class="text-center">
                        <h1 class="text-xl font-bold bg-gradient-to-r from-purple-600 via-pink-500 to-purple-600 bg-clip-text text-transparent">
                            Swet Hero🦸🏻‍♂️🦸🏻‍♀️
                        </h1>
                        <p class="text-xs text-purple-500 font-semibold">우리의 추억 • Our Memories</p>
                    </div>
                </a>

                <!-- Logo Mobile - Left aligned -->
                <a href="{{ route('home') }}" class="md:hidden flex items-center space-x-2 group">
                    <div class="relative">
                        <img src="{{ asset('assets/img/duo.png') }}" alt="Memories"
                            class="h-10 w-auto object-contain transition-transform duration-300 group-hover:scale-105">
                    </div>
                    <div>
                        <h1 class="text-base font-bold bg-gradient-to-r from-purple-600 via-pink-500 to-purple-600 bg-clip-text text-transparent">
                            Swet Hero
                        </h1>
                        <p class="text-[10px] text-purple-500 font-semibold">우리의 추억</p>
                    </div>
                </a>

                <!-- Desktop Search - Right Side -->
                <form action="{{ route('home') }}" method="GET"
                    class="hidden md:flex items-center bg-white rounded-full overflow-hidden border-2 border-purple-300 focus-within:border-pink-400 focus-within:shadow-lg transition-all duration-200 w-full max-w-xs">
                    <span class="pl-4 text-purple-400">
                        @svg('heroicon-o-magnifying-glass', 'w-5 h-5')
                    </span>
                    <input type="text" name="search" value="{{ request('search') }}"
                        placeholder="검색 • Search..."
                        class="flex-1 bg-transparent px-3 py-2.5 text-gray-700 text-sm outline-none placeholder:text-purple-400">
                    <button type="submit"
                        class="bg-gradient-to-r from-purple-500 via-pink-500 to-purple-500 text-white px-6 py-2.5 hover:from-purple-600 hover:via-pink-600 hover:to-purple-600 transition-all duration-200 font-semibold text-sm rounded-r-full">
                        검색
                    </button>
                </form>

                <!-- Mobile Buttons -->
                <div class="flex items-center space-x-2 md:hidden ml-auto">
                    <button @click="searchOpen = !searchOpen"
                        class="p-2.5 rounded-full bg-purple-100 text-purple-600 hover:bg-purple-200 border-2 border-purple-300 transition-all duration-200">
                        @svg('heroicon-o-magnifying-glass', 'w-5 h-5')
                    </button>
                    <button @click="isOpen = !isOpen"
                        class="p-2.5 rounded-full bg-gradient-to-r from-purple-500 via-pink-500 to-purple-500 text-white hover:from-purple-600 hover:via-pink-600 hover:to-purple-600 transition-all duration-200">
                        <template x-if="!isOpen">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 6h16M4 12h16M4 18h16" />
                            </svg>
                        </template>
                        <template x-if="isOpen">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </template>
                    </button>
                </div>
            </div>

            <!-- Mobile Search -->
            <div x-show="searchOpen" x-transition
                class="md:hidden mt-2 border-t-2 border-purple-200 pt-3 pb-4">
                <form action="{{ route('home') }}" method="GET" class="flex bg-white rounded-full overflow-hidden border-2 border-purple-300">
                    <span class="pl-4 text-purple-400 flex items-center">
                        @svg('heroicon-o-magnifying-glass', 'w-5 h-5')
                    </span>
                    <input type="text" name="search" value="{{ request('search') }}"
                        placeholder="검색..."
                        class="flex-1 bg-transparent px-3 py-2.5 text-gray-700 outline-none placeholder:text-purple-400 text-sm">
                    <button type="submit"
                        class="bg-gradient-to-r from-purple-500 via-pink-500 to-purple-500 text-white px-5 py-2.5 hover:from-purple-600 hover:via-pink-600 hover:to-purple-600 transition-all text-sm font-semibold rounded-r-full">
                        검색
                    </button>
                </form>
            </div>
        </div>
    </header>

    <!-- NAV MENU - Cute Purple Style -->
    <nav class="bg-gradient-to-r from-purple-100 via-pink-100 to-purple-100 sticky top-[110px] z-40 shadow-md border-b-2 border-purple-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <ul class="hidden md:flex items-center justify-center space-x-1 py-2">
                <!-- Beranda -->
                <li>
                    <a href="{{ route('home') }}"
                        class="flex items-center gap-2 px-4 py-2.5 text-sm font-semibold text-purple-700 hover:text-pink-600 hover:bg-white hover:shadow-md rounded-full transition-all duration-200">
                        <span class="text-base">🏠</span>
                        <span>베란다 • Home</span>
                    </a>
                </li>

                <!-- Profil -->
                <li>
                    <a href="{{ route('profile.index') }}"
                        class="flex items-center gap-2 px-4 py-2.5 text-sm font-semibold text-purple-700 hover:text-pink-600 hover:bg-white hover:shadow-md rounded-full transition-all duration-200">
                        <span class="text-base">💖</span>
                        <span>우리 이야기 • About</span>
                    </a>
                </li>

                <!-- Movie Kdrama -->
                <li>
                    <a href="{{ route('news.index', 'movie-kdrama') }}"
                        class="flex items-center gap-2 px-4 py-2.5 text-sm font-semibold text-purple-700 hover:text-pink-600 hover:bg-white hover:shadow-md rounded-full transition-all duration-200">
                        <span class="text-base">🎬</span>
                        <span>특별한 순간 • Kdrama</span>
                    </a>
                </li>

                <!-- Dropdown Cerita -->
                <li x-data="{ open: false }" class="relative">
                    <button @click="open = !open"
                        class="flex items-center gap-2 px-4 py-2.5 text-sm font-semibold text-purple-700 hover:text-pink-600 hover:bg-white hover:shadow-md rounded-full transition-all duration-200">
                        <span class="text-base">🗣️</span>
                        <span>추억 • Cerita</span>
                        <svg class="w-4 h-4 transition-transform duration-200" :class="{ 'rotate-180': open }"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    <div x-show="open" @click.away="open = false"
                        x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0 scale-95 -translate-y-1"
                        x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                        class="absolute left-0 mt-2 w-48 bg-white rounded-2xl shadow-xl border-2 border-purple-200 overflow-hidden z-50">
                        <div class="py-2">
                            @foreach (['romance','horror','action','comedy','psikopat'] as $index => $item)
                                @php
                                    $emojis = ['💕', '👻', '💥', '😄', '🔪'];
                                @endphp
                                <a href="{{ route('news.index', $item) }}"
                                    class="flex items-center px-4 py-2.5 text-sm text-purple-700 hover:text-pink-600 hover:bg-purple-50 transition-all duration-150 font-medium">
                                    <span class="text-base mr-3">{{ $emojis[$index] }}</span>
                                    <span>{{ Str::of($item)->replace('-', ' ')->title() }}</span>
                                </a>
                            @endforeach
                        </div>
                    </div>
                </li>

                <!-- Memories -->
                <li>
                    <a href="{{ route('news.index', 'memories') }}"
                        class="flex items-center gap-2 px-4 py-2.5 text-sm font-semibold text-purple-700 hover:text-pink-600 hover:bg-white hover:shadow-md rounded-full transition-all duration-200">
                        <span class="text-base">🌟</span>
                        <span>창의력 • Memories</span>
                    </a>
                </li>

                <!-- Dropdown Heroes -->
                <li x-data="{ openGaleri: false }" class="relative">
                    <button @click="openGaleri = !openGaleri"
                        class="flex items-center gap-2 px-4 py-2.5 text-sm font-semibold text-purple-700 hover:text-pink-600 hover:bg-white hover:shadow-md rounded-full transition-all duration-200">
                        <span class="text-base">🦸</span>
                        <span>영화 • Heroes</span>
                        <svg class="w-4 h-4 transition-transform duration-200" :class="{ 'rotate-180': openGaleri }"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    <div x-show="openGaleri" @click.away="openGaleri = false"
                        x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0 scale-95 -translate-y-1"
                        x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                        class="absolute left-0 mt-2 w-44 bg-white rounded-2xl shadow-xl border-2 border-purple-200 overflow-hidden z-50">
                        <div class="py-2">
                            @foreach (['앙가','자스민'] as $index => $item)
                                @php
                                    $galeriEmojis = ['🦸🏻‍♂️', '🦸🏻‍♀️'];
                                @endphp
                                <a href="{{ route('news.index', $item) }}"
                                    class="flex items-center px-4 py-2.5 text-sm text-purple-700 hover:text-pink-600 hover:bg-purple-50 transition-all duration-150 font-medium">
                                    <span class="text-base mr-3">{{ $galeriEmojis[$index] }}</span>
                                    <span>{{ Str::of($item)->replace('paripurna-', '')->title() }}</span>
                                </a>
                            @endforeach
                        </div>
                    </div>
                </li>

                <!-- Photobox -->
                <li>
                    <a href="{{ route('photobox') }}"
                        class="flex items-center gap-2 px-4 py-2.5 text-sm font-semibold text-purple-700 hover:text-pink-600 hover:bg-white hover:shadow-md rounded-full transition-all duration-200">
                        <span class="text-base">📷</span>
                        <span>포토박스 • Photobox</span>
                    </a>
                </li>

                <!-- Confession -->
                <li>
                    <a href="{{ route('confes.index') }}"
                        class="flex items-center gap-2 px-4 py-2.5 text-sm font-semibold text-purple-700 hover:text-pink-600 hover:bg-white hover:shadow-md rounded-full transition-all duration-200">
                        <span class="text-base">💌</span>
                        <span>고백 • Message</span>
                    </a>
                </li>

                <!-- Akun -->
                <li>
                    <a href="{{ route('filament.admin.pages.dashboard') }}"
                        class="flex items-center gap-2 px-4 py-2.5 text-sm font-semibold text-purple-700 hover:text-pink-600 hover:bg-white hover:shadow-md rounded-full transition-all duration-200">
                        <span class="text-base">👤</span>
                        <span>계정 • Account</span>
                    </a>
                </li>
            </ul>
        </div>
    </nav>

    <!-- MOBILE MENU - Cute Purple Style -->
    <!-- Overlay -->
    <div
        x-show="isOpen"
        x-transition.opacity.duration.300ms
        class="fixed inset-0 bg-purple-900/20 backdrop-blur-sm z-40 md:hidden"
        @click="isOpen = false">
    </div>

    <!-- Sidebar Menu -->
    <div
        x-show="isOpen"
        x-transition:enter="transition transform duration-300 ease-out"
        x-transition:enter-start="translate-x-full"
        x-transition:enter-end="translate-x-0"
        x-transition:leave="transition transform duration-250 ease-in"
        x-transition:leave-start="translate-x-0"
        x-transition:leave-end="translate-x-full"
        class="fixed right-0 top-0 h-full w-80 bg-gradient-to-b from-purple-50 to-pink-50 shadow-2xl z-50 overflow-y-auto md:hidden"
    >
        <!-- Header Sidebar -->
        <div class="sticky top-0 bg-gradient-to-r from-purple-500 via-pink-500 to-purple-500 px-6 py-5 z-10">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="relative">
                        <img src="{{ asset('assets/img/duo.png') }}" alt="Memories" class="h-9 w-auto object-contain">
                    </div>
                    <div>
                        <h2 class="font-bold text-white text-sm">추억 • Memories</h2>
                        <p class="text-xs text-white/90">Menu Navigation</p>
                    </div>
                </div>
                <button @click="isOpen = false" class="text-white/90 hover:text-white p-2 hover:bg-white/20 rounded-full transition-all duration-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>

        <!-- Menu Items -->
        <nav class="px-4 py-6">
            <ul class="space-y-1">
                <!-- Beranda -->
                <li>
                    <a href="{{ route('home') }}"
                        class="flex items-center gap-3 px-4 py-3 text-purple-700 hover:text-pink-600 hover:bg-white hover:shadow-md rounded-full transition-all duration-200 font-semibold">
                        <span class="text-lg">🏠</span>
                        <span>베란다 • Home</span>
                    </a>
                </li>

                <!-- Profil -->
                <li>
                    <a href="{{ route('profile.index') }}"
                        class="flex items-center gap-3 px-4 py-3 text-purple-700 hover:text-pink-600 hover:bg-white hover:shadow-md rounded-full transition-all duration-200 font-semibold">
                        <span class="text-lg">💖</span>
                        <span>우리 이야기 • About</span>
                    </a>
                </li>

                <!-- Movie Kdrama -->
                <li>
                    <a href="{{ route('news.index', 'movie-kdrama') }}"
                        class="flex items-center gap-3 px-4 py-3 text-purple-700 hover:text-pink-600 hover:bg-white hover:shadow-md rounded-full transition-all duration-200 font-semibold">
                        <span class="text-lg">🎬</span>
                        <span>특별한 순간 • Movie Kdrama</span>
                    </a>
                </li>

                <!-- Divider -->
                <li class="py-2">
                    <div class="border-t-2 border-purple-200"></div>
                </li>

                <!-- Cerita Dropdown -->
                <li x-data="{ openCerita: false }">
                    <button @click="openCerita = !openCerita"
                        class="w-full flex items-center justify-between gap-3 px-4 py-3 text-purple-700 hover:text-pink-600 hover:bg-white hover:shadow-md rounded-full transition-all duration-200 font-semibold">
                        <div class="flex items-center gap-3">
                            <span class="text-lg">🗣️</span>
                            <span>추억 • Cerita</span>
                        </div>
                        <svg class="w-4 h-4 transition-transform duration-200"
                            :class="{ 'rotate-180': openCerita }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    <div x-show="openCerita"
                        x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0 -translate-y-1"
                        x-transition:enter-end="opacity-100 translate-y-0"
                        class="mt-1 ml-4 space-y-1">
                        @foreach (['romance','horror','action','comedy','psikopat'] as $index => $item)
                            @php
                                $emojis = ['💕', '👻', '💥', '😄', '🔪'];
                            @endphp
                            <a href="{{ route('news.index', $item) }}"
                                class="flex items-center gap-3 px-4 py-2.5 text-sm text-purple-600 hover:text-pink-600 hover:bg-white hover:shadow-sm rounded-full transition-all duration-200 font-medium">
                                <span>{{ $emojis[$index] }}</span>
                                <span>{{ Str::of($item)->replace('-', ' ')->title() }}</span>
                            </a>
                        @endforeach
                    </div>
                </li>

                <!-- Memories -->
                <li>
                    <a href="{{ route('news.index', 'memories') }}"
                        class="flex items-center gap-3 px-4 py-3 text-purple-700 hover:text-pink-600 hover:bg-white hover:shadow-md rounded-full transition-all duration-200 font-semibold">
                        <span class="text-lg">🌟</span>
                        <span>창의력 • Memories</span>
                    </a>
                </li>

                <!-- Heroes Dropdown -->
                <li x-data="{ openHeroes: false }">
                    <button @click="openHeroes = !openHeroes"
                        class="w-full flex items-center justify-between gap-3 px-4 py-3 text-purple-700 hover:text-pink-600 hover:bg-white hover:shadow-md rounded-full transition-all duration-200 font-semibold">
                        <div class="flex items-center gap-3">
                            <span class="text-lg">🦸</span>
                            <span>영화 • Heroes</span>
                        </div>
                        <svg class="w-4 h-4 transition-transform duration-200"
                            :class="{ 'rotate-180': openHeroes }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    <div x-show="openHeroes"
                        x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0 -translate-y-1"
                        x-transition:enter-end="opacity-100 translate-y-0"
                        class="mt-1 ml-4 space-y-1">
                        @foreach (['앙가','자스민'] as $index => $item)
                            @php
                                $galeriEmojis = ['🦸🏻‍♂️', '🦸🏻‍♀️'];
                            @endphp
                            <a href="{{ route('news.index', $item) }}"
                                class="flex items-center gap-3 px-4 py-2.5 text-sm text-purple-600 hover:text-pink-600 hover:bg-white hover:shadow-sm rounded-full transition-all duration-200 font-medium">
                                <span>{{ $galeriEmojis[$index] }}</span>
                                <span>{{ Str::of($item)->replace('paripurna-', '')->title() }}</span>
                            </a>
                        @endforeach
                    </div>
                </li>

                <!-- Photobox -->
                <li>
                    <a href="{{ route('photobox') }}"
                        class="flex items-center gap-3 px-4 py-3 text-purple-700 hover:text-pink-600 hover:bg-white hover:shadow-md rounded-full transition-all duration-200 font-semibold">
                        <span class="text-lg">📷</span>
                        <span>포토박스 • Photobox</span>
                    </a>
                </li>

                <!-- Confession -->
                <li>
                    <a href="{{ route('confes.index') }}"
                        class="flex items-center gap-3 px-4 py-3 text-purple-700 hover:text-pink-600 hover:bg-white hover:shadow-md rounded-full transition-all duration-200 font-semibold">
                        <span class="text-lg">💌</span>
                        <span>고백 • Message</span>
                    </a>
                </li>

                <!-- Divider -->
                <li class="py-2">
                    <div class="border-t-2 border-purple-200"></div>
                </li>

                <!-- Akun -->
                <li>
                    <a href="{{ route('filament.admin.pages.dashboard') }}"
                        class="flex items-center gap-3 px-4 py-3 text-purple-700 hover:text-pink-600 hover:bg-white hover:shadow-md rounded-full transition-all duration-200 font-semibold">
                        <span class="text-lg">👤</span>
                        <span>계정 • Account</span>
                    </a>
                </li>
            </ul>

            <!-- Footer note -->
            <div class="mt-8 px-4 py-3 bg-white rounded-2xl border-2 border-purple-200 shadow-lg">
                <p class="text-xs text-center text-purple-600 font-bold">
                    ✨💜 소중한 추억 • Precious Memories 💜✨
                </p>
            </div>
        </nav>
    </div>
</div>
