<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Penjualan;
use DB;

class LaporanController extends Controller
{
    public function index()
    {
        return view('laporan.form');
    }

    public function harian(Request $request)
    {
        // Data transaksi harian (termasuk batal)
        $penjualan = Penjualan::join('users', 'users.id', 'penjualans.user_id')
            ->join('pelanggans', 'pelanggans.id', 'penjualans.pelanggan_id')
            ->whereDate('tanggal', $request->tanggal)
            ->select('penjualans.*', 'pelanggans.nama as nama_pelanggan', 'users.name as name_kasir')
            ->orderBy('id')
            ->get();

        // Produk terlaris + harga per tanggal (hanya transaksi valid)
        $produk_terlaris = DB::table('detil_penjualans')
            ->join('produks', 'produks.id', '=', 'detil_penjualans.produk_id')
            ->join('penjualans', 'penjualans.id', '=', 'detil_penjualans.penjualan_id')
            ->select(
                'produks.nama_produk as nama_produk',
                'produks.harga as harga', // 👉 ambil harga produk
                DB::raw('SUM(detil_penjualans.jumlah) as jumlah')
            )
            ->whereDate('penjualans.tanggal', $request->tanggal)
            ->where('penjualans.status', '!=', 'batal') // hanya transaksi valid
            ->groupBy('produks.id', 'produks.nama_produk', 'produks.harga') // 👉 group by harga juga
            ->orderByDesc('jumlah')
            ->get();

        return view('laporan.harian', [
            'penjualan' => $penjualan,
            'produk_terlaris' => $produk_terlaris
        ]);
    }

    public function bulanan(Request $request)
    {
        // Data transaksi bulanan (hanya transaksi valid, batal tidak dihitung)
        $penjualan = Penjualan::select(
                DB::raw('COUNT(id) as jumlah_transaksi'),
                DB::raw('SUM(total) as jumlah_total'),
                DB::raw("DATE_FORMAT(tanggal, '%d/%m/%Y') tgl")
            )
            ->whereMonth('tanggal', $request->bulan)
            ->whereYear('tanggal', $request->tahun)
            ->where('status', '!=', 'batal') // hanya transaksi valid
            ->groupBy('tgl')
            ->get();

        // Produk terlaris + harga dalam 1 bulan (hanya transaksi valid)
        $produk_terlaris = DB::table('detil_penjualans')
            ->join('produks', 'produks.id', '=', 'detil_penjualans.produk_id')
            ->join('penjualans', 'penjualans.id', '=', 'detil_penjualans.penjualan_id')
            ->select(
                'produks.nama_produk as nama_produk',
                'produks.harga as harga', // 👉 ambil harga produk
                DB::raw('SUM(detil_penjualans.jumlah) as jumlah')
            )
            ->whereMonth('penjualans.tanggal', $request->bulan)
            ->whereYear('penjualans.tanggal', $request->tahun)
            ->where('penjualans.status', '!=', 'batal') // hanya transaksi valid
            ->groupBy('produks.id', 'produks.nama_produk', 'produks.harga')
            ->orderByDesc('jumlah')
            ->get();

        // Produk dari transaksi batal (dengan nama pelanggan + alasan batal)
        $produk_batal = DB::table('detil_penjualans')
            ->join('produks', 'produks.id', '=', 'detil_penjualans.produk_id')
            ->join('penjualans', 'penjualans.id', '=', 'detil_penjualans.penjualan_id')
            ->join('pelanggans', 'pelanggans.id', '=', 'penjualans.pelanggan_id') 
            ->select(
                'produks.nama_produk as nama_produk',
                'pelanggans.nama as nama_pelanggan',
                'penjualans.alasan_batal',
                DB::raw('SUM(detil_penjualans.jumlah) as jumlah')
            )
            ->whereMonth('penjualans.tanggal', $request->bulan)
            ->whereYear('penjualans.tanggal', $request->tahun)
            ->where('penjualans.status', 'batal') 
            ->groupBy('produks.id', 'produks.nama_produk', 'pelanggans.nama', 'penjualans.alasan_batal') 
            ->orderByDesc('jumlah')
            ->get();

        $nama_bulan = [
            'Januari', 'Februari', 'Maret', 'April', 'Mei',
            'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
        ];

        $bulan = isset($nama_bulan[$request->bulan - 1]) ? $nama_bulan[$request->bulan - 1] : null;

        return view('laporan.bulanan', [
            'penjualan' => $penjualan,
            'bulan' => $bulan,
            'produk_terlaris' => $produk_terlaris,
            'produk_batal' => $produk_batal
        ]);
    }
}
