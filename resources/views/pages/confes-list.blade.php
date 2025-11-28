@extends('layouts.app')

@section('title', 'Daftar Confession')

@section('content')
<x-navbar />

<main class="min-h-screen bg-gradient-to-br from-purple-50 via-pink-50 to-purple-100 py-16 px-6">
    <div class="max-w-4xl mx-auto">
        <!-- Header -->
        <div class="text-center mb-10 animate-fade-in">
            <div class="inline-block mb-4">
                <span class="text-6xl animate-bounce inline-block">📬</span>
            </div>
            <h1 class="text-4xl md:text-5xl font-bold bg-gradient-to-r from-purple-600 via-pink-500 to-purple-600 bg-clip-text text-transparent mb-3">
                받은 편지함
            </h1>
            <p class="text-lg text-purple-600 mb-2 font-semibold">Confession Inbox 💜</p>
            <div class="inline-flex items-center gap-2 bg-white/80 backdrop-blur-sm rounded-full px-6 py-3 shadow-md border-2 border-purple-200 mt-4">
                <span class="text-purple-500">💌</span>
                <p class="text-sm text-gray-700 font-medium">
                    Total pesan: <span class="font-bold text-purple-600">{{ $confessions->count() }}</span>
                </p>
            </div>
        </div>

        <!-- Success Message -->
        @if(session('success'))
        <div class="bg-gradient-to-r from-purple-50 to-pink-50 border-2 border-purple-300 rounded-2xl p-4 mb-8 animate-fade-in max-w-2xl mx-auto">
            <p class="text-purple-700 text-center font-semibold flex items-center justify-center gap-2">
                <span class="text-xl">✨</span>
                {{ session('success') }}
                <span class="text-xl">💜</span>
            </p>
        </div>
        @endif

        <!-- Confessions List -->
        <div class="space-y-5">
            @forelse($confessions as $confession)
            <div class="bg-white/90 backdrop-blur-sm rounded-3xl shadow-xl p-6 md:p-7 border-2 border-purple-200 hover:shadow-2xl hover:border-purple-300 transition-all duration-300 hover:scale-[1.01] relative overflow-hidden group">
                <!-- Decorative elements -->
                <div class="absolute top-0 right-0 w-24 h-24 bg-gradient-to-br from-purple-300 to-pink-300 rounded-full blur-3xl opacity-20 -mr-12 -mt-12 group-hover:opacity-30 transition-opacity"></div>

                <!-- Cute corner dots -->
                <div class="absolute top-2 left-2 w-2 h-2 bg-purple-400 rounded-full animate-pulse"></div>
                <div class="absolute bottom-2 right-2 w-2 h-2 bg-pink-400 rounded-full animate-pulse delay-200"></div>

                <!-- Header Card with "To" Section -->
                <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4 mb-4 relative z-10">
                    <div class="flex items-start gap-3 flex-1">
                        <!-- Avatar -->
                        <div class="w-12 h-12 bg-gradient-to-br from-purple-400 via-pink-400 to-purple-400 rounded-full flex items-center justify-center text-white text-lg font-bold shadow-md flex-shrink-0">
                            {{ $confession->nama ? mb_substr(strtoupper($confession->nama), 0, 1) : '💌' }}
                        </div>

                        <!-- Info -->
                        <div class="flex-1 min-w-0">
                            <!-- From -->
                            <div class="mb-2">
                                <p class="text-xs text-gray-500 mb-0.5 flex items-center gap-1">
                                    <span>📤</span>
                                    <span class="font-semibold">From / 보내는 사람:</span>
                                </p>
                                <p class="font-bold text-gray-800 text-base">
                                    {{ $confession->nama ?: '익명 (Anonymous)' }}
                                </p>
                            </div>

                            <!-- To -->
                            <div class="mb-2">
                                <p class="text-xs text-gray-500 mb-0.5 flex items-center gap-1">
                                    <span>📥</span>
                                    <span class="font-semibold">To / 받는 사람:</span>
                                </p>
                                @if($confession->untuk === 'damkar')
                                    <div class="inline-flex items-center gap-2 bg-gradient-to-r from-purple-100 to-purple-50 border-2 border-purple-300 rounded-full px-3 py-1">
                                        <span class="text-base">🦸🏻‍♂️</span>
                                        <span class="font-bold text-purple-700 text-sm">Damkar</span>
                                        <span class="text-[10px] text-purple-500">담카르 • 앙가</span>
                                    </div>
                                @else
                                    <div class="inline-flex items-center gap-2 bg-gradient-to-r from-pink-100 to-pink-50 border-2 border-pink-300 rounded-full px-3 py-1">
                                        <span class="text-base">🦸🏻‍♀️</span>
                                        <span class="font-bold text-pink-700 text-sm">Min Je</span>
                                        <span class="text-[10px] text-pink-500">민제 • 자스민</span>
                                    </div>
                                @endif
                            </div>

                            <!-- Time -->
                            <p class="text-xs text-gray-500 flex items-center gap-1">
                                <span>⏰</span>
                                <span>{{ $confession->created_at->diffForHumans() }}</span>
                            </p>
                        </div>
                    </div>

                    <!-- Delete Button -->
                    <form action="{{ route('confes.destroy', $confession->id) }}" method="POST" onsubmit="return confirm('🗑️ Yakin ingin menghapus pesan ini?\n\n이 메시지를 삭제하시겠습니까?')" class="flex-shrink-0">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="p-2.5 text-red-400 hover:text-white hover:bg-red-500 rounded-xl transition-all duration-200 group/btn border-2 border-transparent hover:border-red-500">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 group-hover/btn:scale-110 transition-transform" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd" />
                            </svg>
                        </button>
                    </form>
                </div>

                <!-- Message Content -->
                <div class="bg-gradient-to-br from-purple-50 via-pink-50 to-purple-50 rounded-2xl p-5 md:p-6 border-2 border-purple-200 relative z-10 shadow-sm">
                    <div class="flex items-start gap-2">
                        <span class="text-purple-400 text-xl flex-shrink-0">💭</span>
                        <p class="text-gray-700 leading-relaxed whitespace-pre-wrap flex-1 text-sm md:text-base">{{ $confession->pesan }}</p>
                    </div>
                </div>

                <!-- Footer -->
                <div class="mt-4 flex flex-wrap items-center justify-between gap-2 relative z-10">
                    <div class="flex items-center gap-2 text-xs text-gray-500">
                        <span>📅</span>
                        <span>{{ $confession->created_at->format('d M Y, H:i') }}</span>
                    </div>
                    <div class="flex items-center gap-1.5 bg-purple-100 px-3 py-1 rounded-full">
                        <span class="text-purple-500 text-sm">💜</span>
                        <span class="text-xs text-purple-700 font-semibold">Message #{{ $confession->id }}</span>
                    </div>
                </div>
            </div>
            @empty
            <div class="text-center py-20">
                <div class="text-8xl mb-6 animate-pulse">📭</div>
                <h3 class="text-2xl font-bold bg-gradient-to-r from-purple-600 to-pink-600 bg-clip-text text-transparent mb-2">
                    아직 메시지가 없어요
                </h3>
                <p class="text-gray-600 text-lg mb-1 font-medium">Belum ada pesan masuk</p>
                <p class="text-gray-500 text-sm">Sabar ya~ pesan akan muncul di sini 💕</p>

                <div class="mt-8">
                    <a href="{{ route('confes.index') }}"
                        class="inline-flex items-center gap-2 bg-gradient-to-r from-purple-500 via-pink-500 to-purple-500 text-white font-bold px-8 py-4 rounded-full shadow-lg hover:shadow-2xl hover:scale-105 transition-all duration-300">
                        <span>✍️</span>
                        <span>Tulis Confession Pertama</span>
                        <span>→</span>
                    </a>
                </div>
            </div>
            @endforelse
        </div>

        <!-- Action Buttons -->
        @if($confessions->count() > 0)
        <div class="flex flex-col sm:flex-row gap-4 justify-center items-center mt-12">
            <a href="{{ route('confes.index') }}"
                class="inline-flex items-center gap-2 bg-white hover:bg-purple-50 text-purple-600 font-bold px-8 py-3 rounded-full shadow-md hover:shadow-lg transition-all border-2 border-purple-300 hover:border-purple-400">
                <span>←</span>
                <span>Kembali ke Form</span>
            </a>

            <a href="{{ route('home') }}"
                class="inline-flex items-center gap-2 bg-gradient-to-r from-purple-500 to-pink-500 hover:from-purple-600 hover:to-pink-600 text-white font-bold px-8 py-3 rounded-full shadow-md hover:shadow-lg transition-all">
                <span>🏠</span>
                <span>Ke Beranda</span>
            </a>
        </div>
        @endif

        <!-- Bottom Note -->
        <div class="text-center mt-12 space-y-2">
            <p class="text-sm text-gray-600 font-medium">
                <span class="inline-block animate-pulse">🌸</span>
                모든 메시지 소중히 읽었습니다
                <span class="inline-block animate-pulse">🌸</span>
            </p>
            <p class="text-xs text-gray-500">
                Setiap pesan dibaca dengan penuh perhatian 💕
            </p>
        </div>
    </div>
</main>

<x-footer />

<style>
@keyframes fade-in {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.animate-fade-in {
    animation: fade-in 0.6s ease-out;
}

.delay-100 { animation-delay: 100ms; }
.delay-200 { animation-delay: 200ms; }
</style>
@endsection
