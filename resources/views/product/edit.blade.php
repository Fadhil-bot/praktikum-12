<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Produk
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow rounded-lg p-6">
                <form method="POST" action="{{ route('products.update', $product->id) }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label class="block text-gray-700 mb-1">
                            Nama Produk
                        </label>
                        <input type="text"
                               name="name"
                               value="{{ old('name', $product->name) }}"
                               class="w-full border-gray-300 rounded"
                               required>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 mb-1">
                            Deskripsi
                        </label>
                        <textarea name="description"
                                  rows="3"
                                  class="w-full border-gray-300 rounded">{{ old('description', $product->description) }}</textarea>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 mb-1">
                            Harga
                        </label>
                        <input type="number"
                               name="price"
                               value="{{ old('price', $product->price) }}"
                               class="w-full border-gray-300 rounded"
                               required>
                    </div>

                    <div class="mb-6">
                        <label class="block text-gray-700 mb-1">
                            Kategori
                        </label>
                        <select name="category_id"
                                class="w-full border-gray-300 rounded"
                                required>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat->id }}"
                                    {{ $product->category_id == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex justify-end space-x-2">
                        <a href="{{ route('products.index') }}"
                           class="px-4 py-2 bg-gray-400 text-white rounded">
                            Kembali
                        </a>

                        <button type="submit"
                                class="px-4 py-2 bg-yellow-500 text-white rounded hover:bg-yellow-600">
                            Update
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</x-app-layout>
