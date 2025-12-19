<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
            Dashboard
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- Greeting -->
            <div class="mb-8">
                <h3 class="text-3xl font-bold text-gray-800">
                    Selamat Datang 👋
                </h3>
                <p class="text-gray-600 mt-1">
                    Kelola data produk dan kategori dari dashboard ini
                </p>
            </div>

            <!-- STAT CARDS -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-10">

                <!-- Products Card -->
                <a href="{{ route('products.index') }}"
                   class="group bg-white p-6 rounded-xl shadow hover:shadow-lg transition transform hover:-translate-y-1">

                    <div class="flex items-center justify-between">
                        <div>
                            <h4 class="text-lg font-semibold text-gray-700">
                                Products
                            </h4>
                            <p class="text-sm text-gray-500 mt-1">
                                Kelola semua produk
                            </p>
                        </div>

                        <div class="bg-blue-100 text-blue-600 p-4 rounded-full group-hover:bg-blue-600 group-hover:text-white transition">
                            📦
                        </div>
                    </div>
                </a>

                <!-- Categories Card -->
                <a href="{{ route('categories.index') }}"
                   class="group bg-white p-6 rounded-xl shadow hover:shadow-lg transition transform hover:-translate-y-1">

                    <div class="flex items-center justify-between">
                        <div>
                            <h4 class="text-lg font-semibold text-gray-700">
                                Categories
                            </h4>
                            <p class="text-sm text-gray-500 mt-1">
                                Kelola kategori produk
                            </p>
                        </div>

                        <div class="bg-blue-100 text-blue-600 p-4 rounded-full group-hover:bg-blue-600 group-hover:text-white transition">
                            🗂️
                        </div>
                    </div>
                </a>

            </div>

            <!-- QUICK ACTION -->
            <div class="bg-white p-6 rounded-xl shadow">
                <h4 class="text-xl font-semibold text-gray-800 mb-4">
                    Quick Action
                </h4>

                <div class="flex flex-wrap gap-4">
                    <a href="{{ route('products.create') }}"
                       class="px-5 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                        ➕ Tambah Produk
                    </a>

                    <a href="{{ route('categories.create') }}"
                       class="px-5 py-2 bg-blue-600 text-white rounded-lg hover:bg-green-700 transition">
                        ➕ Tambah Kategori
                    </a>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
