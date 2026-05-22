<x-app-layout>
    <div class="p-6">

        <h1 class="text-2xl font-bold mb-4">Kategori</h1>

        <a href="{{ route('categories.create') }}" 
           class="bg-blue-500 text-white px-4 py-2 rounded">Tambah Kategori</a>

        <table class="w-full mt-4 border">
            <tr class="bg-gray-200">
                <th class="p-2">No</th>
                <th class="p-2">Nama</th>
                <th class="p-2">Aksi</th>
            </tr>

            @foreach($categories as $key => $category)
            <tr>
                <td class="p-2">{{ $key+1 }}</td>
                <td class="p-2">{{ $category->name }}</td>
                <td class="p-2 flex gap-2">

                    <a href="{{ route('categories.edit',$category->id) }}"
                       class="bg-yellow-400 px-2 py-1 rounded">Edit</a>

                    <form action="{{ route('categories.destroy',$category->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button class="bg-red-500 text-white px-2 py-1 rounded">
                            Hapus
                        </button>
                    </form>

                </td>
            </tr>
            @endforeach

        </table>

    </div>
</x-app-layout>
