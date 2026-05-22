<x-app-layout>

    <h1 class="text-3xl font-extrabold text-purple-700 mb-8">
        🎮 Pilih Quiz Kamu
    </h1>

    <div class="grid md:grid-cols-3 gap-8">

        @foreach($products as $product)
            <div class="group relative">

                {{-- glow effect --}}
                <div class="absolute inset-0 bg-gradient-to-r from-purple-400 via-pink-400 to-indigo-400 rounded-3xl blur opacity-40 group-hover:opacity-70 transition"></div>

                {{-- card --}}
                <div class="relative bg-white rounded-3xl p-6 shadow-xl transition transform group-hover:-translate-y-2 group-hover:scale-[1.02]">

                    {{-- badge kategori --}}
                    <span class="inline-block bg-purple-100 text-purple-700 text-xs font-bold px-3 py-1 rounded-full">
                        {{ $product->category->name ?? 'Quiz Umum' }}
                    </span>

                    <h2 class="text-xl font-bold mt-3 text-gray-800">
                        {{ $product->name }}
                    </h2>

                    <p class="text-gray-500 text-sm mt-2">
                        Siap menguji pengetahuanmu?
                    </p>

                    <div class="mt-5 text-2xl font-extrabold text-purple-600">
                        Rp {{ number_format($product->price) }}
                    </div>

                    <a href="{{ route('products.show', $product) }}"
                       class="block mt-6 text-center bg-gradient-to-r from-purple-500 to-pink-500 text-white py-2 rounded-full font-bold shadow-lg hover:shadow-purple-300 transition active:scale-95">
                        Mulai Quiz 🚀
                    </a>

                </div>
            </div>
        @endforeach

    </div>

</x-app-layout>
