@extends('layouts.main', ['title' => 'Invoice'])

@section('title-content')
    <i class="fas fa-file-invoice mr-2"></i>
    Invoice
@endsection

@section('content')
    @if (session('destroy') == 'success')
        <x-alert type="success">
            <strong>Berhasil dibatalkan!</strong> Transaksi berhasil dibatalkan.
        </x-alert>
    @endif

    <div class="card card-orange card-outline">
        <div class="card-header">
            <div class="row">
                <div class="col">
                    <p>No. Transaksi : {{ $penjualan->nomor_transaksi }}</p>
                    <p>Nama Pelanggan : {{ $pelanggan->nama }}</p>
                    <p>No. Telepon : {{ $pelanggan->nomor_tlpn }}</p>
                    <p>Alamat : {{ $pelanggan->alamat }}</p>
                </div>
                <div class="col">
                    <p>Tgl. Transaksi : {{ date('d/m/Y H:i:s', strtotime($penjualan->tanggal)) }}</p>
                    <p>Kasir : {{ $user->name }}</p>
                    <p>
                        Status :
                        @if ($penjualan->status == 'selesai')
                            <span class="badge badge-success">Selesai</span>
                        @endif
                        @if ($penjualan->status == 'batal')
                            <span class="badge badge-danger">Dibatalkan</span>
                        @endif
                    </p>
                    @if ($penjualan->status == 'batal' && $penjualan->alasan_batal)
                        <p><strong>Alasan Batal :</strong> {{ $penjualan->alasan_batal }}</p>
                    @endif
                </div>
            </div>
        </div>

        <div class="card-body p-0">
            <table class="table table-striped table-bordered">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nama Produk</th>
                        <th>Qty</th>
                        <th>Harga Awal</th>
                        <th>Diskon</th>
                        <th>Harga</th>
                        <th>Sub Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($detilPenjualan as $key => $item)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>{{ $item->nama_produk }}</td>
                            <td>{{ $item->jumlah }}</td>
                            {{-- Harga Awal --}}
                            <td>
                                @if ($item->diskon > 0)
                                    <span style="text-decoration: line-through; color: red;">
                                        {{ number_format($item->harga_produk, 0, ',', '.') }}
                                    </span>
                                @else
                                    {{ number_format($item->harga_produk, 0, ',', '.') }}
                                @endif
                            </td>

                            {{-- Diskon --}}
                            <td>
                                @if ($item->diskon > 0)
                                    {{ $item->diskon }}%
                                @else
                                    -
                                @endif
                            </td>
                            {{-- Harga Setelah Diskon --}}
                            <td>
                                @if ($item->diskon > 0)
                                    {{ number_format($item->harga, 0, ',', '.') }}
                                @else
                                    {{ number_format($item->harga_produk, 0, ',', '.') }}
                                @endif
                            </td>
                            {{-- Sub Total --}}
                            <td>{{ number_format($item->subtotal, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @php
            $subtotal = $penjualan->subtotal;
            $pajak = $subtotal * 0.10;
            $total = $subtotal + $pajak;
            $tunai = $penjualan->tunai;
            $kembalian = $tunai - $total;
        @endphp

        <div class="card-body">
            <div class="row">
                <div class="col-6 offset-6 text-right">
                    <p>Sub Total : {{ number_format($subtotal, 0, ',', '.') }}</p>
                    <p>Pajak 10% : {{ number_format($pajak, 0, ',', '.') }}</p>
                    <p>Total : {{ number_format($total, 0, ',', '.') }}</p>
                    <p>Cash : {{ number_format($tunai, 0, ',', '.') }}</p>
                    <p>Kembalian : {{ number_format($kembalian, 0, ',', '.') }}</p>
                </div>
            </div>
        </div>

        <div class="card-footer form-inline">
            <a href="{{ route('transaksi.index') }}" class="btn btn-secondary mr-2">Ke Transaksi</a>
            
            @if ($penjualan->status == 'selesai')
                <button type="button" class="btn btn-danger ml-auto mr-2" data-toggle="modal" data-target="#modalBatal">
                    Dibatalkan
                </button>
            @endif

            <a target="_blank" href="{{ route('transaksi.cetak', ['transaksi' => $penjualan->id]) }}"
               class="btn btn-primary @if ($penjualan->status == 'batal') ml-auto @endif">
                <i class="fas fa-print mr-2"></i> Cetak
            </a>
        </div>
    </div>
@endsection

@push('modals')
    <div class="modal fade" id="modalBatal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Batalkan Transaksi</h5>
                    <button type="button" class="close" data-dismiss="modal">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{ route('transaksi.destroy', ['transaksi' => $penjualan->id]) }}"
                      method="post"
                      id="formBatal">
                    @csrf
                    @method('DELETE')
                    <div class="modal-body">
                        <p>Apakah yakin akan membatalkan transaksi ini?</p>
                        <div class="form-group">
                            <label for="alasan_batal">Alasan Pembatalan</label>
                            <textarea name="alasan_batal" id="alasan_batal" class="form-control" rows="3" required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                        <button type="submit" class="btn btn-danger">Ya, Batalkan!</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endpush
