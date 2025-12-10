<?php

namespace App\Http\Controllers;

use App\Models\Form;
use App\Models\Product;
use Illuminate\Http\Request;

class FormController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $form = Form::with('product')->get(); // relasi biar dapet nama_produk
        return view('form.index', compact('form'));
    }

    /**
     * Show the form for creating a new resource.
     * User memilih produk terlebih dahulu.
     */
    public function create($id)
    {
        // create harus menerima ID produk yg mau dipinjam
        $product = Product::findOrFail($id);

        return view('form.create', compact('product'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id'       => 'required|exists:products,id',
            'nama_peminjam'    => 'required|string|max:255',
            'waktu_pinjam'     => 'required|date',
            'waktu_kembali'    => 'required|date|after_or_equal:waktu_pinjam',
        ]);

        $product = Product::findOrFail($validated['product_id']);

        // Cek stok
        if ($product->stok <= 0) {
            return back()->with('error', 'Stok habis, tidak bisa dipinjam!');
        }

        // Buat peminjaman
        Form::create([
            'product_id'       => $validated['product_id'],
            'nama_produk'      => $product->nama_produk, // masukin juga nama produk
            'nama_peminjam'    => $validated['nama_peminjam'],
            'tanggal_pinjam'   => $validated['waktu_pinjam'],
            'tanggal_kembali'  => $validated['waktu_kembali'],
        ]);

        // Kurangi stok
        $product->decrement('stok', 1);

        return redirect()
            ->route('form.index')
            ->with('success', 'Peminjaman berhasil ditambahkan!');
    }

    /**
     * Display detail.
     */
    public function show(string $id)
    {
        $form = Form::findOrFail($id);
        return view('form.show', compact('form'));
    }

    /**
     * Show edit page.
     */
    public function edit(string $id)
    {
        $form = Form::findOrFail($id);
        return view('form.edit', compact('form'));
    }

    /**
     * Update peminjaman.
     */
    public function update(Request $request, string $id)
    {
        $form = Form::findOrFail($id);

        $validated = $request->validate([
            'nama_peminjam'   => 'required|string|max:255',
            'tanggal_pinjam'  => 'required|date',
            'tanggal_kembali' => 'required|date|after_or_equal:tanggal_pinjam',
        ]);

        $form->update($validated);

        return redirect()
            ->route('form.index')
            ->with('success', 'Data berhasil diperbarui!');
    }

    /**
     * Delete peminjaman.
     */
    public function destroy(string $id)
    {
        $form = Form::findOrFail($id);

        // Balikin stok saat hapus peminjaman
        Product::where('id', $form->product_id)->increment('stok', 1);

        $form->delete();

        return redirect()
            ->route('form.index')
            ->with('success', 'Data peminjaman berhasil dihapus!');
    }
}
