<x-app-layout>
<div class="py-6">
    <div class="max-w-4xl mx-auto px-4">
        
        {{-- HEADER --}}
        <div class="flex justify-between items-center mb-6">
            <div>
                <a href="{{ route('admin.quizzes.show', $quiz->id) }}" class="text-indigo-600 hover:text-indigo-800 text-sm font-semibold">
                    ← Kembali ke Detail Quiz
                </a>
                <h1 class="text-3xl font-extrabold text-gray-800 mt-2">Kelola Soal: {{ $quiz->title }}</h1>
            </div>
            <button onclick="toggleAddForm()" 
                    class="px-4 py-2 bg-indigo-600 text-white rounded-xl font-bold hover:bg-indigo-700">
                ➕ Tambah Soal
            </button>
        </div>

        {{-- FORM TAMBAH SOAL --}}
        <div id="addQuestionForm" class="card p-6 mb-6 hidden">
            <h2 class="text-xl font-bold text-gray-800 mb-4">Tambah Soal Baru</h2>
            <form action="{{ route('admin.quizzes.questions.store', $quiz->id) }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="block text-sm font-bold text-gray-700 mb-2">Pertanyaan</label>
                    <textarea name="question" rows="3" required
                              class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-4 focus:ring-indigo-200 focus:border-indigo-400 outline-none"
                              placeholder="Tulis pertanyaan di sini..."></textarea>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-bold text-gray-700 mb-2">Pilihan Jawaban</label>
                    <div id="answersContainer">
                        @for($i = 0; $i < 4; $i++)
                        <div class="flex items-center gap-3 mb-2">
                            <input type="radio" name="correct_index" value="{{ $i }}" required class="w-5 h-5 text-indigo-600">
                            <span class="font-bold text-sm w-6">{{ chr(65 + $i) }}.</span>
                            <input type="text" name="answers[{{ $i }}][text]" required
                                   class="flex-1 px-4 py-2 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-200 focus:border-indigo-400 outline-none"
                                   placeholder="Pilihan {{ chr(65 + $i) }}">
                        </div>
                        @endfor
                    </div>
                    <p class="text-xs text-gray-500 mt-1">⚠️ Pilih satu jawaban yang benar (radio button)</p>
                </div>

                <div class="flex gap-2">
                    <button type="submit" class="px-6 py-3 bg-indigo-600 text-white rounded-xl font-bold hover:bg-indigo-700">
                        💾 Simpan Soal
                    </button>
                    <button type="button" onclick="toggleAddForm()" 
                            class="px-6 py-3 bg-gray-200 text-gray-700 rounded-xl font-bold hover:bg-gray-300">
                        Batal
                    </button>
                </div>
            </form>
        </div>

        {{-- DAFTAR SOAL --}}
        @forelse($quiz->questions as $index => $question)
        <div class="card p-6 mb-4">
            <div class="flex justify-between items-start mb-3">
                <h3 class="text-lg font-bold text-gray-800">
                    Soal {{ $index + 1 }}: {{ $question->question }}
                </h3>
                <div class="flex gap-2">
                    <button onclick="toggleEditForm({{ $question->id }})" 
                            class="px-3 py-1 bg-amber-500 text-white rounded-lg text-sm font-bold hover:bg-amber-600">
                        ✏️ Edit
                    </button>
                    <form action="{{ route('admin.quizzes.questions.destroy', [$quiz->id, $question->id]) }}" method="POST" 
                          onsubmit="return confirm('Yakin hapus soal ini?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="px-3 py-1 bg-red-500 text-white rounded-lg text-sm font-bold hover:bg-red-600">
                            🗑️ Hapus
                        </button>
                    </form>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-2">
                @foreach($question->answers as $answer)
                <div class="p-3 rounded-lg {{ $answer->is_correct ? 'bg-green-50 border-2 border-green-300' : 'bg-gray-50 border' }}">
                    <span class="font-bold">{{ chr(65 + $answer->order) }}.</span>
                    {{ $answer->answer }}
                    @if($answer->is_correct)
                        <span class="ml-2 text-xs bg-green-500 text-white px-2 py-0.5 rounded-full">✅</span>
                    @endif
                </div>
                @endforeach
            </div>

            {{-- FORM EDIT (HIDDEN) --}}
            <div id="editForm{{ $question->id }}" class="mt-4 hidden border-t pt-4">
                <form action="{{ route('admin.quizzes.questions.update', [$quiz->id, $question->id]) }}" method="POST">
                    @csrf @method('PUT')
                    <div class="mb-3">
                        <label class="block text-sm font-bold text-gray-700 mb-1">Pertanyaan</label>
                        <textarea name="question" rows="2" required
                                  class="w-full px-4 py-2 border-2 border-gray-200 rounded-xl">{{ $question->question }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label class="block text-sm font-bold text-gray-700 mb-1">Pilihan Jawaban</label>
                        @foreach($question->answers as $answer)
                        <div class="flex items-center gap-3 mb-2">
                            <input type="radio" name="correct_index" value="{{ $answer->order }}" 
                                   {{ $answer->is_correct ? 'checked' : '' }} required class="w-5 h-5 text-indigo-600">
                            <span class="font-bold text-sm">{{ chr(65 + $answer->order) }}.</span>
                            <input type="text" name="answers[{{ $answer->order }}][text]" value="{{ $answer->answer }}" required
                                   class="flex-1 px-4 py-2 border-2 border-gray-200 rounded-xl">
                        </div>
                        @endforeach
                    </div>
                    <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-xl font-bold hover:bg-indigo-700">
                        💾 Update Soal
                    </button>
                    <button type="button" onclick="toggleEditForm({{ $question->id }})" 
                            class="px-4 py-2 bg-gray-200 text-gray-700 rounded-xl font-bold hover:bg-gray-300">
                        Batal
                    </button>
                </form>
            </div>
        </div>
        @empty
        <div class="card p-12 text-center">
            <p class="text-6xl mb-4">📝</p>
            <p class="text-xl font-bold text-gray-400 mb-2">Belum ada soal</p>
            <p class="text-gray-400">Klik tombol "Tambah Soal" untuk membuat soal pertama</p>
        </div>
        @endforelse

    </div>
</div>

<script>
    function toggleAddForm() {
        document.getElementById('addQuestionForm').classList.toggle('hidden');
    }
    function toggleEditForm(id) {
        document.getElementById('editForm' + id).classList.toggle('hidden');
    }
</script>
</x-app-layout>