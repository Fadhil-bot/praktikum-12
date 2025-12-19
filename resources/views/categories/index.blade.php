<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Categories') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            <!-- Button Tambah -->
            <div class="mb-4 flex justify-end">
                <a href="{{ route('categories.create') }}"
                   class="inline-flex items-center gap-2
                          bg-blue-600 hover:bg-blue-700
                          text-white font-semibold
                          px-4 py-2 rounded-md shadow transition">
                    ➕ Tambah Kategori
                </a>
            </div>

            <div class="bg-white shadow rounded-lg overflow-hidden">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-6 py-3 text-left">No</th>
                            <th class="px-6 py-3 text-left">Nama Kategori</th>
                            <th class="px-6 py-3 text-center w-40">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-200">
                        @forelse ($categories as $category)
                        <tr>
                            <td class="px-6 py-4">{{ $loop->iteration }}</td>
                            <td class="px-6 py-4 font-medium text-gray-800">
                                {{ $category->name }}
                            </td>

                            <!-- AKSI -->
                            <td class="px-6 py-4">
                                <div class="flex justify-center gap-2">

                                    <!-- EDIT -->
                                    <a href="{{ route('categories.edit', $category->id) }}"
                                       class="inline-flex items-center gap-1
                                              bg-yellow-500 hover:bg-yellow-600
                                              text-black font-semibold
                                              px-3 py-1.5 rounded-md shadow transition text-sm">
                                        ✏️ Edit
                                    </a>

                                    <!-- DELETE -->
                                    <form action="{{ route('categories.destroy', $category->id) }}"
                                          method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button"
                                                class="inline-flex items-center gap-1
                                                       bg-red-600 hover:bg-red-700
                                                       text-white font-semibold
                                                       px-3 py-1.5 rounded-md shadow transition text-sm btn-delete">
                                            🗑️ Hapus
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="px-6 py-4 text-center text-gray-500">
                                Data kategori tidak tersedia
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>

    <!-- SweetAlert -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.querySelectorAll('.btn-delete').forEach(button => {
            button.addEventListener('click', function () {
                const form = this.closest('form');

                Swal.fire({
                    title: 'Yakin ingin menghapus?',
                    text: "Data yang dihapus tidak bisa dikembalikan!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc2626',
                    cancelButtonColor: '#6b7280',
                    confirmButtonText: 'Ya, hapus!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });
    </script>
</x-app-layout>
