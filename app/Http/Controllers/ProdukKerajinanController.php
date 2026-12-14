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
        return view('home', compact('produks')); // sesuaikan nama view home Anda jika berbeda (misal: 'welcome')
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
            'harga'       => 'required|integer|min:0',
            'pengrajin'   => 'required|string|max:255',
            'gambar'      => 'nullable|image|mimes:jpeg,png,jpg,webp|max:1024',
        ]);

        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $mime = $file->getMimeType();
            $base64 = base64_encode(file_get_contents($file->getRealPath()));
            $validated['gambar'] = 'data:' . $mime . ';base64,' . $base64;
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
            'harga'       => 'required|integer|min:0',
            'pengrajin'   => 'required|string|max:255',
            'gambar'      => 'nullable|image|mimes:jpeg,png,jpg,webp|max:1024',
        ]);

        if ($request->hasFile('gambar')) {
            // Hapus file fisik lama hanya jika berasal dari disk storage lokal
            if ($produk->gambar && !str_starts_with($produk->gambar, 'data:') && !str_starts_with($produk->gambar, 'images/')) {
                Storage::disk('public')->delete($produk->gambar);
            }

            $file = $request->file('gambar');
            $mime = $file->getMimeType();
            $base64 = base64_encode(file_get_contents($file->getRealPath()));
            $validated['gambar'] = 'data:' . $mime . ';base64,' . $base64;
        }

        $produk->update($validated);

        return redirect()->route('produk.index')->with('success', 'Data produk kerajinan berhasil diperbarui!');
    }

    public function destroy(ProdukKerajinan $produk)
    {
        if ($produk->gambar && !str_starts_with($produk->gambar, 'data:') && !str_starts_with($produk->gambar, 'images/')) {
            Storage::disk('public')->delete($produk->gambar);
        }

        $produk->delete();

        return redirect()->route('produk.index')->with('success', 'Produk kerajinan berhasil dihapus!');
    }

    public function exportPdf()
    {
        $produks = ProdukKerajinan::latest()->get();
        $pdf = Pdf::loadView('produk.pdf', compact('produks'));
        return $pdf->download('laporan-produk-kriya-nusantara.pdf');
    }
}