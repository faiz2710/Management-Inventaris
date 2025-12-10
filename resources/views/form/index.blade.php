<x-app-layout>
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="bg-green-500 text-white p-3 rounded mb-4 text-center">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white shadow rounded-lg p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-bold">Daftar Peminjam</h3>
                </div>

                <table class="w-full border border-gray-300">
                    <thead>
                        <tr class="bg-gray-200 text-center">
                            <th class="border p-2">ID</th>
                            <th class="border p-2">Nama Produk</th>
                            <th class="border p-2">Nama Peminjam</th>
                            <th class="border p-2">Tanggal Pinjam</th>
                            <th class="border p-2">Tanggal Kembali</th>
                            <th class="border p-2">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($form as $f)
                            <tr class="text-center">
                                <td class="border p-2">{{ $f->id }}</td>
                                <td class="border p-2">{{ $f->nama_produk }}</td>
                                <td class="border p-2">{{ $f->nama_peminjam }}</td>
                                <td class="border p-2">{{ $f->tanggal_pinjam }}</td>
                                <td class="border p-2">{{ $f->tanggal_kembali }}</td>
                                <td class="border p-2">
                                    <div class="flex justify-center space-x-2">
                                        {{-- Tombol Edit --}}
                                        <a href="{{ route('products.edit', $f->id) }}"
                                        class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded-lg shadow-md transition duration-200">
                                            Edit
                                        </a>

                                        {{-- Tombol Hapus --}}
                                        <form action="{{ route('products.destroy', $f->id) }}" method="POST"
                                            onsubmit="return confirm('Yakin mau dihapus?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded-lg shadow-md transition duration-200">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center p-4">Belum ada produk</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>