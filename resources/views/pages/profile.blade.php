@extends('layouts.app')

@section('title', 'Kenangan Kami')

@section('content')
<x-navbar />

@if (!empty($carousel))
    <x-carousel.carousel :carousel="$carousel" />
@endif

<main class="bg-gradient-to-br from-purple-50 via-pink-50 to-purple-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">

        <!-- ===== HEADER KENANGAN ===== -->
        <section class="mb-16 text-center relative">
            <!-- Decorative elements -->
            <div class="absolute top-0 left-1/4 w-32 h-32 bg-purple-300/20 rounded-full blur-3xl"></div>
            <div class="absolute top-10 right-1/4 w-40 h-40 bg-pink-300/20 rounded-full blur-3xl"></div>

            <div class="relative z-10">
                <div class="inline-flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-purple-100 to-pink-100 border-2 border-purple-300 rounded-full mb-4">
                    <span class="w-2 h-2 bg-purple-500 rounded-full animate-pulse"></span>
                    <p class="text-xs font-bold text-purple-700 tracking-wide">ABOUT US • 우리에 대해 💜</p>
                </div>
                <h1 class="text-4xl lg:text-5xl font-bold bg-gradient-to-r from-purple-600 via-pink-500 to-purple-600 bg-clip-text text-transparent mb-4 tracking-tight">
                    소중한 추억 • ABOUT US
                </h1>
                <div class="flex items-center justify-center gap-2 mb-6">
                    <div class="w-16 h-1 bg-gradient-to-r from-purple-500 to-pink-500 rounded-full"></div>
                    <span class="text-purple-400">✨</span>
                    <div class="w-16 h-1 bg-gradient-to-r from-pink-500 to-purple-500 rounded-full"></div>
                </div>
                <p class="text-gray-700 max-w-2xl mx-auto leading-relaxed font-medium">
                    함께한 모든 순간은 잊을 수 없는 아름다운 흔적입니다<br>
                    Setiap momen adalah jejak indah yang tak terlupakan 💕
                </p>
            </div>
        </section>

        <!-- ===== KENANGAN UTAMA ===== -->
        <section class="mb-20 grid grid-cols-1 lg:grid-cols-2 gap-10 items-start">
            <div>
                <div class="mb-6">
                    <p class="text-xs font-bold text-purple-600 mb-2 tracking-wide flex items-center gap-2">
                        <span>💭</span>
                        <span>STORY • 이야기</span>
                    </p>
                    <h2 class="text-2xl lg:text-3xl font-bold text-gray-900 mb-4">
                        우리의 이야기와 의미
                    </h2>
                </div>

                <div class="space-y-5">
                    <div class="bg-white/90 backdrop-blur-sm border-2 border-purple-200 p-6 rounded-2xl hover:border-purple-400 hover:shadow-xl transition-all duration-300 group">
                        <div class="flex items-center gap-2 mb-3">
                            <div class="w-8 h-8 bg-gradient-to-br from-purple-100 to-pink-100 rounded-lg flex items-center justify-center group-hover:scale-110 transition-transform">
                                <span class="text-lg">💜</span>
                            </div>
                            <h3 class="text-lg font-bold text-gray-900">가장 아름다운 추억 •</h3>
                        </div>
                        <p class="text-gray-700 leading-relaxed text-sm">
                            담카르랑 민제는 진짜 텔레파시 통하는 친구야! 같이 있으면 편하고, 언제나 마음이 행복해져.
                            Damkareurang Minjeneun jinjja tellepasi tonghaneun chinguya!
                            Gachi itseumyeon pyeonhago, eonjena maeumi haengbokhaejyeo.
                        </p>
                    </div>

                    <div class="bg-white/90 backdrop-blur-sm border-2 border-purple-200 p-6 rounded-2xl hover:border-purple-400 hover:shadow-xl transition-all duration-300 group">
                        <div class="flex items-center gap-2 mb-3">
                            <div class="w-8 h-8 bg-gradient-to-br from-purple-100 to-pink-100 rounded-lg flex items-center justify-center group-hover:scale-110 transition-transform">
                                <span class="text-lg">✨</span>
                            </div>
                            <h3 class="text-lg font-bold text-gray-900">소중한 순간 •</h3>
                        </div>
                        <div class="text-gray-700 leading-relaxed space-y-2 text-sm">
                            {!! str($profile->mission)->sanitizeHtml() !!}
                        </div>
                    </div>
                </div>
            </div>

            <div class="space-y-5">
                <!-- Hero Image -->
                <div class="relative group overflow-hidden rounded-3xl border-2 border-purple-200 shadow-xl">
                    <img src="{{ asset('assets/img/berdua.jpg') }}" alt="Kenangan Bersama"
                        class="w-full h-96 object-cover transition-all duration-500 group-hover:scale-105">

                    <div class="absolute inset-0 bg-gradient-to-t from-purple-900/70 via-purple-500/20 to-transparent"></div>

                    <div class="absolute top-4 right-4 bg-white/90 backdrop-blur-sm px-4 py-2 rounded-full shadow-lg border-2 border-purple-200">
                        <p class="text-xs font-bold text-purple-600 flex items-center gap-1">
                            <span>🎀</span>
                            <span>Since 2025</span>
                        </p>
                    </div>

                    <div class="absolute bottom-4 left-4 right-4 bg-white/10 backdrop-blur-md rounded-2xl p-4 border border-white/20">
                        <h3 class="text-white text-xl font-bold mb-1 flex items-center gap-2">
                            <span>🦸🏻‍♂️</span>
                            <span>영원히 함께 • Choi Hyun Wook</span>
                        </h3>
                        <p class="text-white/90 text-sm flex items-center gap-2">
                            <span>🦸🏻‍♀️</span>
                            <span>잊을 수 없는 추억 • Shin Eun Soo</span>
                        </p>
                    </div>
                </div>

                <!-- Stats Grid -->
                <div class="grid grid-cols-2 gap-3">
                    <div class="bg-white/90 backdrop-blur-sm border-2 border-purple-200 rounded-2xl p-5 hover:border-purple-400 hover:shadow-lg transition-all duration-300 hover:-translate-y-1">
                        <div class="flex items-center justify-between mb-3">
                            <div class="w-10 h-10 bg-gradient-to-br from-purple-100 to-pink-100 rounded-xl flex items-center justify-center">
                                <span class="text-xl">📅</span>
                            </div>
                        </div>
                        <div class="text-3xl font-bold bg-gradient-to-r from-purple-600 to-pink-600 bg-clip-text text-transparent mb-1">5+</div>
                        <div class="text-xs text-gray-600 font-semibold">개월 • Bulan</div>
                    </div>

                    <div class="bg-white/90 backdrop-blur-sm border-2 border-pink-200 rounded-2xl p-5 hover:border-pink-400 hover:shadow-lg transition-all duration-300 hover:-translate-y-1">
                        <div class="flex items-center justify-between mb-3">
                            <div class="w-10 h-10 bg-gradient-to-br from-pink-100 to-purple-100 rounded-xl flex items-center justify-center">
                                <span class="text-xl">📸</span>
                            </div>
                        </div>
                        <div class="text-3xl font-bold bg-gradient-to-r from-pink-600 to-purple-600 bg-clip-text text-transparent mb-1">1K+</div>
                        <div class="text-xs text-gray-600 font-semibold">사진 • Foto</div>
                    </div>

                    <div class="bg-white/90 backdrop-blur-sm border-2 border-pink-200 rounded-2xl p-5 hover:border-pink-400 hover:shadow-lg transition-all duration-300 hover:-translate-y-1">
                        <div class="flex items-center justify-between mb-3">
                            <div class="w-10 h-10 bg-gradient-to-br from-pink-100 to-purple-100 rounded-xl flex items-center justify-center">
                                <span class="text-xl">💕</span>
                            </div>
                        </div>
                        <div class="text-3xl font-bold bg-gradient-to-r from-pink-600 to-purple-600 bg-clip-text text-transparent mb-1">∞</div>
                        <div class="text-xs text-gray-600 font-semibold">사랑 • Cinta</div>
                    </div>

                    <div class="bg-white/90 backdrop-blur-sm border-2 border-purple-200 rounded-2xl p-5 hover:border-purple-400 hover:shadow-lg transition-all duration-300 hover:-translate-y-1">
                        <div class="flex items-center justify-between mb-3">
                            <div class="w-10 h-10 bg-gradient-to-br from-purple-100 to-pink-100 rounded-xl flex items-center justify-center">
                                <span class="text-xl">⭐</span>
                            </div>
                        </div>
                        <div class="text-3xl font-bold bg-gradient-to-r from-purple-600 to-pink-600 bg-clip-text text-transparent mb-1">100+</div>
                        <div class="text-xs text-gray-600 font-semibold">순간 • Momen</div>
                    </div>
                </div>

                <!-- Progress Indicator -->
                <div class="bg-gradient-to-br from-purple-500 via-pink-500 to-purple-500 rounded-2xl p-6 text-white shadow-xl">
                    <div class="flex items-center justify-between mb-3">
                        <div class="flex items-center gap-2">
                            <span class="text-xl">✨</span>
                            <span class="font-bold text-sm">행복 지수 • Happiness Index</span>
                        </div>
                        <span class="text-sm font-bold bg-white/20 px-3 py-1 rounded-full">100%</span>
                    </div>
                    <div class="w-full bg-white/20 rounded-full h-3 overflow-hidden">
                        <div class="bg-white h-full rounded-full shadow-lg animate-pulse" style="width: 100%"></div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ===== ORANG-ORANG TERKASIH ===== -->
        @if (!$staffs->isEmpty())
        <section class="mb-20">
            <div class="mb-8 text-center">
                <p class="text-xs font-bold text-purple-600 mb-2 tracking-wide flex items-center justify-center gap-2">
                    <span>👥</span>
                    <span>PEOPLE • 사람들</span>
                </p>
                <h2 class="text-2xl lg:text-3xl font-bold bg-gradient-to-r from-purple-600 to-pink-600 bg-clip-text text-transparent">
                    소중한 사람들 • MINE
                </h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                @foreach ($staffs as $staff)
                <div class="bg-white/90 backdrop-blur-sm border-2 border-purple-200 rounded-3xl overflow-hidden hover:border-purple-400 hover:shadow-2xl transition-all duration-300 group hover:-translate-y-2">
                    <div class="relative w-full h-64 overflow-hidden">
                        <img src="{{ asset("storage/$staff->photo") }}" alt="{{ $staff->position }}"
                            class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-purple-900/60 via-purple-500/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    </div>

                    <div class="p-5 text-center">
                        <h3 class="text-lg font-bold text-gray-900 mb-1">{{ $staff->name }}</h3>
                        <p class="text-purple-600 text-xs font-bold mb-3 uppercase tracking-wide">{{ $staff->position }}</p>
                        <p class="text-gray-600 text-sm leading-relaxed line-clamp-3">
                            {{ $staff->bio }}
                        </p>
                    </div>
                </div>
                @endforeach
            </div>
        </section>
        @endif

        <!-- ===== NILAI KENANGAN ===== -->
        <section class="mb-20">
            <div class="mb-8 text-center">
                <p class="text-xs font-bold text-purple-600 mb-2 tracking-wide flex items-center justify-center gap-2">
                    <span>🌟</span>
                    <span>VALUES • 가치관</span>
                </p>
                <h2 class="text-2xl lg:text-3xl font-bold bg-gradient-to-r from-purple-600 to-pink-600 bg-clip-text text-transparent">
                    우리의 가치 • Nilai-Nilai Kami
                </h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                @php
                    $values = [
                        ['함께 • Kebersamaan', 'Setiap detik yang dihabiskan bersama adalah harta yang tak ternilai.', '👥', 'purple'],
                        ['행복 • Kebahagiaan', 'Senyum dan tawa yang kita bagi menjadi energi positif dalam hidup.', '😊', 'pink'],
                        ['신뢰 • Kepercayaan', 'Membangun fondasi yang kuat dengan saling percaya dan mendukung.', '🛡️', 'purple'],
                        ['추억 • Kenangan', 'Mengabadikan setiap momen indah dalam memori yang tak terlupakan.', '📷', 'pink'],
                        ['사랑 • Kasih Sayang', 'Cinta tulus yang tumbuh dan berkembang seiring waktu.', '💕', 'purple'],
                        ['희망 • Harapan', 'Memandang masa depan dengan penuh optimisme dan impian bersama.', '✨', 'pink'],
                    ];
                @endphp

                @foreach ($values as [$title, $desc, $emoji, $color])
                <div class="bg-white/90 backdrop-blur-sm border-2 border-{{ $color }}-200 rounded-2xl p-6 hover:border-{{ $color }}-400 hover:shadow-xl transition-all duration-300 text-center group hover:-translate-y-1">
                    <div class="w-14 h-14 mx-auto mb-4 flex items-center justify-center bg-gradient-to-br from-{{ $color }}-100 to-pink-100 rounded-2xl group-hover:scale-110 group-hover:rotate-6 transition-all duration-300 shadow-md">
                        <span class="text-2xl">{{ $emoji }}</span>
                    </div>
                    <h3 class="font-bold text-gray-900 text-base mb-2">{{ $title }}</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">{{ $desc }}</p>
                </div>
                @endforeach
            </div>
        </section>

        <!-- ===== KONTAK ===== -->
        @if (!$contacts->isEmpty())
        <section class="mb-20">
            <div class="mb-8 text-center">
                <p class="text-xs font-bold text-purple-600 mb-2 tracking-wide flex items-center justify-center gap-2">
                    <span>📞</span>
                    <span>CONTACT • 연락처</span>
                </p>
                <h2 class="text-2xl lg:text-3xl font-bold bg-gradient-to-r from-purple-600 to-pink-600 bg-clip-text text-transparent">
                    연락하기 • Tetap Terhubung
                </h2>
            </div>

            <div class="bg-gradient-to-br from-purple-100 to-pink-100 border-2 border-purple-300 rounded-3xl p-8 flex flex-wrap justify-center gap-4 shadow-xl">
                @foreach ($contacts as $contact)
                <div class="flex items-center gap-3 bg-white/90 backdrop-blur-sm px-5 py-3 rounded-2xl border-2 border-purple-200 hover:border-purple-400 hover:shadow-lg transition-all hover:-translate-y-1">
                    <x-icon.contact-icon :contact="$contact" />
                    <div>
                        <p class="font-bold text-gray-900 text-sm">{{ ucwords($contact->platform) }}</p>
                        <p class="text-gray-600 text-xs">{{ $contact->contact }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </section>
        @endif

        <!-- ===== PENCAPAIAN & MOMEN ISTIMEWA ===== -->
        @if (!$achievements->isEmpty())
        <section class="mb-20">
            <div class="mb-8 text-center">
                <p class="text-xs font-bold text-purple-600 mb-2 tracking-wide flex items-center justify-center gap-2">
                    <span>🏆</span>
                    <span>ACHIEVEMENTS • 성취</span>
                </p>
                <h2 class="text-2xl lg:text-3xl font-bold bg-gradient-to-r from-purple-600 to-pink-600 bg-clip-text text-transparent mb-3">
                    특별한 순간과 성취 • Momen Istimewa
                </h2>
                <p class="text-gray-700 max-w-2xl mx-auto font-medium">
                    모든 성취는 노력과 헌신의 증거입니다<br>
                    Setiap pencapaian adalah bukti kerja keras dan dedikasi 💪
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                @foreach ($achievements as $achievement)
                <div class="bg-white/90 backdrop-blur-sm border-2 border-purple-200 rounded-3xl overflow-hidden hover:border-purple-400 hover:shadow-2xl transition-all duration-300 group hover:-translate-y-2">
                    @if ($achievement->image)
                        <div class="relative overflow-hidden">
                            <img src="{{ asset("storage/$achievement->image") }}"
                                 alt="{{ $achievement->title }}"
                                 class="w-full h-48 object-cover group-hover:scale-110 transition-transform duration-500">
                            <div class="absolute inset-0 bg-gradient-to-t from-purple-900/40 via-purple-500/10 to-transparent"></div>
                        </div>
                    @else
                        <div class="w-full h-48 flex items-center justify-center bg-gradient-to-br from-purple-500 via-pink-500 to-purple-500 text-white text-4xl font-bold">
                            <span>{{ Str::substr($achievement->title, 0, 1) }}</span>
                        </div>
                    @endif

                    <div class="p-6 text-center">
                        <h3 class="text-lg font-bold text-gray-900 mb-1 group-hover:text-transparent group-hover:bg-clip-text group-hover:bg-gradient-to-r group-hover:from-purple-600 group-hover:to-pink-600 transition-all">
                            {{ $achievement->title }}
                        </h3>
                        <p class="text-sm text-purple-600 font-bold mb-3">
                            {{ $achievement->organizer }}
                        </p>
                        <p class="text-gray-600 text-sm leading-relaxed line-clamp-4">
                            {{ $achievement->description }}
                        </p>
                    </div>
                </div>
                @endforeach
            </div>
        </section>
        @endif

    </div>
</main>

<x-footer />
@endsection
