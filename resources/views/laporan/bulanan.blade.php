@extends('layouts.laporan', ['title' => 'Laporan Bulanan'])
@section('content')
    <h1 class="text-center mb-4">Laporan Bulanan</h1>

    <p class="text-center"><strong>Bulan :</strong> {{ $bulan }} {{ request()->tahun }}</p>

    {{-- Tabel Transaksi Bulanan --}}
    <h3 class="mt-4 mb-3 text-center">📊 Ringkasan Transaksi</h3>
    <div class="table-responsive">
        <table class="table table-bordered table-striped table-sm align-middle">
            <thead class="table-secondary text-center">
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Jumlah Transaksi</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($penjualan as $key => $row)
                <tr>
                    <td class="text-center">{{ $key + 1 }}</td>
                    <td class="text-center">{{ $row->tgl }}</td>
                    <td class="text-center">{{ $row->jumlah_transaksi }}</td>
                    <td class="text-end">Rp {{ number_format($row->jumlah_total, 0, ',', '.') }},-</td>
                </tr>
                @endforeach
            </tbody>
            <tfoot class="table-light">
                <tr>
                    <th colspan="3" class="text-end">Jumlah Total</th>
                    <th class="text-end">Rp {{ number_format($penjualan->sum('jumlah_total'), 0, ',', '.') }},-</th>
                </tr>
            </tfoot>
        </table>
    </div>

    {{-- Tabel Produk Terlaris Bulanan --}}
    <h3 class="mt-5 mb-3 text-center">🏆 Produk Terlaris Bulan {{ $bulan }}</h3>
    <div class="table-responsive">
        <table class="table table-bordered table-striped table-sm align-middle">
            <thead class="table-secondary text-center">
                <tr>
                    <th>No</th>
                    <th>Nama Produk</th>
                    <th>Jumlah Terjual</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($produk_terlaris as $key => $row)
                <tr>
                    <td class="text-center">{{ $key + 1 }}</td>
                    <td>{{ $row->nama_produk }}</td>
                    <td class="text-center">{{ $row->jumlah }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="3" class="text-center text-muted">Belum ada produk terjual pada bulan ini</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Tabel Produk dari Transaksi Batal --}}
    <h3 class="mt-5 mb-3 text-center text-danger">❌ Produk dari Transaksi Batal Bulan {{ $bulan }}</h3>
    <div class="table-responsive">
        <table class="table table-bordered table-striped table-sm align-middle">
            <thead class="table-secondary text-center">
                <tr>
                    <th>No</th>
                    <th>Nama Produk</th>
                    <th>Nama Pelanggan</th>
                    <th>Jumlah</th>
                    <th>Alasan Batal</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($produk_batal as $key => $row)
                <tr>
                    <td class="text-center">{{ $key + 1 }}</td>
                    <td>{{ $row->nama_produk }}</td>
                    <td>{{ $row->nama_pelanggan }}</td>
                    <td class="text-center">{{ $row->jumlah }}</td>
                    <td>{{ $row->alasan_batal ?? '-' }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-muted">Tidak ada produk batal pada bulan ini</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Tabel Pajak Per Produk --}}
    <h3 class="mt-5 mb-3 text-center">💰 Data Pajak Produk Bulan {{ $bulan }}</h3>
    <div class="table-responsive">
        <table class="table table-bordered table-striped table-sm align-middle">
            <thead class="table-secondary text-center">
                <tr>
                    <th>No</th>
                    <th>Nama Produk</th>
                    <th>Jumlah Terjual</th>
                    <th>Total Penjualan</th>
                    <th>Pajak (10%)</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>
                @php $total_pajak = 0; @endphp
                @forelse ($produk_terlaris as $key => $produk)
                    @php
                        $total = ($produk->jumlah ?? 0) * ($produk->harga ?? 0);
                        $pajak = $total * 0.1;
                        $total_pajak += $pajak;
                    @endphp
                    <tr>
                        <td class="text-center">{{ $key+1 }}</td>
                        <td>{{ $produk->nama_produk }}</td>
                        <td class="text-center">{{ $produk->jumlah }}</td>
                        <td class="text-end">Rp {{ number_format($total, 0, ',', '.') }},-</td>
                        <td class="text-end">Rp {{ number_format($pajak, 0, ',', '.') }},-</td>
                        <td class="text-center">
                            @if($produk->jumlah > 0)
                                Untung
                            @else
                                Rugi
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted">Tidak ada data pajak pada bulan ini</td>
                    </tr>
                @endforelse
            </tbody>
            <tfoot class="table-light">
                <tr>
                    <th colspan="4" class="text-end">Total Pajak Keseluruhan</th>
                    <th colspan="2" class="text-end">Rp {{ number_format($total_pajak, 0, ',', '.') }},-</th>
                </tr>
            </tfoot>
        </table>
    </div>

    <p class="mt-4"><strong>Keterangan:</strong> Pajak dihitung sebesar <code>10%</code> dari total penjualan produk yang berhasil terjual (tidak termasuk transaksi batal).</p>
@endsection
