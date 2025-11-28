@extends('layouts.app')

@section('title', 'Confession')

@section('content')
<x-navbar />

<main class="min-h-screen bg-gradient-to-br from-purple-50 via-pink-50 to-purple-100 py-16 px-6">
    <div class="max-w-2xl mx-auto">
        <!-- Header Section -->
        <div class="text-center mb-10 animate-fade-in">
            <div class="inline-block mb-4">
                <span class="text-6xl animate-bounce inline-block">💌</span>
            </div>
            <h1 class="text-4xl md:text-5xl font-bold bg-gradient-to-r from-purple-600 via-pink-500 to-purple-600 bg-clip-text text-transparent mb-3">
                마음 편지함
            </h1>
            <p class="text-lg text-purple-600 mb-2 font-semibold">Secret Message Box 💜</p>
            <p class="text-sm text-gray-600 leading-relaxed max-w-lg mx-auto">
                말하지 못했던 그 마음, 여기에 남겨주세요<br>
                <span class="text-xs">Kata-kata yang tersimpan di hati bisa kamu tulis di sini ✨</span>
            </p>
        </div>

        <!-- View Messages Button -->
        <div class="flex justify-center mb-8">
            <a href="{{ route('confes.list') }}"
               class="inline-flex items-center gap-3 bg-gradient-to-r from-purple-500 via-pink-500 to-purple-500 text-white font-bold px-8 py-3 rounded-full hover:shadow-2xl hover:scale-105 active:scale-95 transition-all duration-300 group shadow-lg">
                <span class="text-xl group-hover:rotate-12 transition-transform duration-300">📬</span>
                <span>편지함 보기 / Lihat Pesan</span>
                <span class="bg-white/30 text-xs font-bold px-2 py-1 rounded-full">✨</span>
            </a>
        </div>

        <!-- Fun Stats -->
        <div class="flex justify-center gap-3 mb-8 text-center">
            <div class="bg-white/80 backdrop-blur-sm rounded-2xl px-5 py-3 shadow-md border-2 border-purple-200">
                <p class="text-2xl font-bold">🎀</p>
                <p class="text-[10px] text-purple-600 mt-1 font-semibold">익명 편지</p>
            </div>
            <div class="bg-white/80 backdrop-blur-sm rounded-2xl px-5 py-3 shadow-md border-2 border-pink-200">
                <p class="text-2xl font-bold">💝</p>
                <p class="text-[10px] text-pink-600 mt-1 font-semibold">진심 전달</p>
            </div>
            <div class="bg-white/80 backdrop-blur-sm rounded-2xl px-5 py-3 shadow-md border-2 border-purple-200">
                <p class="text-2xl font-bold">✨</p>
                <p class="text-[10px] text-purple-600 mt-1 font-semibold">안전 보장</p>
            </div>
        </div>

        <!-- Form Card -->
        <div class="bg-white/90 backdrop-blur-sm rounded-3xl shadow-2xl p-6 md:p-8 border-2 border-purple-200 relative overflow-hidden">
            <!-- Decorative elements -->
            <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-purple-300 to-pink-300 rounded-full blur-3xl opacity-20 -mr-16 -mt-16"></div>
            <div class="absolute bottom-0 left-0 w-32 h-32 bg-gradient-to-tr from-pink-300 to-purple-300 rounded-full blur-3xl opacity-20 -ml-16 -mb-16"></div>

            <!-- Cute corner dots -->
            <div class="absolute top-3 left-3 w-2 h-2 bg-purple-400 rounded-full animate-pulse"></div>
            <div class="absolute top-3 right-3 w-2 h-2 bg-pink-400 rounded-full animate-pulse delay-100"></div>
            <div class="absolute bottom-3 left-3 w-2 h-2 bg-pink-400 rounded-full animate-pulse delay-200"></div>
            <div class="absolute bottom-3 right-3 w-2 h-2 bg-purple-400 rounded-full animate-pulse delay-300"></div>

            <form action="{{ route('confes.store') }}" method="POST" class="space-y-5 relative z-10">
                @csrf

                <!-- Success Message -->
                @if(session('success'))
                <div class="bg-gradient-to-r from-purple-50 to-pink-50 border-2 border-purple-300 rounded-2xl p-4 mb-6 animate-fade-in">
                    <p class="text-purple-700 text-center font-semibold flex items-center justify-center gap-2">
                        <span class="text-xl">✨</span>
                        {{ session('success') }}
                        <span class="text-xl">💜</span>
                    </p>
                </div>
                @endif

                <!-- Error Messages -->
                @if($errors->any())
                <div class="bg-gradient-to-r from-red-50 to-pink-50 border-2 border-red-300 rounded-2xl p-4 mb-6">
                    <p class="text-red-700 text-sm font-bold mb-2">Oops! Ada yang kurang nih:</p>
                    <ul class="text-red-600 text-xs space-y-1">
                        @foreach($errors->all() as $error)
                            <li>• {{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <!-- To/Untuk Section -->
                <div class="group">
                    <label class="flex items-center gap-2 text-sm font-bold text-gray-800 mb-3">
                        <span class="text-lg">📨</span>
                        <span>받는 사람 <span class="text-xs font-normal text-gray-500">(Untuk / To)</span></span>
                    </label>
                    <div class="grid grid-cols-2 gap-3">
                        <label class="relative cursor-pointer group/radio">
                            <input type="radio" name="untuk" value="damkar" class="peer sr-only" required>
                            <div class="bg-white border-2 border-purple-200 rounded-2xl p-4 text-center transition-all duration-300 peer-checked:border-purple-500 peer-checked:bg-gradient-to-br peer-checked:from-purple-50 peer-checked:to-pink-50 peer-checked:shadow-lg hover:border-purple-300 hover:shadow-md">
                                <div class="text-3xl mb-2 group-hover/radio:scale-110 transition-transform duration-300">🦸🏻‍♂️</div>
                                <p class="font-bold text-purple-700 text-sm">Damkar</p>
                                <p class="text-[10px] text-purple-500 font-semibold mt-1">담카르 • 앙가</p>
                            </div>
                            <div class="absolute top-2 right-2 w-5 h-5 bg-purple-500 rounded-full flex items-center justify-center opacity-0 peer-checked:opacity-100 transition-opacity duration-300">
                                <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                </svg>
                            </div>
                        </label>

                        <label class="relative cursor-pointer group/radio">
                            <input type="radio" name="untuk" value="minje" class="peer sr-only" required>
                            <div class="bg-white border-2 border-pink-200 rounded-2xl p-4 text-center transition-all duration-300 peer-checked:border-pink-500 peer-checked:bg-gradient-to-br peer-checked:from-pink-50 peer-checked:to-purple-50 peer-checked:shadow-lg hover:border-pink-300 hover:shadow-md">
                                <div class="text-3xl mb-2 group-hover/radio:scale-110 transition-transform duration-300">🦸🏻‍♀️</div>
                                <p class="font-bold text-pink-700 text-sm">Min Je</p>
                                <p class="text-[10px] text-pink-500 font-semibold mt-1">민제 • 자스민</p>
                            </div>
                            <div class="absolute top-2 right-2 w-5 h-5 bg-pink-500 rounded-full flex items-center justify-center opacity-0 peer-checked:opacity-100 transition-opacity duration-300">
                                <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                </svg>
                            </div>
                        </label>
                    </div>
                    <p class="text-xs text-gray-500 mt-2 ml-1">💡 Pilih salah satu penerima pesan</p>
                </div>

                <!-- Name Input -->
                <div class="group">
                    <label class="flex items-center gap-2 text-sm font-bold text-gray-800 mb-3">
                        <span class="text-lg">👤</span>
                        <span>보내는 사람 <span class="text-xs font-normal text-gray-500">(Dari / From - opsional)</span></span>
                    </label>
                    <input
                        type="text"
                        name="nama"
                        class="w-full bg-white border-2 border-purple-200 rounded-2xl px-5 py-3 text-gray-700 placeholder-gray-400 focus:border-purple-400 focus:ring-4 focus:ring-purple-100 transition-all duration-300 outline-none group-hover:border-purple-300"
                        placeholder="익명 / Anonymous / atau tulis namamu~"
                    >
                    <p class="text-xs text-gray-500 mt-2 ml-1">💡 Kosongkan jika ingin tetap misterius hehe</p>
                </div>

                <!-- Message Textarea -->
                <div class="group">
                    <label class="flex items-center gap-2 text-sm font-bold text-gray-800 mb-3">
                        <span class="text-lg">💭</span>
                        <span>하고 싶은 말 <span class="text-xs font-normal text-gray-500">(Pesan)</span></span>
                    </label>
                    <textarea
                        name="pesan"
                        rows="6"
                        class="w-full bg-white border-2 border-purple-200 rounded-2xl px-5 py-4 text-gray-700 placeholder-gray-400 focus:border-purple-400 focus:ring-4 focus:ring-purple-100 transition-all duration-300 outline-none resize-none group-hover:border-purple-300"
                        placeholder="사랑해... 아니 그게 아니라...&#10;&#10;Tulis apa aja yang ada di hatimu! Gapapa kok, nggak ada yang ngehakimin 🤗"
                        required
                    ></textarea>
                    <p class="text-xs text-gray-500 mt-2 ml-1 flex items-center gap-1">
                        <span class="animate-pulse">💜</span>
                        <span>Tulis dengan jujur ya~ 진심을 담아주세요</span>
                    </p>
                </div>

                <!-- Submit Button -->
                <div class="pt-4">
                    <button
                        type="submit"
                        class="w-full bg-gradient-to-r from-purple-500 via-pink-500 to-purple-500 text-white font-bold py-4 rounded-2xl hover:shadow-2xl hover:scale-[1.02] active:scale-[0.98] transition-all duration-300 flex items-center justify-center gap-2 group relative overflow-hidden shadow-lg"
                    >
                        <span class="absolute inset-0 bg-gradient-to-r from-pink-500 via-purple-500 to-pink-500 opacity-0 group-hover:opacity-100 transition-opacity duration-500"></span>
                        <span class="relative flex items-center gap-2">
                            <span class="group-hover:animate-bounce">💌</span>
                            <span>보내기 / Kirim Pesan</span>
                            <span class="group-hover:animate-bounce">✨</span>
                        </span>
                    </button>
                    <p class="text-center text-xs text-gray-500 mt-4 flex items-center justify-center gap-1">
                        <span>🔒</span>
                        <span>Pesanmu aman dan dijaga kerahasiaannya</span>
                        <span>💜</span>
                    </p>
                </div>
            </form>
        </div>

        <!-- Bottom Note -->
        <div class="text-center mt-8 space-y-2">
            <p class="text-sm text-gray-600 font-medium">
                <span class="inline-block animate-pulse">🌸</span>
                감사합니다 ~ Terima kasih sudah berbagi
                <span class="inline-block animate-pulse">🌸</span>
            </p>
            <p class="text-xs text-gray-500">
                Setiap pesan yang dikirim pasti dibaca dengan hati yang terbuka 💕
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
.delay-300 { animation-delay: 300ms; }
</style>
@endsection
