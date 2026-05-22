<x-app-layout>
    <div class="p-6">

        <h1 class="text-xl font-bold mb-4">Tambah Kategori</h1>

        <form action="{{ route('categories.store') }}" method="POST">
            @csrf

            <input type="text" name="name"
                   class="border p-2 w-full mb-3"
                   placeholder="Nama kategori">

            <button class="bg-blue-500 text-white px-4 py-2 rounded">
                Simpan
            </button>
        </form>

    </div>
</x-app-layout>
