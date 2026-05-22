<x-app-layout>
<div class="min-h-screen flex items-center justify-center p-10
            bg-gradient-to-br from-indigo-600 via-purple-600 to-pink-500">

<div class="w-full max-w-xl bg-white rounded-3xl shadow-2xl p-10">

    <h1 class="text-3xl font-extrabold text-center mb-8 text-purple-700">
        🎯 Tambah Soal / Produk Quiz
    </h1>

    <form method="POST" enctype="multipart/form-data"
          action="{{ route('admin.products.store') }}"
          class="space-y-5">
        @csrf

        <input name="name"
               class="w-full p-4 border-2 border-purple-200 rounded-xl
                      focus:ring-4 focus:ring-purple-300 outline-none"
               placeholder="Judul Produk / Quiz">

        <input name="price"
               class="w-full p-4 border-2 border-purple-200 rounded-xl
                      focus:ring-4 focus:ring-purple-300 outline-none"
               placeholder="Harga / Score">

        <select name="category_id"
                class="w-full p-4 border-2 border-purple-200 rounded-xl
                       focus:ring-4 focus:ring-purple-300 outline-none">
            @foreach($categories as $c)
                <option value="{{ $c->id }}">{{ $c->name }}</option>
            @endforeach
        </select>

        <textarea name="description"
                  class="w-full p-4 border-2 border-purple-200 rounded-xl
                         focus:ring-4 focus:ring-purple-300 outline-none"
                  placeholder="Deskripsi quiz / produk"></textarea>

        <input type="file" name="image"
               class="w-full p-3 border-2 border-purple-200 rounded-xl bg-white">

        <button
            class="w-full py-4 text-xl font-bold text-white
                   rounded-xl shadow-xl
                   bg-gradient-to-r from-orange-500 to-red-500
                   hover:from-red-500 hover:to-orange-500
                   transition transform hover:scale-105">
            💾 SIMPAN DATA QUIZ
        </button>

    </form>

</div>
</div>
</x-app-layout>