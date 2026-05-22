<x-app-layout>

    <div class="text-center">

        {{-- badge --}}
        <span class="bg-purple-100 text-purple-700 px-4 py-1 rounded-full font-bold text-sm">
            {{ $product->category->name ?? 'Quiz Mode' }}
        </span>

        <h1 class="text-4xl font-extrabold text-purple-700 mt-4">
            {{ $product->name }}
        </h1>

        <p class="mt-4 text-gray-600 max-w-xl mx-auto">
            Quiz ini akan menguji kemampuanmu. Jawab cepat, kumpulkan skor, dan jadilah juara!
        </p>

        <div class="mt-8 text-3xl font-extrabold text-purple-600">
            Rp {{ number_format($product->price) }}
        </div>

        <div class="mt-10 flex justify-center gap-4">

            <a href="{{ route('products.index') }}"
               class="bg-gray-200 hover:bg-gray-300 px-6 py-3 rounded-full font-bold transition">
                Kembali
            </a>

            <button class="bg-gradient-to-r from-purple-500 to-pink-500 text-white px-8 py-3 rounded-full font-bold shadow-lg hover:shadow-purple-300 transition active:scale-95">
                Main Sekarang 🎮
            </button>

        </div>

    </div>

</x-app-layout>
