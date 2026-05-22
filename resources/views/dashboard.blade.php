<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - QuizLaravel</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800,900&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Figtree', sans-serif; }
        body { background: #f1f5f9; }
        .card-hover:hover { transform: scale(1.05); box-shadow: 0 20px 40px rgba(0,0,0,0.2); }
    </style>
</head>
<body class="bg-gray-100 min-h-screen">
    
    {{-- TOP NAVIGATION BAR --}}
    <nav class="bg-white shadow-md border-b-4 border-indigo-500 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-6 py-3">
            <div class="flex justify-between items-center">
                
                {{-- Logo --}}
                <a href="/dashboard" class="flex items-center gap-3">
                    <span class="text-4xl">🎯</span>
                    <span class="font-black text-2xl bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">
                        QuizLaravel
                    </span>
                </a>

                {{-- Menu --}}
                <div class="flex items-center gap-4">
                    <a href="/dashboard" class="px-4 py-2 bg-indigo-600 text-white rounded-xl font-bold text-sm hover:bg-indigo-700 transition shadow-md">
                        🏠 Dashboard
                    </a>
                    
                    <a href="/products" class="px-4 py-2 text-gray-700 hover:bg-gray-100 rounded-xl font-bold text-sm transition">
                        🛍️ Produk
                    </a>

                    @auth
                        @if(auth()->user()->role === 'admin')
                            <a href="/admin" class="px-4 py-2 bg-gradient-to-r from-amber-500 to-orange-500 text-white rounded-xl font-bold text-sm hover:from-amber-600 hover:to-orange-600 transition shadow-md">
                                👑 Admin Panel
                            </a>
                        @endif
                    @endauth

                    {{-- User Info --}}
                    <div class="flex items-center gap-3 pl-4 border-l-2 border-gray-200">
                        <div class="w-10 h-10 rounded-full bg-gradient-to-r from-indigo-600 to-purple-600 flex items-center justify-center text-white font-bold text-sm shadow-md">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>
                        <div class="hidden md:block">
                            <p class="font-bold text-gray-800 text-sm">{{ auth()->user()->name }}</p>
                            <p class="text-xs text-gray-500">{{ auth()->user()->role }}</p>
                        </div>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="px-3 py-2 bg-red-500 text-white rounded-xl font-bold text-xs hover:bg-red-600 transition shadow-md">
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
        
        {{-- HEADER BANNER --}}
        <div class="relative overflow-hidden bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-500 rounded-3xl p-10 mb-10 text-white shadow-2xl">
            <div class="absolute top-0 right-0 w-64 h-64 bg-white/10 rounded-full -mr-20 -mt-20"></div>
            <div class="absolute bottom-0 left-0 w-48 h-48 bg-white/10 rounded-full -ml-16 -mb-16"></div>
            
            <div class="relative z-10 flex items-center justify-between">
                <div>
                    <h1 class="text-5xl font-black mb-3 drop-shadow-lg">
                        Selamat Datang, {{ auth()->user()->name }}! 👋
                    </h1>
                    <p class="text-2xl text-white/90 font-semibold">
                        @if(auth()->user()->role === 'admin')
                            Panel Administrator - Kelola Quiz & Pantau Hasil Siswa
                        @else
                            Siap mengerjakan quiz dan menguji pengetahuan hari ini?
                        @endif
                    </p>
                </div>
                <div class="hidden lg:block text-8xl opacity-80">
                    @if(auth()->user()->role === 'admin')👑@else🎓@endif
                </div>
            </div>
        </div>

        {{-- STATISTICS CARDS --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
            
            {{-- Card 1: Total Quiz --}}
            <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl p-8 text-white shadow-xl card-hover transition-all duration-300 cursor-pointer">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-blue-100 text-sm font-bold uppercase tracking-wider mb-2">Total Quiz</p>
                        <p class="text-5xl font-black">{{ \App\Models\Quiz::count() }}</p>
                        <p class="text-blue-100 text-sm mt-2">Quiz Tersedia</p>
                    </div>
                    <div class="text-6xl opacity-60">📝</div>
                </div>
            </div>

            {{-- Card 2: Quiz Selesai --}}
            <div class="bg-gradient-to-br from-emerald-500 to-emerald-600 rounded-2xl p-8 text-white shadow-xl card-hover transition-all duration-300 cursor-pointer">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-emerald-100 text-sm font-bold uppercase tracking-wider mb-2">Quiz Selesai</p>
                        <p class="text-5xl font-black">{{ \App\Models\QuizResult::where('user_id', auth()->id())->count() }}</p>
                        <p class="text-emerald-100 text-sm mt-2">Kali Mengerjakan</p>
                    </div>
                    <div class="text-6xl opacity-60">✅</div>
                </div>
            </div>

            {{-- Card 3: Rata-rata Nilai --}}
            <div class="bg-gradient-to-br from-amber-500 to-amber-600 rounded-2xl p-8 text-white shadow-xl card-hover transition-all duration-300 cursor-pointer">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-amber-100 text-sm font-bold uppercase tracking-wider mb-2">Rata-rata Nilai</p>
                        <p class="text-5xl font-black">{{ round(\App\Models\QuizResult::where('user_id', auth()->id())->avg('score') ?? 0) }}%</p>
                        <p class="text-amber-100 text-sm mt-2">Performamu</p>
                    </div>
                    <div class="text-6xl opacity-60">⭐</div>
                </div>
            </div>
        </div>

        {{-- ACTION CARDS --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-10">
            
            @if(auth()->user()->role === 'admin')
                {{-- ADMIN CARDS --}}
                <a href="/admin/quizzes" class="group bg-gradient-to-br from-indigo-500 to-purple-600 rounded-3xl p-10 text-white shadow-xl card-hover transition-all duration-300 block">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-white/10 rounded-full -mr-10 -mt-10"></div>
                    <span class="text-6xl block mb-6">📚</span>
                    <h3 class="text-3xl font-black mb-3">Kelola Quiz</h3>
                    <p class="text-xl text-white/80 mb-6">Buat, edit, dan atur soal quiz dengan mudah</p>
                    <span class="inline-flex items-center gap-2 px-6 py-3 bg-white/20 rounded-xl font-bold group-hover:bg-white/30 transition">
                        Buka Sekarang <span class="text-2xl">→</span>
                    </span>
                </a>

                <a href="/admin/categories" class="group bg-gradient-to-br from-rose-500 to-pink-600 rounded-3xl p-10 text-white shadow-xl card-hover transition-all duration-300 block">
                    <span class="text-6xl block mb-6">📂</span>
                    <h3 class="text-3xl font-black mb-3">Kategori</h3>
                    <p class="text-xl text-white/80 mb-6">Atur kategori untuk mengelompokkan quiz</p>
                    <span class="inline-flex items-center gap-2 px-6 py-3 bg-white/20 rounded-xl font-bold group-hover:bg-white/30 transition">
                        Kelola Kategori <span class="text-2xl">→</span>
                    </span>
                </a>

                <a href="/admin/quizzes" class="group bg-gradient-to-br from-emerald-500 to-teal-600 rounded-3xl p-10 text-white shadow-xl card-hover transition-all duration-300 block">
                    <span class="text-6xl block mb-6">📊</span>
                    <h3 class="text-3xl font-black mb-3">Hasil Siswa</h3>
                    <p class="text-xl text-white/80 mb-6">Pantau nilai dan progress belajar siswa</p>
                    <span class="inline-flex items-center gap-2 px-6 py-3 bg-white/20 rounded-xl font-bold group-hover:bg-white/30 transition">
                        Lihat Hasil <span class="text-2xl">→</span>
                    </span>
                </a>

                <a href="/products" class="group bg-gradient-to-br from-cyan-500 to-blue-600 rounded-3xl p-10 text-white shadow-xl card-hover transition-all duration-300 block">
                    <span class="text-6xl block mb-6">🛍️</span>
                    <h3 class="text-3xl font-black mb-3">Produk</h3>
                    <p class="text-xl text-white/80 mb-6">Lihat dan kelola daftar produk</p>
                    <span class="inline-flex items-center gap-2 px-6 py-3 bg-white/20 rounded-xl font-bold group-hover:bg-white/30 transition">
                        Buka Produk <span class="text-2xl">→</span>
                    </span>
                </a>
            @else
                {{-- STUDENT CARDS --}}
                <a href="/products" class="group bg-gradient-to-br from-indigo-500 to-purple-600 rounded-3xl p-10 text-white shadow-xl card-hover transition-all duration-300 block">
                    <span class="text-6xl block mb-6">🚀</span>
                    <h3 class="text-3xl font-black mb-3">Mulai Quiz</h3>
                    <p class="text-xl text-white/80 mb-6">Kerjakan quiz seru dan uji pengetahuanmu sekarang!</p>
                    <span class="inline-flex items-center gap-2 px-6 py-3 bg-white/20 rounded-xl font-bold group-hover:bg-white/30 transition">
                        Kerjakan Sekarang <span class="text-2xl">→</span>
                    </span>
                </a>

                {{-- RIWAYAT QUIZ --}}
                <div class="bg-white rounded-3xl p-10 shadow-xl border-2 border-gray-200">
                    <h3 class="text-3xl font-black text-gray-800 mb-8 flex items-center gap-3">
                        <span>📊</span> Riwayat Quiz Kamu
                    </h3>
                    
                    @php
                        $recentResults = \App\Models\QuizResult::with('quiz')
                            ->where('user_id', auth()->id())
                            ->latest()
                            ->take(5)
                            ->get();
                    @endphp

                    @if($recentResults->count() > 0)
                        <div class="space-y-4">
                            @foreach($recentResults as $result)
                            <div class="flex items-center justify-between p-5 bg-gradient-to-r from-gray-50 to-gray-100 rounded-2xl hover:shadow-md transition">
                                <div class="flex items-center gap-4">
                                    <div class="w-14 h-14 rounded-2xl flex items-center justify-center text-3xl
                                        {{ $result->is_passed ? 'bg-emerald-100' : 'bg-red-100' }}">
                                        {{ $result->is_passed ? '🎉' : '💪' }}
                                    </div>
                                    <div>
                                        <p class="font-bold text-gray-800 text-lg">{{ $result->quiz->title }}</p>
                                        <p class="text-sm text-gray-500">{{ $result->created_at->diffForHumans() }}</p>
                                        <p class="text-xs text-gray-400 mt-1">
                                            {{ $result->correct_answers }}/{{ $result->total_questions }} benar
                                        </p>
                                    </div>
                                </div>
                                <span class="px-5 py-3 rounded-2xl text-2xl font-black
                                    {{ $result->score >= 80 ? 'bg-emerald-100 text-emerald-700' : 
                                       ($result->score >= 60 ? 'bg-amber-100 text-amber-700' : 'bg-red-100 text-red-700') }}">
                                    {{ $result->score }}%
                                </span>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-12">
                            <span class="text-7xl block mb-4">📝</span>
                            <p class="text-gray-500 font-bold text-xl">Belum ada riwayat</p>
                            <p class="text-gray-400 mt-2">Yuk mulai kerjakan quiz sekarang!</p>
                        </div>
                    @endif
                </div>
            @endif
        </div>

        {{-- AVAILABLE QUIZZES (Student Only) --}}
        @if(auth()->user()->role !== 'admin')
        <div class="bg-white rounded-3xl p-10 shadow-xl border-2 border-gray-200">
            <h3 class="text-3xl font-black text-gray-800 mb-8 flex items-center gap-3">
                <span>📚</span> Quiz Tersedia Untukmu
            </h3>
            
            @php
                $quizzes = \App\Models\Quiz::where('is_active', true)
                    ->with(['category', 'questions'])
                    ->latest()
                    ->take(6)
                    ->get();
            @endphp

            @if($quizzes->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach($quizzes as $quiz)
                <a href="/quizzes/{{ $quiz->id }}" 
                   class="group bg-gradient-to-br from-gray-50 to-gray-100 rounded-2xl p-6 hover:shadow-lg transition-all duration-300 hover:scale-105 border-2 border-gray-200 hover:border-indigo-300">
                    <div class="flex gap-2 mb-4">
                        <span class="px-3 py-1.5 bg-indigo-100 text-indigo-700 rounded-xl text-xs font-bold">
                            📂 {{ $quiz->category->name ?? 'Umum' }}
                        </span>
                        <span class="px-3 py-1.5 rounded-xl text-xs font-bold
                            {{ $quiz->difficulty === 'easy' ? 'bg-green-100 text-green-700' : 
                               ($quiz->difficulty === 'medium' ? 'bg-amber-100 text-amber-700' : 'bg-red-100 text-red-700') }}">
                            {{ $quiz->difficulty === 'easy' ? '✅ Mudah' : ($quiz->difficulty === 'medium' ? '⚡ Sedang' : '🔥 Sulit') }}
                        </span>
                    </div>
                    <h4 class="font-bold text-gray-800 text-lg mb-4 group-hover:text-indigo-600 transition">{{ $quiz->title }}</h4>
                    <div class="flex justify-between items-center text-sm text-gray-500 border-t pt-4">
                        <span>📝 {{ $quiz->questions->count() }} Soal</span>
                        <span>⏱️ {{ $quiz->duration }} Menit</span>
                    </div>
                </a>
                @endforeach
            </div>
            @else
            <div class="text-center py-12">
                <span class="text-7xl block mb-4">📚</span>
                <p class="text-gray-500 font-bold text-xl">Belum ada quiz tersedia</p>
                <p class="text-gray-400 mt-2">Quiz akan muncul di sini jika sudah ada</p>
            </div>
            @endif
        </div>
        @endif

    </div>

</body>
</html>