<x-app-layout>
<div class="p-6">

<h1 class="text-xl font-bold mb-4">Edit Soal</h1>

{{-- ERROR VALIDASI --}}
@if ($errors->any())
<div class="bg-red-500 text-white p-3 mb-4 rounded">
    {{ implode('', $errors->all(':message ')) }}
</div>
@endif

<form action="{{ route('admin.products.update',$product->id) }}" 
      method="POST" enctype="multipart/form-data">
@csrf
@method('PUT')

<input type="text" name="name"
       value="{{ $product->name }}"
       class="border p-2 w-full mb-3"
       placeholder="Nama produk">

{{-- 🔥 INI YANG KURANG --}}
<input type="number" name="price"
       value="{{ $product->price }}"
       class="border p-2 w-full mb-3"
       placeholder="Harga">

<select name="category_id" class="border p-2 w-full mb-3">
@foreach($categories as $category)
<option value="{{ $category->id }}"
    @if($category->id==$product->category_id) selected @endif>
    {{ $category->name }}
</option>
@endforeach
</select>

<textarea name="description"
          class="border p-2 w-full mb-3"
          placeholder="Deskripsi">{{ $product->description }}</textarea>

<input type="file" name="image" class="mb-3">

<button class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
    Update Soal
</button>

</form>

</div>
</x-app-layout>