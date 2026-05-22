<x-app-layout>
<div class="py-6">
    <div class="max-w-5xl mx-auto px-4">
        
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-extrabold text-gray-800">📚 Daftar Quiz</h1>
            <a href="{{ route('admin.quizzes.create') }}" 
               class="px-4 py-2 bg-indigo-600 text-white rounded-xl font-bold hover:bg-indigo-700">
                ➕ Buat Quiz
            </a>
        </div>

        @if(session('success'))
            <div class="mb-4 p-4 bg-green-50 border border-green-200 text-green-700 rounded-xl">
                {{ session('success') }}
            </div>
        @endif

        <div class="grid gap-4">
            @forelse($quizzes as $quiz)
            <div class="card p-6 flex justify-between items-center">
                <div class="flex-1">
                    <div class="flex items-center gap-3 mb-2">
                        <h3 class="text-lg font-bold text-gray-800">{{ $quiz->title }}</h3>
                        <span class="px-2 py-1 rounded-full text-xs font-bold 
                            {{ $quiz->is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                            {{ $quiz->is_active ? 'AKTIF' : 'NONAKTIF' }}
                        </span>
                    </div>
                    <div class="flex gap-3 text-sm text-gray-500">
                        <span>📂 {{ $quiz->category->name ?? '-' }}</span>
                        <span>📝 {{ $quiz->questions->count() }} Soal</span>
                        <span>⏱️ {{ $quiz->duration }} Menit</span>
                        <span>🎯 {{ ucfirst($quiz->difficulty) }}</span>
                    </div>
                </div>
                <div class="flex gap-2">
                    <a href="{{ route('admin.quizzes.show', $quiz->id) }}" 
                       class="px-3 py-2 bg-indigo-100 text-indigo-700 rounded-lg text-sm font-bold hover:bg-indigo-200">
                        👁️ Detail
                    </a>
                    <a href="{{ route('admin.quizzes.edit', $quiz->id) }}" 
                       class="px-3 py-2 bg-amber-100 text-amber-700 rounded-lg text-sm font-bold hover:bg-amber-200">
                        ✏️ Edit
                    </a>
                    <form action="{{ route('admin.quizzes.destroy', $quiz->id) }}" method="POST"
                          onsubmit="return confirm('Yakin hapus quiz ini?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="px-3 py-2 bg-red-100 text-red-700 rounded-lg text-sm font-bold hover:bg-red-200">
                            🗑️ Hapus
                        </button>
                    </form>
                </div>
            </div>
            @empty
            <div class="card p-12 text-center">
                <p class="text-6xl mb-4">📚</p>
                <p class="text-xl font-bold text-gray-400">Belum ada quiz</p>
                <a href="{{ route('admin.quizzes.create') }}" class="text-indigo-600 hover:underline text-sm">
                    Buat quiz pertama →
                </a>
            </div>
            @endforelse
        </div>

    </div>
</div>
</x-app-layout>