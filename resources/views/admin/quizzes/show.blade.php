<x-app-layout>
<div class="py-6">
    <div class="max-w-5xl mx-auto px-4">
        
        {{-- HEADER --}}
        <div class="flex justify-between items-center mb-6">
            <div>
                <a href="{{ route('admin.quizzes.index') }}" class="text-indigo-600 hover:text-indigo-800 text-sm font-semibold">
                    ← Kembali ke Daftar Quiz
                </a>
                <h1 class="text-3xl font-extrabold text-gray-800 mt-2">{{ $quiz->title }}</h1>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('admin.quizzes.questions', $quiz->id) }}" 
                   class="px-4 py-2 bg-indigo-600 text-white rounded-xl font-bold hover:bg-indigo-700">
                    ✏️ Kelola Soal
                </a>
                <a href="{{ route('admin.quizzes.results', $quiz->id) }}" 
                   class="px-4 py-2 bg-emerald-600 text-white rounded-xl font-bold hover:bg-emerald-700">
                    📊 Lihat Hasil
                </a>
            </div>
        </div>

        {{-- INFO QUIZ --}}
        <div class="card p-6 mb-6">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <div class="text-center p-3 bg-indigo-50 rounded-xl">
                    <p class="text-xs text-gray-500 font-semibold">KATEGORI</p>
                    <p class="text-lg font-bold text-indigo-600">{{ $quiz->category->name ?? '-' }}</p>
                </div>
                <div class="text-center p-3 bg-amber-50 rounded-xl">
                    <p class="text-xs text-gray-500 font-semibold">DURASI</p>
                    <p class="text-lg font-bold text-amber-600">{{ $quiz->duration }} Menit</p>
                </div>
                <div class="text-center p-3 bg-rose-50 rounded-xl">
                    <p class="text-xs text-gray-500 font-semibold">KESULITAN</p>
                    <p class="text-lg font-bold text-rose-600">{{ ucfirst($quiz->difficulty) }}</p>
                </div>
                <div class="text-center p-3 bg-emerald-50 rounded-xl">
                    <p class="text-xs text-gray-500 font-semibold">NILAI LULUS</p>
                    <p class="text-lg font-bold text-emerald-600">{{ $quiz->pass_score }}%</p>
                </div>
            </div>
            
            @if($quiz->description)
                <div class="mt-4 p-4 bg-gray-50 rounded-xl">
                    <p class="text-sm text-gray-600">{{ $quiz->description }}</p>
                </div>
            @endif
            
            <div class="mt-4 flex gap-4">
                <span class="px-3 py-1 rounded-full text-xs font-bold 
                    {{ $quiz->is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                    {{ $quiz->is_active ? '✅ AKTIF' : '❌ NONAKTIF' }}
                </span>
                <span class="px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-xs font-bold">
                    📝 {{ $quiz->questions->count() }} Soal
                </span>
                <span class="px-3 py-1 bg-purple-100 text-purple-700 rounded-full text-xs font-bold">
                    👥 {{ $quiz->results->count() }} Peserta
                </span>
            </div>
        </div>

        {{-- DAFTAR SOAL --}}
        <div class="card p-6">
            <h2 class="text-xl font-bold text-gray-800 mb-4">📝 Daftar Soal</h2>
            
            @forelse($quiz->questions as $index => $question)
                <div class="border rounded-xl p-4 mb-3 {{ $loop->last ? '' : 'border-b' }}">
                    <div class="flex justify-between items-start">
                        <div class="flex-1">
                            <h3 class="font-bold text-gray-700">
                                Soal {{ $index + 1 }}: {{ $question->question }}
                            </h3>
                            <div class="mt-2 space-y-1">
                                @foreach($question->answers as $answer)
                                    <div class="flex items-center gap-2 p-2 rounded-lg {{ $answer->is_correct ? 'bg-green-50 border border-green-200' : 'bg-gray-50' }}">
                                        <span class="font-semibold text-sm">
                                            {{ chr(65 + $answer->order) }}.
                                        </span>
                                        <span class="text-sm">{{ $answer->answer }}</span>
                                        @if($answer->is_correct)
                                            <span class="ml-auto text-xs bg-green-500 text-white px-2 py-0.5 rounded-full">✅ Benar</span>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-center py-8 text-gray-400">
                    <p class="text-5xl mb-3">📭</p>
                    <p class="font-semibold">Belum ada soal</p>
                    <a href="{{ route('admin.quizzes.questions', $quiz->id) }}" class="text-indigo-600 hover:underline text-sm">
                        Tambah soal sekarang →
                    </a>
                </div>
            @endforelse
        </div>

    </div>
</div>
</x-app-layout>