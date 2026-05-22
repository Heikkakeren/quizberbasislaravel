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
            <h1 class="text-3xl font-extrabold text-white drop-shadow-lg">QuizLaravel</h1>
            <p class="text-white/70 mt-2">Masuk untuk mengerjakan quiz!</p>
        </div>

        <div class="bg-white rounded-3xl shadow-2xl p-8">

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                <div>
                    <label for="email" class="block text-sm font-bold text-gray-700 mb-2">📧 Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                           class="w-full px-4 py-3.5 border-2 border-gray-200 rounded-xl focus:ring-4 focus:ring-indigo-200 focus:border-indigo-400 outline-none transition text-gray-800"
                           placeholder="nama@email.com">
                    @error('email')
                        <p class="text-red-500 text-sm mt-1.5 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-bold text-gray-700 mb-2">🔒 Password</label>
                    <input id="password" type="password" name="password" required autocomplete="current-password"
                           class="w-full px-4 py-3.5 border-2 border-gray-200 rounded-xl focus:ring-4 focus:ring-indigo-200 focus:border-indigo-400 outline-none transition text-gray-800"
                           placeholder="••••••••">
                    @error('password')
                        <p class="text-red-500 text-sm mt-1.5 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center justify-between">
                    <label for="remember_me" class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="remember" id="remember_me"
                               class="w-4 h-4 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500">
                        <span class="text-sm text-gray-600 font-medium">Ingat saya</span>
                    </label>

                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="text-sm text-indigo-600 hover:text-indigo-700 font-semibold">
                            Lupa password?
                        </a>
                    @endif
                </div>

                <button type="submit"
                        class="w-full py-3.5 text-white font-bold rounded-xl
                               bg-gradient-to-r from-indigo-500 to-purple-600
                               hover:from-indigo-600 hover:to-purple-700
                               shadow-lg hover:shadow-xl transition transform hover:scale-[1.02] text-lg">
                    Masuk →
                </button>
            </form>

            @if (Route::has('register'))
                <div class="mt-6 text-center">
                    <p class="text-gray-600">
                        Belum punya akun?
                        <a href="{{ route('register') }}" class="text-indigo-600 hover:text-indigo-700 font-bold">
                            Daftar Gratis
                        </a>
                    </p>
                </div>
            @endif

        </div>
    </div>
</div>
</x-guest-layout>
