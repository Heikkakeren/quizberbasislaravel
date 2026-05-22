<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>QuizLaravel - Platform Quiz Online</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800,900&display=swap" rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: 'Figtree', sans-serif;
        }
        .gradient-text {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
    </style>
</head>
<body class="antialiased bg-gray-50">
    
    {{-- NAVIGATION --}}
    <nav class="bg-white border-b border-gray-200">
        <div class="max-w-6xl mx-auto px-4 py-4 flex justify-between items-center">
            <div class="flex items-center gap-2">
                <span class="text-3xl">📚</span>
                <span class="text-2xl font-black text-gray-800">Quiz<span class="text-indigo-600">Laravel</span></span>
            </div>
            <div class="flex gap-3">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" 
                           class="px-6 py-2 bg-indigo-600 text-white rounded-xl font-bold hover:bg-indigo-700 transition shadow-md">
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" 
                           class="px-6 py-2 border-2 border-indigo-600 text-indigo-600 rounded-xl font-bold hover:bg-indigo-50 transition">
                            Login
                        </a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" 
                               class="px-6 py-2 bg-indigo-600 text-white rounded-xl font-bold hover:bg-indigo-700 transition shadow-md">
                                Daftar
                            </a>
                        @endif
                    @endauth
                @endif
            </div>
        </div>
    </nav>

    {{-- HERO SECTION --}}
    <div class="relative overflow-hidden">
        <div class="max-w-6xl mx-auto px-4 py-20">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                
                {{-- LEFT CONTENT --}}
                <div>
                    <div class="inline-block px-4 py-2 bg-indigo-100 text-indigo-700 rounded-full text-sm font-bold mb-6">
                        🚀 Platform Quiz Online Terbaik
                    </div>
                    <h1 class="text-5xl lg:text-6xl font-black text-gray-900 mb-6 leading-tight">
                        Uji Pengetahuanmu dengan
                        <span class="gradient-text">Quiz Interaktif</span>
                    </h1>
                    <p class="text-xl text-gray-600 mb-8 leading-relaxed">
                        Platform quiz online yang membantu guru membuat soal dengan mudah 
                        dan siswa mengerjakan quiz dengan menyenangkan.
                    </p>
                    <div class="flex gap-4">
                        @auth
                            <a href="{{ url('/dashboard') }}" 
                               class="px-8 py-4 bg-indigo-600 text-white rounded-2xl font-bold text-lg hover:bg-indigo-700 transition shadow-lg hover:shadow-xl transform hover:scale-105">
                                Mulai Sekarang →
                            </a>
                        @else
                            <a href="{{ route('register') }}" 
                               class="px-8 py-4 bg-indigo-600 text-white rounded-2xl font-bold text-lg hover:bg-indigo-700 transition shadow-lg hover:shadow-xl transform hover:scale-105">
                                Daftar Gratis →
                            </a>
                            <a href="{{ route('login') }}" 
                               class="px-8 py-4 border-2 border-gray-300 text-gray-700 rounded-2xl font-bold text-lg hover:bg-gray-50 transition">
                                Login
                            </a>
                        @endauth
                    </div>
                    
                    {{-- STATS --}}
                    <div class="flex gap-8 mt-8 pt-8 border-t border-gray-200">
                        <div>
                            <p class="text-3xl font-black text-gray-800">{{ \App\Models\Quiz::count() }}+</p>
                            <p class="text-gray-500 text-sm font-semibold">Quiz Tersedia</p>
                        </div>
                        <div>
                            <p class="text-3xl font-black text-gray-800">{{ \App\Models\User::count() }}+</p>
                            <p class="text-gray-500 text-sm font-semibold">Pengguna</p>
                        </div>
                        <div>
                            <p class="text-3xl font-black text-gray-800">{{ \App\Models\Category::count() }}+</p>
                            <p class="text-gray-500 text-sm font-semibold">Kategori</p>
                        </div>
                    </div>
                </div>

                {{-- RIGHT ILLUSTRATION --}}
                <div class="hidden lg:block">
                    <div class="bg-gradient-to-br from-indigo-500 to-purple-600 rounded-3xl p-8 shadow-2xl">
                        <div class="bg-white/10 backdrop-blur rounded-2xl p-6 mb-4">
                            <div class="flex items-center gap-3 mb-4">
                                <div class="w-10 h-10 bg-white/20 rounded-full"></div>
                                <div>
                                    <div class="h-3 bg-white/20 rounded w-32 mb-2"></div>
                                    <div class="h-2 bg-white/10 rounded w-24"></div>
                                </div>
                            </div>
                            <div class="space-y-2">
                                <div class="h-4 bg-white/10 rounded w-full"></div>
                                <div class="h-4 bg-white/10 rounded w-3/4"></div>
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div class="bg-white/10 backdrop-blur rounded-2xl p-4 text-center">
                                <span class="text-3xl">📝</span>
                                <p class="text-white font-bold mt-2">Buat Quiz</p>
                            </div>
                            <div class="bg-white/10 backdrop-blur rounded-2xl p-4 text-center">
                                <span class="text-3xl">🎯</span>
                                <p class="text-white font-bold mt-2">Kerjakan</p>
                            </div>
                            <div class="bg-white/10 backdrop-blur rounded-2xl p-4 text-center">
                                <span class="text-3xl">📊</span>
                                <p class="text-white font-bold mt-2">Lihat Hasil</p>
                            </div>
                            <div class="bg-white/10 backdrop-blur rounded-2xl p-4 text-center">
                                <span class="text-3xl">🏆</span>
                                <p class="text-white font-bold mt-2">Ranking</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- FEATURES SECTION --}}
    <div class="bg-white py-16">
        <div class="max-w-6xl mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-4xl font-black text-gray-800 mb-4">Fitur Unggulan</h2>
                <p class="text-gray-600 text-lg">Semua yang Anda butuhkan untuk belajar dan mengajar</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="text-center p-8 bg-gray-50 rounded-3xl hover:shadow-lg transition">
                    <div class="text-5xl mb-4">👨‍🏫</div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Untuk Guru</h3>
                    <p class="text-gray-600">Buat quiz dengan mudah, atur waktu, lihat hasil siswa secara detail</p>
                </div>
                
                <div class="text-center p-8 bg-gray-50 rounded-3xl hover:shadow-lg transition">
                    <div class="text-5xl mb-4">👨‍🎓</div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Untuk Siswa</h3>
                    <p class="text-gray-600">Kerjakan quiz kapan saja, lihat skor langsung, dan tingkatkan nilai</p>
                </div>
                
                <div class="text-center p-8 bg-gray-50 rounded-3xl hover:shadow-lg transition">
                    <div class="text-5xl mb-4">📱</div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Responsive</h3>
                    <p class="text-gray-600">Akses dari mana saja, di laptop, tablet, atau smartphone</p>
                </div>
            </div>
        </div>
    </div>

    {{-- FOOTER --}}
    <footer class="bg-gray-900 text-white py-8">
        <div class="max-w-6xl mx-auto px-4 text-center">
            <p class="text-gray-400">&copy; {{ date('Y') }} QuizLaravel. All rights reserved.</p>
        </div>
    </footer>

</body>
</html>