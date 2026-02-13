<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DetilPenjualan;
use App\Models\Pelanggan;
use App\Models\Penjualan;
use App\Models\Produk;
use App\Models\User;
use Jackiedo\Cart\Facades\Cart;
use Illuminate\Support\Facades\DB;

class TransaksiController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;
        $sort = $request->get('sort', 'desc'); // default terbaru

        $penjualans = Penjualan::join('users', 'users.id', 'penjualans.user_id')
            ->join('pelanggans', 'pelanggans.id', 'penjualans.pelanggan_id')
            ->select('penjualans.*', 'users.name as nama_kasir', 'pelanggans.nama as nama_pelanggan')
            ->when($search, function ($q, $search) {
                return $q->where('nomor_transaksi', 'like', "%{$search}%");
            })
            ->orderBy('penjualans.tanggal', $sort) // urut berdasarkan tanggal
            ->paginate(10);

        // agar pagination tetap bawa parameter
        $penjualans->appends([
            'search' => $search,
            'sort' => $sort
        ]);

        return view('transaksi.index', [
            'penjualans' => $penjualans
        ]);
    }

    public function create(Request $request)
    {
        return view('transaksi.create', [
            'nama_kasir' => $request->user()->name,
            'tanggal' => date('d F Y')
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'cash' => ['required', 'numeric', 'gte:total_bayar']
        ]);

        $user = $request->user();
        $lastPenjualan = Penjualan::orderBy('id', 'desc')->first();

        $cart = Cart::name($user->id);
        $cartDetails = $cart->getDetails();

        // Ambil data pelanggan dari extra info cart
        $cartPelanggan = $cart->getExtraInfo('pelanggan');

        if (!$cartPelanggan || !isset($cartPelanggan['id'])) {
            return back()->with('error', 'Pelanggan belum dipilih.');
        }

        $pelangganId = $cartPelanggan['id'];

        $total = 0;
        $totalDiskon = 0;
        $allItems = $cartDetails->get('items');

        foreach ($allItems as $key => $value) {
            $item = $allItems->get($key);
            $produk = Produk::find($item->id);

            if (!$produk || $produk->stok < $item->quantity) {
                return back()->with('error', 'Stok produk "' . ($produk->nama_produk ?? 'Tidak Ditemukan') . '" tidak cukup!');
            }

            $diskonProduk = $produk->diskon ?? 0; // % diskon
            $hargaSetelahDiskon = $item->price - ($item->price * $diskonProduk / 100);
            $subtotalItem = $hargaSetelahDiskon * $item->quantity;
            $subtotalNormal = $item->price * $item->quantity;

            $total += $subtotalItem;
            $totalDiskon += ($subtotalNormal - $subtotalItem);
        }

        $kembalian = $request->cash - $total;
        $no = $lastPenjualan ? $lastPenjualan->id + 1 : 1;
        $no = sprintf("%04d", $no);

        DB::beginTransaction();
        try {
            // Simpan penjualan
            $penjualan = Penjualan::create([
                'user_id' => $user->id,
                'pelanggan_id' => $pelangganId,
                'nomor_transaksi' => date('Ymd') . $no,
                'tanggal' => date('Y-m-d H:i:s'),
                'total' => $total,
                'diskon' => $totalDiskon,
                'tunai' => $request->cash,
                'kembalian' => $kembalian,
                'pajak' => $cartDetails->get('tax_amount'),
                'subtotal' => $cartDetails->get('subtotal')
            ]);

            // Simpan detail + kurangi stok
            foreach ($allItems as $key => $value) {
                $item = $allItems->get($key);
                $produk = Produk::find($item->id);

                $diskonProduk = $produk->diskon ?? 0;
                $hargaSetelahDiskon = $item->price - ($item->price * $diskonProduk / 100);

                DetilPenjualan::create([
                    'penjualan_id' => $penjualan->id,
                    'produk_id' => $item->id,
                    'jumlah' => $item->quantity,
                    'harga' => $produk->harga,
                    'harga_produk' => $produk->harga_produk,
                    'diskon' => $diskonProduk,
                    'subtotal' => $item->quantity * $produk->harga,
                ]);

                $produk->stok -= $item->quantity;
                $produk->save();
            }

            $cart->destroy();
            DB::commit();

            return redirect()->route('transaksi.show', ['transaksi' => $penjualan->id])
                ->with('success', 'Transaksi berhasil disimpan!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan saat menyimpan transaksi: ' . $e->getMessage());
        }
    }

    public function show(Request $request, Penjualan $transaksi)
    {
        $pelanggan = Pelanggan::find($transaksi->pelanggan_id);
        $user = User::find($transaksi->user_id);
        $detilPenjualan = DetilPenjualan::join('produks', 'produks.id', 'detil_penjualans.produk_id')
            ->select('detil_penjualans.*', 'nama_produk', 'produks.diskon')
            ->where('penjualan_id', $transaksi->id)->get();

        return view('transaksi.invoice', [
            'penjualan' => $transaksi,
            'pelanggan' => $pelanggan,
            'user' => $user,
            'detilPenjualan' => $detilPenjualan
        ]);
    }

    public function destroy(Request $request, Penjualan $transaksi)
    {
        DB::transaction(function () use ($transaksi, $request) {
            if ($transaksi->status !== 'batal') {
                $detilPenjualan = DetilPenjualan::where('penjualan_id', $transaksi->id)->get();

                foreach ($detilPenjualan as $item) {
                    $produk = Produk::find($item->produk_id);
                    if ($produk) {
                        $produk->stok += $item->jumlah;
                        $produk->save();
                    }
                }
            }

            $transaksi->update([
                'status' => 'batal',
                'alasan_batal' => $request->alasan_batal // simpan alasan pembatalan
            ]);
        });

        return back()->with('destroy', 'success');
    }

    public function produk(Request $request)
    {
        $search = $request->search;
        $produks = Produk::select('id', 'kode_produk', 'nama_produk', 'diskon')
            ->when($search, function ($q, $search) {
                return $q->where('nama_produk', 'like', "%{$search}%");
            })
            ->orderBy('nama_produk')
            ->take(15)
            ->get();

        return response()->json($produks);
    }

    public function pelanggan(Request $request)
    {
        $search = $request->search;
        $pelanggans = Pelanggan::select('id', 'nama')
            ->when($search, function ($q, $search) {
                return $q->where('nama', 'like', "%{$search}%");
            })
            ->orderBy('nama')
            ->take(15)
            ->get();

        return response()->json($pelanggans);
    }

    public function addPelanggan(Request $request)
    {
        $id = $request->id;

        // Jika pilih "biasa"
        if ($id === 'biasa') {
            $pelanggan = Pelanggan::firstOrCreate(
                ['nama' => 'Pelanggan Biasa'],
                ['no_hp' => null, 'alamat' => null]
            );
        } else {
            $request->validate([
                'id' => ['required', 'exists:pelanggans,id']
            ]);
            $pelanggan = Pelanggan::find($id);
        }

        $cart = Cart::name($request->user()->id);

        $cart->setExtraInfo([
            'pelanggan' => [
                'id' => $pelanggan->id,
                'nama' => $pelanggan->nama,
            ]
        ]);

        return response()->json(['message' => 'Berhasil.']);
    }

    public function cetak(Penjualan $transaksi)
    {
        $pelanggan = Pelanggan::find($transaksi->pelanggan_id);
        $user = User::find($transaksi->user_id);
        $detilPenjualan = DetilPenjualan::join('produks', 'produks.id', 'detil_penjualans.produk_id')
            ->select('detil_penjualans.*', 'nama_produk', 'produks.diskon')
            ->where('penjualan_id', $transaksi->id)->get();

        return view('transaksi.cetak', [
            'penjualan' => $transaksi,
            'pelanggan' => $pelanggan,
            'user' => $user,
            'detilPenjualan' => $detilPenjualan
        ]);
    }

    public function produkTerlaris()
    {
        $produkTerlaris = \DB::table('detil_penjualans')
            ->join('produks', 'detil_penjualans.produk_id', '=', 'produks.id')
            ->select('produks.nama_produk', \DB::raw('SUM(detil_penjualans.jumlah) as total_terjual'))
            ->groupBy('produks.id', 'produks.nama_produk')
            ->orderByDesc('total_terjual')
            ->take(10)
            ->get();

        return view('kasir.produk-terlaris', compact('produkTerlaris'));
    }
}
