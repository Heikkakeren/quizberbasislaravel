<x-app-layout>
<div class="min-h-screen flex items-center justify-center p-10 bg-gradient-to-br from-blue-600 via-purple-600 to-pink-500">

<div class="w-full max-w-2xl bg-white rounded-3xl shadow-2xl p-10">

    <h1 class="text-4xl font-extrabold text-center mb-10 text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-purple-600">
        ✏️ Edit Quiz
    </h1>

    <form method="POST" enctype="multipart/form-data" action="{{ route('admin.quizzes.update', $quiz->id) }}" class="space-y-6">
        @csrf
        @method('PUT')

        {{-- JUDUL QUIZ --}}
        <div>
            <label class="block text-sm font-bold text-gray-700 mb-2">📝 Judul Quiz</label>
            <input type="text" name="title" value="{{ $quiz->title }}" required
                   class="w-full p-4 border-2 border-blue-200 rounded-xl
                          focus:ring-4 focus:ring-blue-300 focus:border-blue-300 outline-none transition"
                   placeholder="Contoh: Quiz Matematika Dasar">
            @error('title')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- DESKRIPSI --}}
        <div>
            <label class="block text-sm font-bold text-gray-700 mb-2">📄 Deskripsi Quiz</label>
            <textarea name="description" rows="4"
                      class="w-full p-4 border-2 border-blue-200 rounded-xl
                             focus:ring-4 focus:ring-blue-300 focus:border-blue-300 outline-none transition"
                      placeholder="Jelaskan tujuan dan materi quiz...">{{ $quiz->description }}</textarea>
            @error('description')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- GAMBAR --}}
        <div>
            <label class="block text-sm font-bold text-gray-700 mb-2">🖼️ Gambar Sampul</label>
            @if($quiz->image)
                <div class="mb-3 flex items-center gap-3">
                    <img src="{{ asset('storage/' . $quiz->image) }}" alt="{{ $quiz->title }}" 
                         class="h-20 w-20 object-cover rounded-lg shadow">
                    <span class="text-sm text-gray-600">Gambar saat ini</span>
                </div>
            @endif
            <input type="file" name="image" accept="image/*"
                   class="w-full p-3 border-2 border-blue-200 rounded-xl bg-white cursor-pointer
                          focus:ring-4 focus:ring-blue-300 focus:border-blue-300 outline-none transition">
            @error('image')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- GRID 2 KOLOM --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            {{-- KATEGORI --}}
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">📂 Kategori</label>
                <select name="category_id" required
                        class="w-full p-4 border-2 border-blue-200 rounded-xl
                               focus:ring-4 focus:ring-blue-300 focus:border-blue-300 outline-none transition">
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" 
                                {{ $quiz->category_id == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- TINGKAT KESULITAN --}}
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">⭐ Tingkat Kesulitan</label>
                <select name="difficulty" required
                        class="w-full p-4 border-2 border-blue-200 rounded-xl
                               focus:ring-4 focus:ring-blue-300 focus:border-blue-300 outline-none transition">
                    <option value="easy" {{ $quiz->difficulty == 'easy' ? 'selected' : '' }}>🟢 Mudah</option>
                    <option value="medium" {{ $quiz->difficulty == 'medium' ? 'selected' : '' }}>🟡 Sedang</option>
                    <option value="hard" {{ $quiz->difficulty == 'hard' ? 'selected' : '' }}>🔴 Sulit</option>
                </select>
                @error('difficulty')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- DURASI --}}
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">⏱️ Durasi (menit)</label>
                <input type="number" name="duration" value="{{ $quiz->duration }}" required min="1"
                       class="w-full p-4 border-2 border-blue-200 rounded-xl
                              focus:ring-4 focus:ring-blue-300 focus:border-blue-300 outline-none transition">
                @error('duration')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- SKOR KELULUSAN --}}
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">✅ Skor Kelulusan (%)</label>
                <input type="number" name="pass_score" value="{{ $quiz->pass_score }}" required min="0" max="100"
                       class="w-full p-4 border-2 border-blue-200 rounded-xl
                              focus:ring-4 focus:ring-blue-300 focus:border-blue-300 outline-none transition">
                @error('pass_score')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

        </div>

        {{-- STATUS AKTIF --}}
        <div class="flex items-center gap-3 p-4 bg-blue-50 rounded-xl border-2 border-blue-200">
            <input type="checkbox" name="is_active" id="is_active" value="1" 
                   {{ $quiz->is_active ? 'checked' : '' }}
                   class="w-5 h-5 text-blue-600 rounded focus:ring-4 focus:ring-blue-300 cursor-pointer">
            <label for="is_active" class="text-sm font-bold text-gray-700 cursor-pointer">
                🔓 Aktifkan Quiz (Bisa diikuti user)
            </label>
        </div>

        {{-- TOMBOL AKSI --}}
        <div class="flex gap-4 pt-6">
            <a href="{{ route('admin.quizzes.index') }}"
               class="flex-1 py-4 text-center text-lg font-bold text-gray-700 rounded-xl
                      bg-gray-100 hover:bg-gray-200 transition shadow-md">
                ❌ Batal
            </a>

            <button type="submit"
                    class="flex-1 py-4 text-lg font-bold text-white rounded-xl shadow-xl
                           bg-gradient-to-r from-blue-500 to-purple-600
                           hover:from-blue-600 hover:to-purple-700
                           transition transform hover:scale-105">
                💾 Perbarui Quiz
            </button>
        </div>

    </form>

</div>
</div>
</x-app-layout>
