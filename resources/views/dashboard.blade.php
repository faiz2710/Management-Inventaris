<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <!-- Flowbite CSS -->
    <link href="https://cdn.jsdelivr.net/npm/flowbite@3.1.2/dist/flowbite.min.css" rel="stylesheet" />

    <style>
        body {
            background-color: #f5f6fa;
        }

        table th {
            background: #f1f1f1;
        }
    </style>
</head>

<body>

    <x-app-layout>
        <x-slot name="header">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Dashboard') }}
            </h2>
        </x-slot>

        <div class="py-6">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

                {{-- ALERT SUCCESS --}}
                @if(session('success'))
                    <div class="bg-green-100 border border-green-300 text-green-700 p-3 rounded mb-4 text-center">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="bg-white shadow-md border border-gray-200 rounded-lg p-6">

                    {{-- HEADER --}}
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-bold text-gray-800">Daftar Produk</h3>

                        <a href="{{ route('products.create') }}"
                            class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg shadow transition">
                            + Tambah Produk
                        </a>
                    </div>

                    {{-- TABLE --}}
                    <table class="w-full border border-gray-300 bg-white">
                        <thead>
                            <tr class="text-center text-gray-700">
                                <th class="border p-2">ID</th>
                                <th class="border p-2">Nama Produk</th>
                                <th class="border p-2">Kategori</th>
                                <th class="border p-2">Stok</th>
                                <th class="border p-2">Gambar</th>
                                <th class="border p-2">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($products as $product)
                                <tr class="text-center text-gray-800">
                                    <td class="border p-2">{{ $product->id }}</td>
                                    <td class="border p-2">{{ $product->nama }}</td>
                                    <td class="border p-2">{{ $product->kategori }}</td>
                                    <td class="border p-2">{{ $product->stok }}</td>

                                    <td class="border p-2">
                                        @if($product->gambar)
                                            <img src="{{ asset('storage/' . $product->gambar) }}" alt="gambar"
                                                class="h-16 mx-auto rounded">
                                        @else
                                            <span class="text-gray-500">Tidak ada gambar</span>
                                        @endif
                                    </td>

                                    <td class="border p-2">
                                        <div class="flex justify-center space-x-2">

                                            {{-- Tombol Edit --}}
                                            <a href="{{ route('products.edit', $product->id) }}"
                                                class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded-lg shadow transition duration-200">
                                                Edit
                                            </a>

                                            {{-- Tombol Hapus --}}
                                            <form action="{{ route('products.destroy', $product->id) }}" method="POST"
                                                onsubmit="return confirm('Yakin mau dihapus?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded-lg shadow transition duration-200">
                                                    Hapus
                                                </button>
                                            </form>

                                        </div>
                                    </td>
                                </tr>

                            @empty
                                <tr>
                                    <td colspan="6" class="text-center p-4 text-gray-600">Belum ada produk</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    {{-- PAGINATION --}}
                    <div class="mt-4">
                        {{ $products->links() }}
                    </div>

                </div>
            </div>
        </div>

    </x-app-layout>

    <script src="https://cdn.jsdelivr.net/npm/flowbite@3.1.2/dist/flowbite.min.js"></script>
</body>

</html>