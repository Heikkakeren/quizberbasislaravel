<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - QuizLaravel</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800,900&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Figtree', sans-serif; }
        body { background: #f1f5f9; }
    </style>
</head>
<body class="bg-gray-100 min-h-screen">
    
    {{-- TOP NAVIGATION --}}
    <nav class="bg-white shadow-md border-b-4 border-indigo-500 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-6 py-3">
            <div class="flex justify-between items-center">
                
                <a href="/dashboard" class="flex items-center gap-3">
                    <span class="text-4xl">🎯</span>
                    <span class="font-black text-2xl bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">
                        QuizLaravel
                    </span>
                    <span class="px-3 py-1 bg-amber-100 text-amber-700 rounded-lg text-xs font-bold">ADMIN</span>
                </a>

                <div class="flex items-center gap-4">
                    <a href="/dashboard" class="px-4 py-2 text-gray-700 hover:bg-gray-100 rounded-xl font-bold text-sm transition">
                        🏠 Dashboard
                    </a>
                    <a href="/admin/quizzes" class="px-4 py-2 bg-indigo-600 text-white rounded-xl font-bold text-sm hover:bg-indigo-700 transition shadow-md">
                        📚 Kelola Quiz
                    </a>
                    <a href="/admin/categories" class="px-4 py-2 bg-rose-600 text-white rounded-xl font-bold text-sm hover:bg-rose-700 transition shadow-md">
                        📂 Kategori
                    </a>

                    <div class="flex items-center gap-3 pl-4 border-l-2 border-gray-200">
                        <div class="w-10 h-10 rounded-full bg-gradient-to-r from-amber-500 to-orange-500 flex items-center justify-center text-white font-bold shadow-md">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>
                        <span class="font-bold text-gray-800 text-sm">{{ auth()->user()->name }}</span>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="px-3 py-2 bg-red-500 text-white rounded-xl font-bold text-xs hover:bg-red-600 transition shadow-md">
                                🚪 Logout
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    {{-- MAIN CONTENT --}}
    <div class="max-w-7xl mx-auto px-6 py-8">
        
        {{-- HEADER --}}
        <div class="bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-500 rounded-3xl p-10 mb-8 text-white shadow-2xl">
            <h1 class="text-4xl font-black mb-2">👑 Admin Panel</h1>
            <p class="text-xl text-white/90">Kelola semua quiz, soal, kategori, dan pantau hasil siswa</p>
        </div>

        {{-- STATS --}}
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl p-6 text-white shadow-lg">
                <p class="text-blue-100 text-xs font-bold uppercase mb-2">Total Quiz</p>
                <p class="text-4xl font-black">{{ \App\Models\Quiz::count() }}</p>
            </div>
            <div class="bg-gradient-to-br from-emerald-500 to-emerald-600 rounded-2xl p-6 text-white shadow-lg">
                <p class="text-emerald-100 text-xs font-bold uppercase mb-2">Total Soal</p>
                <p class="text-4xl font-black">{{ \App\Models\Question::count() }}</p>
            </div>
            <div class="bg-gradient-to-br from-amber-500 to-amber-600 rounded-2xl p-6 text-white shadow-lg">
                <p class="text-amber-100 text-xs font-bold uppercase mb-2">Total Siswa</p>
                <p class="text-4xl font-black">{{ \App\Models\User::where('role', '!=', 'admin')->count() }}</p>
            </div>
            <div class="bg-gradient-to-br from-rose-500 to-pink-600 rounded-2xl p-6 text-white shadow-lg">
                <p class="text-rose-100 text-xs font-bold uppercase mb-2">Kategori</p>
                <p class="text-4xl font-black">{{ \App\Models\Category::count() }}</p>
            </div>
        </div>

        {{-- QUICK ACTIONS --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <a href="/admin/quizzes/create" class="bg-gradient-to-br from-indigo-500 to-purple-600 rounded-2xl p-8 text-white shadow-lg hover:shadow-xl transition transform hover:scale-105">
                <span class="text-4xl block mb-4">➕</span>
                <h3 class="text-xl font-black mb-2">Buat Quiz Baru</h3>
                <p class="text-white/80 text-sm">Tambahkan quiz dengan soal dan jawaban</p>
            </a>
            <a href="/admin/quizzes" class="bg-gradient-to-br from-emerald-500 to-teal-600 rounded-2xl p-8 text-white shadow-lg hover:shadow-xl transition transform hover:scale-105">
                <span class="text-4xl block mb-4">📊</span>
                <h3 class="text-xl font-black mb-2">Lihat Hasil</h3>
                <p class="text-white/80 text-sm">Pantau nilai dan progress siswa</p>
            </a>
            <a href="/admin/categories/create" class="bg-gradient-to-br from-rose-500 to-pink-600 rounded-2xl p-8 text-white shadow-lg hover:shadow-xl transition transform hover:scale-105">
                <span class="text-4xl block mb-4">📂</span>
                <h3 class="text-xl font-black mb-2">Tambah Kategori</h3>
                <p class="text-white/80 text-sm">Buat kategori baru untuk quiz</p>
            </a>
        </div>

        {{-- RECENT QUIZZES --}}
        <div class="bg-white rounded-3xl p-8 shadow-xl border-2 border-gray-200">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-2xl font-black text-gray-800">📋 Quiz Terbaru</h3>
                <a href="/admin/quizzes" class="px-4 py-2 bg-indigo-600 text-white rounded-xl font-bold text-sm hover:bg-indigo-700 transition">
                    Lihat Semua →
                </a>
            </div>

            @php
                $quizzes = \App\Models\Quiz::with(['category', 'questions', 'results'])
                    ->latest()
                    ->take(5)
                    ->get();
            @endphp

            @if($quizzes->count() > 0)
            <div class="space-y-4">
                @foreach($quizzes as $quiz)
                <div class="flex items-center justify-between p-5 bg-gradient-to-r from-gray-50 to-gray-100 rounded-2xl hover:shadow-md transition">
                    <div class="flex items-center gap-4 flex-1">
                        {{-- Quiz Image (KECIL) --}}
                        @if($quiz->image)
                            <img src="{{ asset('storage/' . $quiz->image) }}" 
                                 alt="{{ $quiz->title }}"
                                 class="w-16 h-16 rounded-xl object-cover flex-shrink-0">
                        @else
                            <div class="w-16 h-16 rounded-xl bg-gradient-to-r from-indigo-500 to-purple-600 flex items-center justify-center text-2xl flex-shrink-0">
                                📝
                            </div>
                        @endif
                        
                        <div class="flex-1">
                            <div class="flex items-center gap-2 mb-1">
                                <h4 class="font-bold text-gray-800 text-lg">{{ $quiz->title }}</h4>
                                @if($quiz->is_active)
                                    <span class="px-2 py-0.5 bg-green-100 text-green-700 rounded-full text-xs font-bold">AKTIF</span>
                                @else
                                    <span class="px-2 py-0.5 bg-red-100 text-red-700 rounded-full text-xs font-bold">NONAKTIF</span>
                                @endif
                            </div>
                            <div class="flex gap-3 text-sm text-gray-500">
                                <span>📂 {{ $quiz->category->name ?? 'Umum' }}</span>
                                <span>📝 {{ $quiz->questions->count() }} Soal</span>
                                <span>⏱️ {{ $quiz->duration }} Menit</span>
                                <span>👥 {{ $quiz->results->count() }} Peserta</span>
                                <span class="px-2 py-0.5 rounded-full text-xs font-bold
                                    {{ $quiz->difficulty === 'easy' ? 'bg-green-100 text-green-700' : 
                                       ($quiz->difficulty === 'medium' ? 'bg-amber-100 text-amber-700' : 'bg-red-100 text-red-700') }}">
                                    {{ ucfirst($quiz->difficulty) }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="flex gap-2 ml-4">
                        <a href="/admin/quizzes/{{ $quiz->id }}" 
                           class="px-3 py-2 bg-indigo-100 text-indigo-700 rounded-lg text-xs font-bold hover:bg-indigo-200 transition">
                            👁️ Detail
                        </a>
                        <a href="/admin/quizzes/{{ $quiz->id }}/edit" 
                           class="px-3 py-2 bg-amber-100 text-amber-700 rounded-lg text-xs font-bold hover:bg-amber-200 transition">
                            ✏️ Edit
                        </a>
                        <a href="/admin/quizzes/{{ $quiz->id }}/results" 
                           class="px-3 py-2 bg-emerald-100 text-emerald-700 rounded-lg text-xs font-bold hover:bg-emerald-200 transition">
                            📊 Hasil
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <div class="text-center py-12">
                <span class="text-6xl block mb-4">📚</span>
                <p class="text-gray-500 font-bold text-lg">Belum ada quiz</p>
                <p class="text-gray-400 text-sm mt-2">Buat quiz pertama Anda sekarang!</p>
                <a href="/admin/quizzes/create" class="inline-block mt-4 px-6 py-3 bg-indigo-600 text-white rounded-xl font-bold hover:bg-indigo-700 transition">
                    ➕ Buat Quiz Baru
                </a>
            </div>
            @endif
        </div>

    </div>
</body>
</html>