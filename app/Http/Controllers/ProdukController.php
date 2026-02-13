<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Produk;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search   = $request->search;
        $kategori = $request->kategori;

        $query = Produk::join('kategoris', 'kategoris.id', 'produks.kategori_id')
            ->orderBy('produks.id')
            ->select('produks.*', 'nama_kategori');

        // Filter berdasarkan search (kode, nama, kategori)
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('kode_produk', 'like', "%{$search}%")
                  ->orWhere('nama_produk', 'like', "%{$search}%")
                  ->orWhere('kategoris.nama_kategori', 'like', "%{$search}%");
            });
        }

        // Filter khusus kategori dari dropdown
        if ($kategori) {
            $query->where('kategoris.nama_kategori', $kategori);
        }

        $produks = $query->paginate(10);

        if ($search) $produks->appends(['search' => $search]);
        if ($kategori) $produks->appends(['kategori' => $kategori]);

        // Ambil semua kategori untuk dropdown filter
        $kategoris = Kategori::orderBy('nama_kategori')->get();

        return view('produk.index', [
            'produks'   => $produks,
            'kategoris' => $kategoris,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $dataKategori = Kategori::orderBy('nama_kategori')->get();

        $kategoris = [
            ['', 'Pilih Kategori:']
        ];

        foreach ($dataKategori as $kategori) {
            $kategoris[] = [$kategori->id, $kategori->nama_kategori];
        }

        return view('produk.create', [
            'kategoris' => $kategoris
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'kode_produk' => ['required', 'max:250', 'unique:produks'],
            'nama_produk' => ['required', 'max:150'],
            'harga'       => ['required', 'numeric'],
            'kategori_id' => ['required', 'exists:kategoris,id'],
            'diskon'      => ['required','between:0,100'],
        ]);

        $harga = $request->harga - ($request->harga * $request->diskon / 100);

        $request->merge([
            'harga_produk' => $request->harga,
            'harga'        => $harga,
        ]);

        Produk::create($request->all());

        return redirect()->route('produk.index')->with('store', 'success');
    }

    /**
     * Display the specified resource.
     */
    public function show(Produk $produk)
    {
        abort(404);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Produk $produk)
    {
        $dataKategori = Kategori::orderBy('nama_kategori')->get();

        $kategoris = [
            ['', 'Pilih Kategori:']
        ];

        foreach ($dataKategori as $kategori) {
            $kategoris[] = [$kategori->id, $kategori->nama_kategori];
        }

        return view('produk.edit', [
            'produk'    => $produk,
            'kategoris' => $kategoris,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Produk $produk)
    {
        $request->validate([
            'kode_produk' => ['required', 'max:250', 'unique:produks,kode_produk,' . $produk->id],
            'nama_produk' => ['required', 'max:150'],
            'harga'       => ['required', 'numeric'],
            'kategori_id' => ['required', 'exists:kategoris,id'],
            'diskon'      => ['required','between:0,100'],
        ]);

        $harga = $request->harga - ($request->harga * $request->diskon / 100);

        $request->merge([
            'harga_produk' => $request->harga,
            'harga'        => $harga,
        ]);

        $produk->update($request->all());

        return redirect()->route('produk.index')->with('update', 'success');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Produk $produk)
    {
        $produk->delete();

        return back()->with('destroy', 'success');
    }
}
