<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Peminjaman</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100 flex items-center justify-center min-h-screen">

    <div class="max-w-md w-full bg-white border border-gray-200 shadow-lg rounded-2xl p-8">

        <h2 class="text-2xl font-bold text-gray-800 mb-8 text-center">
            Form Peminjaman
        </h2>

        <form action="{{ route('form.store') }}" method="POST" class="space-y-6">
            @csrf

            <!-- Nama Produk -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Nama Produk
                </label>

                <input type="text" value="{{ $product->nama }}" disabled
                    class="w-full px-4 py-2 rounded-lg bg-gray-50 border border-gray-300 text-gray-700" />

                <input type="hidden" name="product_id" value="{{ $product->id }}">
            </div>

            <!-- Jumlah Stok yang Dipinjam -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Jumlah yang Dipinjam
                </label>

                <input type="number" name="jumlah_pinjam" min="1" max="{{ $product->stok }}" required
                    placeholder="Stok tersedia: {{ $product->stok }}"
                    class="w-full px-4 py-2 rounded-lg bg-gray-50 border border-gray-300 text-gray-700" />
            </div>


            <!-- Nama Peminjam -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Nama Peminjam
                </label>

                <input type="text" name="nama_peminjam" required placeholder="Masukkan nama peminjam"
                    class="w-full px-4 py-2 rounded-lg bg-gray-50 border border-gray-300 text-gray-700" />
            </div>

            <!-- Waktu Pinjam -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Dari Tanggal
                </label>

                <input type="date" name="waktu_pinjam" required
                    class="w-full px-4 py-2 rounded-lg bg-gray-50 border border-gray-300 text-gray-700" />
            </div>

            <!-- Waktu Kembali -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Sampai Tanggal
                </label>

                <input type="date" name="waktu_kembali" required
                    class="w-full px-4 py-2 rounded-lg bg-gray-50 border border-gray-300 text-gray-700" />
            </div>

            <!-- Tombol (Kanan-Kiri) -->
            <div class="flex justify-between mt-4">

                <!-- Simpan -->
                <button type="submit" @if($product->stok <= 0) disabled @endif class="px-6 py-2.5 bg-black hover:bg-gray-800 disabled:bg-gray-400 
                           text-white font-semibold rounded-lg shadow-sm transition">
                    Pinjam
                </button>

                <!-- Batal -->
                <a href="{{ url('/') }}" class="px-6 py-2.5 bg-red-600 hover:bg-red-700 text-white
                          font-semibold rounded-lg shadow-sm transition">
                    Batal
                </a>
            </div>

        </form>
    </div>

</body>

</html>