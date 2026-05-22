<x-app-layout>
<div class="min-h-screen flex items-center justify-center p-4 bg-gradient-to-br from-indigo-600 via-purple-600 to-pink-500">

    <div class="w-full max-w-2xl">

        {{-- QUIZ HEADER --}}
        <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-4 mb-6 flex items-center justify-between">
            <a href="{{ route('quizzes.show', $quiz->id) }}"
               class="text-white/80 hover:text-white transition text-sm font-semibold flex items-center gap-1">
                ← Keluar
            </a>
            <div class="text-white font-bold text-sm">{{ $quiz->title }}</div>
            <div class="text-white/80 text-sm font-semibold">
                {{ $currentIndex + 1 }}/{{ $totalQuestions }}
            </div>
        </div>

        {{-- PROGRESS BAR --}}
        <div class="bg-white/20 rounded-full h-3 mb-6 overflow-hidden">
            <div class="h-full bg-gradient-to-r from-yellow-400 to-orange-400 rounded-full transition-all duration-500"
                 style="width: {{ $progress }}%"></div>
        </div>

        {{-- QUESTION CARD --}}
        <div class="bg-white rounded-3xl shadow-2xl overflow-hidden">

            {{-- QUESTION IMAGE --}}
            @if($question->image)
                <div class="h-56 overflow-hidden">
                    <img src="{{ asset('storage/' . $question->image) }}" alt="Question image"
                         class="w-full h-full object-cover">
                </div>
            @endif

            <div class="p-8">
                {{-- QUESTION NUMBER BADGE --}}
                <div class="inline-block px-4 py-1.5 bg-gradient-to-r from-indigo-500 to-purple-600 text-white text-sm font-bold rounded-full mb-4">
                    Soal {{ $currentIndex + 1 }} dari {{ $totalQuestions }}
                </div>

                {{-- QUESTION TEXT --}}
                <h2 class="text-xl md:text-2xl font-bold text-gray-900 mb-8 leading-relaxed">
                    {{ $question->question }}
                </h2>

                {{-- ANSWER OPTIONS --}}
                <div class="space-y-3" id="answers-container">
                    @foreach($question->answers as $index => $answer)
                        @php
                            $isSelected = isset($savedAnswers[$question->id]) && $savedAnswers[$question->id] == $answer->id;
                            $letter = chr(65 + $index); // A, B, C, D
                        @endphp
                        <label class="answer-option flex items-center gap-4 p-4 rounded-2xl border-2 cursor-pointer transition-all
                            @if($isSelected) border-indigo-500 bg-indigo-50 shadow-md scale-[1.02] @else border-gray-200 hover:border-indigo-300 hover:bg-indigo-50/50 @endif"
                            data-answer-id="{{ $answer->id }}">

                            <input type="radio" name="answer" value="{{ $answer->id }}"
                                   class="hidden"
                                   {{ $isSelected ? 'checked' : '' }}>

                            {{-- LETTER BADGE --}}
                            <div class="w-10 h-10 rounded-xl flex items-center justify-center text-sm font-bold shrink-0 transition
                                @if($isSelected) bg-indigo-500 text-white @else bg-gray-100 text-gray-600 @endif">
                                {{ $letter }}
                            </div>

                            {{-- ANSWER TEXT --}}
                            <span class="flex-1 text-gray-800 font-medium {{ $isSelected ? 'text-indigo-700' : '' }}">
                                {{ $answer->answer }}
                            </span>

                            {{-- CHECK ICON --}}
                            @if($isSelected)
                                <div class="w-8 h-8 bg-indigo-500 rounded-full flex items-center justify-center">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                                    </svg>
                                </div>
                            @endif
                        </label>
                    @endforeach
                </div>

                {{-- NAVIGATION BUTTONS --}}
                <div class="flex items-center justify-between mt-8 pt-6 border-t border-gray-100">
                    {{-- PREVIOUS --}}
                    @if($currentIndex > 0)
                        @php
                            $prevQuestion = $questions[$currentIndex - 1];
                        @endphp
                        <a href="{{ route('quizzes.question', ['quiz' => $quiz->id, 'question' => $prevQuestion->id]) }}"
                           class="px-6 py-3 bg-gray-100 text-gray-700 font-bold rounded-xl hover:bg-gray-200 transition">
                            ← Sebelumnya
                        </a>
                    @else
                        <div></div>
                    @endif

                    {{-- NEXT / SUBMIT --}}
                    @if($currentIndex < $totalQuestions - 1)
                        @php
                            $nextQuestion = $questions[$currentIndex + 1];
                        @endphp
                        <a href="{{ route('quizzes.question', ['quiz' => $quiz->id, 'question' => $nextQuestion->id]) }}"
                           class="px-8 py-3 bg-gradient-to-r from-indigo-500 to-purple-600 text-white font-bold rounded-xl hover:from-indigo-600 hover:to-purple-700 transition shadow-lg">
                            Selanjutnya →
                        </a>
                    @else
                        <form method="POST" action="{{ route('quizzes.submit', $quiz->id) }}"
                              onsubmit="return confirm('Yakin ingin mengirim jawaban quiz ini?')">
                            @csrf
                            <button type="submit"
                                    class="px-8 py-3 bg-gradient-to-r from-emerald-500 to-green-500 text-white font-bold rounded-xl hover:from-emerald-600 hover:to-green-600 transition shadow-lg text-lg">
                                🎯 Kirim Quiz
                            </button>
                        </form>
                    @endif
                </div>

                {{-- QUESTION NAV DOTS --}}
                <div class="flex flex-wrap gap-2 mt-6 justify-center">
                    @foreach($questions as $idx => $q)
                        @php
                            $answered = isset($savedAnswers[$q->id]);
                            $isCurrent = $idx == $currentIndex;
                        @endphp
                        <a href="{{ route('quizzes.question', ['quiz' => $quiz->id, 'question' => $q->id]) }}"
                           class="w-9 h-9 rounded-lg flex items-center justify-center text-xs font-bold transition
                              @if($isCurrent) bg-indigo-500 text-white ring-2 ring-indigo-300 ring-offset-2 @elseif($answered) bg-emerald-500 text-white @else bg-gray-200 text-gray-600 hover:bg-gray-300 @endif">
                            {{ $idx + 1 }}
                        </a>
                    @endforeach
                </div>

            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const container = document.getElementById('answers-container');
    const options = container.querySelectorAll('.answer-option');

    options.forEach(option => {
        option.addEventListener('click', function() {
            const answerId = this.dataset.answerId;

            // Update visual state
            options.forEach(opt => {
                opt.classList.remove('border-indigo-500', 'bg-indigo-50', 'shadow-md', 'scale-[1.02]');
                opt.classList.add('border-gray-200');
                const badge = opt.querySelector('.w-10');
                const text = opt.querySelector('.flex-1');
                const checkIcon = opt.querySelector('.w-8');
                if (badge) { badge.classList.remove('bg-indigo-500', 'text-white'); badge.classList.add('bg-gray-100', 'text-gray-600'); }
                if (text) text.classList.remove('text-indigo-700');
                if (checkIcon) checkIcon.remove();
            });

            this.classList.remove('border-gray-200');
            this.classList.add('border-indigo-500', 'bg-indigo-50', 'shadow-md', 'scale-[1.02]');
            const badge = this.querySelector('.w-10');
            const text = this.querySelector('.flex-1');
            if (badge) { badge.classList.remove('bg-gray-100', 'text-gray-600'); badge.classList.add('bg-indigo-500', 'text-white'); }
            if (text) text.classList.add('text-indigo-700');

            // Add check icon
            const check = document.createElement('div');
            check.className = 'w-8 h-8 bg-indigo-500 rounded-full flex items-center justify-center';
            check.innerHTML = '<svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>';
            this.appendChild(check);

            // Save via AJAX
            const radio = this.querySelector('input[type=radio]');
            radio.checked = true;

            fetch("{{ route('quizzes.save-answer', ['quiz' => $quiz->id, 'question' => $question->id]) }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ answer_id: answerId })
            });
        });
    });
});
</script>
</x-app-layout>
