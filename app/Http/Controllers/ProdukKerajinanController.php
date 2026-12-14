<?php

namespace App\Http\Controllers;

use App\Models\ProdukKerajinan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class ProdukKerajinanController extends Controller
{
    public function home()
    {
        $produks = ProdukKerajinan::orderBy('id_produk', 'desc')->get();
        return view('home', compact('produks'));
    }

    public function index()
    {
        $produks = ProdukKerajinan::orderBy('id_produk', 'desc')->get();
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
            $mime = $file->getClientMimeType() ?: 'image/jpeg';
            $base64 = base64_encode(file_get_contents($file->getRealPath()));
            $validated['gambar'] = 'data:' . $mime . ';base64,' . $base64;
        }

        ProdukKerajinan::create($validated);

        return redirect()->route('produk.index')->with('success', 'Produk kerajinan berhasil ditambahkan!');
    }

    public function show($id)
    {
        $produk = ProdukKerajinan::findOrFail($id);
        return view('produk.show', compact('produk'));
    }

    public function edit($id)
    {
        $produk = ProdukKerajinan::findOrFail($id);
        return view('produk.edit', compact('produk'));
    }

    public function update(Request $request, $id)
    {
        // Perbaikan typo: ProdukKerajinaAn -> ProdukKerajinan
        $produk = ProdukKerajinan::findOrFail($id);

        $validated = $request->validate([
            'nama_produk' => 'required|string|max:255',
            'bahan'       => 'required|string|max:255',
            'harga'       => 'required|integer|min:0',
            'pengrajin'   => 'required|string|max:255',
            'gambar'      => 'nullable|image|mimes:jpeg,png,jpg,webp|max:1024',
        ]);

        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $mime = $file->getClientMimeType() ?: 'image/jpeg';
            $base64 = base64_encode(file_get_contents($file->getRealPath()));
            $validated['gambar'] = 'data:' . $mime . ';base64,' . $base64;
        }

        $produk->update($validated);

        return redirect()->route('produk.index')->with('success', 'Data produk kerajinan berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $produk = ProdukKerajinan::findOrFail($id);
        $produk->delete();

        return redirect()->route('produk.index')->with('success', 'Produk kerajinan berhasil dihapus!');
    }

    public function exportPdf()
    {
        $produks = ProdukKerajinan::orderBy('id_produk', 'desc')->get();
        $pdf = Pdf::loadView('produk.pdf', compact('produks'));
        return $pdf->download('laporan-produk-kriya-nusantara.pdf');
    }
}