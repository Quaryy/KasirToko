@extends('layouts.laporan',['title'=>'Laporan Harian'])
@section('content')

<h1 class="text-center mb-4">Laporan Harian</h1>

<p class="text-center"><strong>Tanggal :</strong> {{ date('d/m/Y', strtotime(request()->tanggal)) }}</p>

{{-- Tabel Transaksi Harian --}}
<h3 class="mt-4 mb-3 text-center">📋 Daftar Transaksi</h3>
<div class="table-responsive">
    <table class="table table-bordered table-striped table-sm align-middle">
        <thead class="table-secondary text-center">
            <tr>
                <th>No</th>
                <th>No. Transaksi</th>
                <th>Nama Pelanggan</th>
                <th>Kasir</th>
                <th>Status</th>
                <th>Waktu</th>
                <th>Total</th>
                <th>Alasan Batal</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($penjualan as $key => $row)
            <tr>
                <td class="text-center">{{ $key + 1 }}</td>
                <td class="text-center">{{ $row->nomor_transaksi }}</td>
                <td>{{ $row->nama_pelanggan }}</td>
                <td>{{ $row->name_kasir }}</td>
                <td class="text-center">{{ ucwords($row->status) }}</td>
                <td class="text-center">{{ date('H:i:s', strtotime($row->tanggal)) }}</td>
                <td class="text-end">
                    @if(strtolower($row->status) == 'batal')
                        <del class="text-danger">Rp {{ number_format($row->total, 0, ',', '.') }}</del>
                    @else
                        Rp {{ number_format($row->total, 0, ',', '.') }}
                    @endif
                </td>
                <td>
                    @if(strtolower($row->status) == 'batal')
                        {{ $row->alasan_batal ?? '-' }}
                    @else
                        -
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
        <tfoot class="table-light">
            <tr>
                <th colspan="6" class="text-end">Jumlah Total</th>
                <th class="text-end">
                    Rp {{ number_format($penjualan->where('status', '!=', 'batal')->sum('total'), 0, ',', '.') }}
                </th>
                <th>-</th>
            </tr>
        </tfoot>
    </table>
</div>

{{-- Tabel Produk Terlaris Harian --}}
<h3 class="mt-5 mb-3 text-center">🏆 Produk Terlaris</h3>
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
            @forelse ($produk_terlaris as $key => $produk)
            <tr>
                <td class="text-center">{{ $key+1 }}</td>
                <td>{{ $produk->nama_produk }}</td>
                <td class="text-center">{{ $produk->jumlah }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="3" class="text-center text-muted">Tidak ada produk terjual pada tanggal ini</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- Tabel Pajak Per Produk --}}
<h3 class="mt-5 mb-3 text-center">💰 Data Pajak Produk</h3>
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
                    <td class="text-end">Rp {{ number_format($total, 0, ',', '.') }}</td>
                    <td class="text-end">Rp {{ number_format($pajak, 0, ',', '.') }}</td>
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
                    <td colspan="6" class="text-center text-muted">Tidak ada data pajak pada tanggal ini</td>
                </tr>
            @endforelse
        </tbody>
        <tfoot class="table-light">
            <tr>
                <th colspan="4" class="text-end">Total Pajak Keseluruhan</th>
                <th colspan="2" class="text-end">Rp {{ number_format($total_pajak, 0, ',', '.') }}</th>
            </tr>
        </tfoot>
    </table>
</div>

<p class="mt-4"><strong>Keterangan:</strong> Pajak dihitung sebesar <code>10%</code> dari total penjualan produk yang berhasil terjual (tidak termasuk transaksi batal).</p>

@endsection
