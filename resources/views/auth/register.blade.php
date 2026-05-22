<x-guest-layout>
<div class="min-h-screen flex items-center justify-center p-6 bg-gradient-to-br from-indigo-600 via-purple-600 to-pink-500">

    <div class="fixed inset-0 pointer-events-none overflow-hidden">
        <div class="absolute w-72 h-72 bg-white/5 rounded-full top-10 left-10 animate-pulse"></div>
        <div class="absolute w-96 h-96 bg-pink-500/10 rounded-full bottom-0 right-0 animate-pulse" style="animation-delay:1s"></div>
        <div class="absolute w-48 h-48 bg-yellow-400/10 rounded-full top-1/3 right-1/4 animate-pulse" style="animation-delay:2s"></div>
    </div>

    <div class="w-full max-w-md relative z-10">

        <div class="text-center mb-8">
            <div class="text-5xl mb-3">🎯</div>
            <h1 class="text-3xl font-extrabold text-white drop-shadow-lg">Daftar Akun</h1>
            <p class="text-white/70 mt-2">Buat akun dan mulai petualangan quizmu!</p>
        </div>

        <div class="bg-white rounded-3xl shadow-2xl p-8">

            <form method="POST" action="{{ route('register') }}" class="space-y-5">
                @csrf

                <div>
                    <label for="name" class="block text-sm font-bold text-gray-700 mb-2">👤 Nama Lengkap</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
                           class="w-full px-4 py-3.5 border-2 border-gray-200 rounded-xl focus:ring-4 focus:ring-indigo-200 focus:border-indigo-400 outline-none transition text-gray-800"
                           placeholder="Nama lengkap kamu">
                    @error('name')
                        <p class="text-red-500 text-sm mt-1.5 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="email" class="block text-sm font-bold text-gray-700 mb-2">📧 Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username"
                           class="w-full px-4 py-3.5 border-2 border-gray-200 rounded-xl focus:ring-4 focus:ring-indigo-200 focus:border-indigo-400 outline-none transition text-gray-800"
                           placeholder="nama@email.com">
                    @error('email')
                        <p class="text-red-500 text-sm mt-1.5 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-bold text-gray-700 mb-2">🔒 Password</label>
                    <input id="password" type="password" name="password" required autocomplete="new-password"
                           class="w-full px-4 py-3.5 border-2 border-gray-200 rounded-xl focus:ring-4 focus:ring-indigo-200 focus:border-indigo-400 outline-none transition text-gray-800"
                           placeholder="Minimal 8 karakter">
                    @error('password')
                        <p class="text-red-500 text-sm mt-1.5 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-bold text-gray-700 mb-2">🔐 Konfirmasi Password</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                           class="w-full px-4 py-3.5 border-2 border-gray-200 rounded-xl focus:ring-4 focus:ring-indigo-200 focus:border-indigo-400 outline-none transition text-gray-800"
                           placeholder="Ulangi password">
                </div>

                <button type="submit"
                        class="w-full py-3.5 text-white font-bold rounded-xl
                               bg-gradient-to-r from-indigo-500 to-purple-600
                               hover:from-indigo-600 hover:to-purple-700
                               shadow-lg hover:shadow-xl transition transform hover:scale-[1.02] text-lg">
                    🚀 Daftar Sekarang
                </button>
            </form>

            <div class="mt-6 text-center">
                <p class="text-gray-600">
                    Sudah punya akun?
                    <a href="{{ route('login') }}" class="text-indigo-600 hover:text-indigo-700 font-bold">
                        Masuk
                    </a>
                </p>
            </div>

        </div>
    </div>
</div>
</x-guest-layout>
