<x-app-layout>
<div class="p-8">

    {{-- HEADER --}}
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
        <div>
            <h1 class="text-4xl font-extrabold text-white drop-shadow-lg">
                📦 Manajemen Soal
            </h1>
            <p class="text-blue-100 mt-2">Kelola semua soal dan inventori Anda</p>
        </div>

        <a href="{{ route('admin.products.create') }}"
           class="px-6 py-3 text-white font-bold rounded-xl
                  bg-gradient-to-r from-green-500 to-emerald-400
                  shadow-lg hover:scale-105 transition transform flex items-center gap-2">
            ➕ Tambah Soal
        </a>
    </div>

    {{-- STATISTIK --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-8">
        <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-2xl p-6 text-white shadow-lg">
            <div class="text-3xl font-bold">{{ $products->count() }}</div>
            <div class="text-purple-100 mt-1">Total Soal</div>
        </div>
        
        <div class="bg-gradient-to-br from-pink-500 to-pink-600 rounded-2xl p-6 text-white shadow-lg">
            <div class="text-3xl font-bold">Rp {{ number_format($products->sum('price')) }}</div>
            <div class="text-pink-100 mt-1">Total Nilai Inventori</div>
        </div>
    </div>

    {{-- SUCCESS MESSAGE --}}
    @if(session('success'))
    <div class="mb-6 p-4 bg-green-100 border-l-4 border-green-500 text-green-700 rounded-lg shadow-md animate-bounce">
        ✅ {{ session('success') }}
    </div>
    @endif

    {{-- CARD TABLE --}}
    <div class="bg-white/95 backdrop-blur-xl rounded-3xl shadow-2xl overflow-hidden">

        @forelse($products as $p)
            <div class="border-b last:border-b-0 hover:bg-purple-50/50 transition p-6">
                <div class="flex flex-col md:flex-row md:items-center gap-4">

                    {{-- GAMBAR --}}
                    <div class="flex-shrink-0">
                        @if($p->image)
                            <img src="{{ asset('storage/'.$p->image) }}" 
                                 alt="{{ $p->name }}" 
                                 class="h-24 w-24 object-cover rounded-xl shadow-md">
                        @else
                            <div class="h-24 w-24 bg-gradient-to-br from-gray-300 to-gray-400 rounded-xl shadow-md flex items-center justify-center">
                                <span class="text-4xl">📦</span>
                            </div>
                        @endif
                    </div>

                    {{-- KONTEN --}}
                    <div class="flex-grow">
                        <h3 class="text-xl font-bold text-gray-800 mb-2">{{ $p->name }}</h3>
                        
                        @if($p->description)
                            <p class="text-gray-600 text-sm mb-3 line-clamp-2">{{ $p->description }}</p>
                        @endif

                        <div class="flex flex-wrap gap-4 items-center">
                            <div class="flex items-center gap-2">
                                <span class="text-2xl font-bold text-green-600">Rp {{ number_format($p->price) }}</span>
                            </div>

                            <span class="px-3 py-1 bg-indigo-100 text-indigo-700 rounded-full text-xs font-semibold">
                                📂 {{ $p->category->name ?? 'Tanpa Kategori' }}
                            </span>
                        </div>
                    </div>

                    {{-- AKSI BUTTONS --}}
                    <div class="flex flex-wrap gap-2 md:flex-col">
                        <a href="{{ route('admin.products.edit',$p->id) }}"
                           class="flex-1 md:flex-auto px-4 py-2 text-white text-sm font-bold rounded-lg
                                  bg-yellow-400 hover:bg-yellow-500 shadow-md transition transform hover:scale-105">
                            ✏️ Edit
                        </a>

                        <form method="POST" action="{{ route('admin.products.destroy',$p->id) }}" class="flex-1 md:flex-auto"
                              onsubmit="return confirm('Yakin hapus produk ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    class="w-full px-4 py-2 text-white text-sm font-bold rounded-lg
                                           bg-red-500 hover:bg-red-600 shadow-md transition transform hover:scale-105">
                                🗑️ Hapus
                            </button>
                        </form>
                    </div>

                </div>
            </div>
        @empty
            <div class="text-center py-16 text-gray-400">
                <div class="text-6xl mb-4">📭</div>
                <p class="text-xl font-semibold">Belum ada produk</p>
                <p class="mb-6">Mulai tambahkan produk pertama Anda sekarang!</p>
                <a href="{{ route('admin.products.create') }}"
                   class="inline-block px-6 py-3 bg-gradient-to-r from-green-500 to-emerald-400 
                           text-white font-bold rounded-xl hover:scale-105 transition">
                    ✨ Tambah Soal Sekarang
                </a>
            </div>
        @endforelse

    </div>

</div>
</x-app-layout> 