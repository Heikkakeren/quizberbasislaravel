<x-app-layout>
<div class="min-h-screen flex items-center justify-center p-6 bg-gradient-to-br from-indigo-600 via-purple-600 to-pink-500">

    <div class="w-full max-w-lg">

        {{-- RESULT CARD --}}
        <div class="bg-white rounded-3xl shadow-2xl overflow-hidden text-center">

            {{-- TOP BANNER --}}
            <div class="p-10
                @if($result->is_passed) bg-gradient-to-br from-emerald-400 to-green-500 @else bg-gradient-to-br from-red-400 to-rose-500 @endif">
                <div class="text-7xl mb-4">
                    @if($result->is_passed) 🎉 @else 😔 @endif
                </div>
                <h1 class="text-3xl font-extrabold text-white mb-2">
                    @if($result->is_passed) Selamat! @else Coba Lagi! @endif
                </h1>
                <p class="text-white/80 text-lg">
                    @if($result->is_passed) Kamu berhasil menyelesaikan quiz ini! @else Kamu belum mencapai skor kelulusan. @endif
                </p>
            </div>

            <div class="p-8">
                {{-- SCORE CIRCLE --}}
                <div class="relative w-40 h-40 mx-auto mb-6">
                    <svg class="w-40 h-40 transform -rotate-90" viewBox="0 0 120 120">
                        <circle cx="60" cy="60" r="52" fill="none" stroke="#e5e7eb" stroke-width="10"/>
                        <circle cx="60" cy="60" r="52" fill="none"
                            @if($result->is_passed) stroke="#10b981" @else stroke="#ef4444" @endif
                            stroke-width="10" stroke-linecap="round"
                            stroke-dasharray="{{ $result->score }} 100"
                            class="transition-all duration-1000"/>
                    </svg>
                    <div class="absolute inset-0 flex items-center justify-center">
                        <div>
                            <div class="text-4xl font-extrabold
                                @if($result->is_passed) text-emerald-600 @else text-red-500 @endif">
                                {{ $result->score }}%
                            </div>
                            <div class="text-xs text-gray-400 font-semibold">Skor</div>
                        </div>
                    </div>
                </div>

                {{-- STATS --}}
                <div class="grid grid-cols-3 gap-4 mb-8">
                    <div class="p-4 bg-gray-50 rounded-2xl">
                        <div class="text-2xl font-extrabold text-gray-800">{{ $result->correct_answers }}</div>
                        <div class="text-xs text-gray-500 font-semibold mt-1">Benar</div>
                    </div>
                    <div class="p-4 bg-gray-50 rounded-2xl">
                        <div class="text-2xl font-extrabold text-gray-800">{{ $result->total_questions - $result->correct_answers }}</div>
                        <div class="text-xs text-gray-500 font-semibold mt-1">Salah</div>
                    </div>
                    <div class="p-4 bg-gray-50 rounded-2xl">
                        <div class="text-2xl font-extrabold text-gray-800">{{ $result->total_questions }}</div>
                        <div class="text-xs text-gray-500 font-semibold mt-1">Total</div>
                    </div>
                </div>

                {{-- PASS STATUS --}}
                <div class="p-4 rounded-2xl mb-8
                    @if($result->is_passed) bg-emerald-50 border-2 border-emerald-200 @else bg-red-50 border-2 border-red-200 @endif">
                    <p class="text-lg font-bold
                        @if($result->is_passed) text-emerald-700 @else text-red-600 @endif">
                        @if($result->is_passed) ✅ LULUS — Nilai lulus: {{ $quiz->pass_score }}% @else ❌ TIDAK LULUS — Nilai lulus: {{ $quiz->pass_score }}% @endif
                    </p>
                </div>

                {{-- QUIZ INFO --}}
                <div class="p-4 bg-gray-50 rounded-2xl mb-8 text-left">
                    <h3 class="font-bold text-gray-800 mb-2">{{ $quiz->title }}</h3>
                    <div class="flex items-center gap-4 text-sm text-gray-600">
                        <span>📂 {{ $quiz->category->name ?? 'Umum' }}</span>
                        <span>⏱️ {{ $quiz->duration }} menit</span>
                        <span>❓ {{ $result->total_questions }} soal</span>
                    </div>
                </div>

                {{-- ACTION BUTTONS --}}
                <div class="flex flex-col sm:flex-row gap-3">
                    <a href="{{ route('quizzes.show', $quiz->id) }}"
                       class="flex-1 py-3.5 text-center text-base font-bold text-white rounded-xl
                              bg-gradient-to-r from-indigo-500 to-purple-600
                              hover:from-indigo-600 hover:to-purple-700
                              shadow-lg transition">
                        🔄 Coba Lagi
                    </a>
                    <a href="{{ route('dashboard') }}"
                       class="flex-1 py-3.5 text-center text-base font-bold text-gray-700 rounded-xl
                              bg-gray-100 hover:bg-gray-200 transition shadow-md">
                        🏠 Dashboard
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
</x-app-layout>
