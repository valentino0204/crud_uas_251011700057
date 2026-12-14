<?php

namespace App\Http\Controllers;

use App\Models\ProdukKerajinan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProdukKerajinanController extends Controller
{
    public function home()
    {
        $produks = ProdukKerajinan::latest()->get();
        return view('home', compact('produks'));
    }

    public function index()
    {
        $produks = ProdukKerajinan::latest()->get();
        return view('produk.index', compact('produks'));
    }

    public function create()
    {
        return view('produk.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_produk' => 'required|string|max:255',
            'bahan'       => 'required|string|max:255',
            'harga'       => 'required|numeric|min:0',
            'pengrajin'   => 'required|string|max:255',
            'gambar'      => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')->store('produk', 'public');
        }

        ProdukKerajinan::create($validated);

        return redirect()->route('produk.index')->with('success', 'Produk kerajinan berhasil ditambahkan!');
    }

    public function show(ProdukKerajinan $produk)
    {
        return view('produk.show', compact('produk'));
    }

    public function edit(ProdukKerajinan $produk)
    {
        return view('produk.edit', compact('produk'));
    }

    public function update(Request $request, ProdukKerajinan $produk)
    {
        $validated = $request->validate([
            'nama_produk' => 'required|string|max:255',
            'bahan'       => 'required|string|max:255',
            'harga'       => 'required|numeric|min:0',
            'pengrajin'   => 'required|string|max:255',
            'gambar'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('gambar')) {
            if ($produk->gambar && !str_starts_with($produk->gambar, 'images/') && Storage::disk('public')->exists($produk->gambar)) {
                Storage::disk('public')->delete($produk->gambar);
            }
            $validated['gambar'] = $request->file('gambar')->store('produk', 'public');
        }

        $produk->update($validated);

        return redirect()->route('produk.index')->with('success', 'Produk kerajinan berhasil diperbarui!');
    }

    public function destroy(ProdukKerajinan $produk)
    {
        if ($produk->gambar && !str_starts_with($produk->gambar, 'images/') && Storage::disk('public')->exists($produk->gambar)) {
            Storage::disk('public')->delete($produk->gambar);
        }

        $produk->delete();

        return redirect()->route('produk.index')->with('success', 'Produk kerajinan berhasil dihapus!');
    }

    public function exportPdf()
    {
        $produks = ProdukKerajinan::all();
        $pdf = Pdf::loadView('produk.pdf', compact('produks'));
        return $pdf->download('laporan-produk-kerajinan.pdf');
    }
}