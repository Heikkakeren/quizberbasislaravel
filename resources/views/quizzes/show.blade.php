<x-app-layout>
<div class="min-h-screen flex items-center justify-center p-6 bg-gradient-to-br from-indigo-600 via-purple-600 to-pink-500">

    <div class="w-full max-w-2xl">

        {{-- BACK BUTTON --}}
        <a href="{{ route('dashboard') }}"
           class="inline-flex items-center gap-2 px-4 py-2 bg-white/15 backdrop-blur-sm text-white rounded-xl hover:bg-white/25 transition mb-6 text-sm font-semibold">
            ← Kembali ke Dashboard
        </a>

        {{-- QUIZ CARD --}}
        <div class="bg-white rounded-3xl shadow-2xl overflow-hidden">

            {{-- IMAGE HEADER --}}
            @if($quiz->image)
                <div class="relative h-56 overflow-hidden">
                    <img src="{{ asset('storage/' . $quiz->image) }}" alt="{{ $quiz->title }}"
                         class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
                    <div class="absolute bottom-4 left-6 right-6">
                        <div class="flex items-center gap-2 mb-2 flex-wrap">
                            @if($quiz->difficulty == 'easy')
                                <span class="px-3 py-1 bg-green-500 text-white text-xs font-bold rounded-full">🟢 Mudah</span>
                            @elseif($quiz->difficulty == 'medium')
                                <span class="px-3 py-1 bg-yellow-500 text-white text-xs font-bold rounded-full">🟡 Sedang</span>
                            @else
                                <span class="px-3 py-1 bg-red-500 text-white text-xs font-bold rounded-full">🔴 Sulit</span>
                            @endif
                            <span class="px-3 py-1 bg-blue-500 text-white text-xs font-bold rounded-full">
                                📂 {{ $quiz->category->name ?? 'Umum' }}
                            </span>
                        </div>
                        <h1 class="text-2xl font-extrabold text-white">{{ $quiz->title }}</h1>
                    </div>
                </div>
            @else
                <div class="h-48 bg-gradient-to-r from-indigo-500 via-purple-500 to-pink-500 flex items-center justify-center relative">
                    <span class="text-7xl">🎯</span>
                    <div class="absolute bottom-4 left-6 right-6">
                        <div class="flex items-center gap-2 mb-2 flex-wrap">
                            @if($quiz->difficulty == 'easy')
                                <span class="px-3 py-1 bg-green-500 text-white text-xs font-bold rounded-full">🟢 Mudah</span>
                            @elseif($quiz->difficulty == 'medium')
                                <span class="px-3 py-1 bg-yellow-500 text-white text-xs font-bold rounded-full">🟡 Sedang</span>
                            @else
                                <span class="px-3 py-1 bg-red-500 text-white text-xs font-bold rounded-full">🔴 Sulit</span>
                            @endif
                            <span class="px-3 py-1 bg-blue-500 text-white text-xs font-bold rounded-full">
                                📂 {{ $quiz->category->name ?? 'Umum' }}
                            </span>
                        </div>
                        <h1 class="text-2xl font-extrabold text-white">{{ $quiz->title }}</h1>
                    </div>
                </div>
            @endif

            <div class="p-8">
                {{-- DESKRIPSI --}}
                @if($quiz->description)
                    <p class="text-gray-600 text-center mb-8 text-lg">{{ $quiz->description }}</p>
                @endif

                {{-- INFO GRID --}}
                <div class="grid grid-cols-3 gap-4 mb-8">
                    <div class="text-center p-4 bg-indigo-50 rounded-2xl">
                        <div class="text-2xl mb-1">❓</div>
                        <div class="text-xl font-extrabold text-indigo-600">{{ $quiz->questions->count() }}</div>
                        <div class="text-xs text-gray-500 font-semibold mt-1">Soal</div>
                    </div>
                    <div class="text-center p-4 bg-amber-50 rounded-2xl">
                        <div class="text-2xl mb-1">⏱️</div>
                        <div class="text-xl font-extrabold text-amber-600">{{ $quiz->duration }}</div>
                        <div class="text-xs text-gray-500 font-semibold mt-1">Menit</div>
                    </div>
                    <div class="text-center p-4 bg-emerald-50 rounded-2xl">
                        <div class="text-2xl mb-1">✅</div>
                        <div class="text-xl font-extrabold text-emerald-600">{{ $quiz->pass_score }}%</div>
                        <div class="text-xs text-gray-500 font-semibold mt-1">Nilai Lulus</div>
                    </div>
                </div>

                {{-- PREVIOUS RESULT --}}
                @if($previousResult)
                    <div class="mb-6 p-4 rounded-2xl text-center
                        @if($previousResult->is_passed) bg-emerald-50 border-2 border-emerald-200 @else bg-red-50 border-2 border-red-200 @endif">
                        <p class="text-sm font-semibold mb-1
                            @if($previousResult->is_passed) text-emerald-700 @else text-red-600 @endif">
                            @if($previousResult->is_passed) 🎉 Kamu sudah lulus quiz ini! @else 😔 Kamu belum lulus. Coba lagi! @endif
                        </p>
                        <p class="text-2xl font-extrabold
                            @if($previousResult->is_passed) text-emerald-600 @else text-red-500 @endif">
                            Skor: {{ $previousResult->score }}%
                        </p>
                        <p class="text-sm text-gray-500 mt-1">{{ $previousResult->correct_answers }}/{{ $previousResult->total_questions }} jawaban benar</p>
                    </div>
                @endif

                {{-- ACTION BUTTONS --}}
                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="{{ route('quizzes.start', $quiz->id) }}"
                       class="flex-1 py-4 text-center text-lg font-bold text-white rounded-2xl
                              bg-gradient-to-r from-indigo-500 to-purple-600
                              hover:from-indigo-600 hover:to-purple-700
                              shadow-lg hover:shadow-xl transition transform hover:scale-105">
                        🚀 {{ $previousResult ? 'Coba Lagi' : 'Mulai Quiz' }}
                    </a>
                    <a href="{{ route('dashboard') }}"
                       class="flex-1 py-4 text-center text-lg font-bold text-gray-700 rounded-2xl
                              bg-gray-100 hover:bg-gray-200 transition shadow-md">
                        ← Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
</x-app-layout>
