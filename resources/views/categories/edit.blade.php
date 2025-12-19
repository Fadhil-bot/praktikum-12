<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Kategori
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow rounded-lg p-6">
                <form method="POST" action="{{ route('categories.update', $category->id) }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-6">
                        <label class="block text-gray-700 mb-1">
                            Nama Kategori
                        </label>
                        <input type="text"
                               name="name"
                               value="{{ old('name', $category->name) }}"
                               class="w-full border-gray-300 rounded"
                               required>
                    </div>

                    <div class="flex justify-end space-x-2">
                        <a href="{{ route('categories.index') }}"
                           class="px-4 py-2 bg-gray-400 text-white rounded">
                            Kembali
                        </a>

                        <button type="submit"
                                class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                            Update
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</x-app-layout>
