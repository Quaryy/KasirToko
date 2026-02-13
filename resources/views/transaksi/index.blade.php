@extends('layouts.main', ['title' => 'Transaksi'])
@section('title-content')
    <i class="fas fa-cash-register mr-2"></i>
    Transaksi
@endsection

@section('content')
    @if (session('store') == 'success')
        <x-alert type="success">
            <strong>Berhasil dibuat!</strong> Transaksi berhasil dibuat.
        </x-alert>
    @endif

    <div class="card card-orange card-outline">
        <div class="card-header form-inline">
            <a href="{{ route('transaksi.create') }}" class="btn btn-primary">
                <i class="fas fa-plus mr-2"></i> Buat Transaksi Baru
            </a>

            {{-- tombol filter urutan --}}
            <div class="ml-3">
                <a href="{{ request()->fullUrlWithQuery(['sort' => 'desc']) }}"
                    class="btn btn-outline-primary btn-sm {{ request('sort') == 'desc' ? 'active' : '' }}">
                    <i class="fas fa-arrow-down"></i> Data Terbaru
                </a>
                <a href="{{ request()->fullUrlWithQuery(['sort' => 'asc']) }}"
                    class="btn btn-outline-primary btn-sm {{ request('sort') == 'asc' ? 'active' : '' }}">
                    <i class="fas fa-arrow-up"></i> Data Lama
                </a>
            </div>

            <form action="?" method="get" class="ml-auto">
                <div class="input-group">
                    <input type="text" class="form-control" name="search" value="{{ request()->search }}"
                        placeholder="Nomor Transaksi">
                    <div class="input-group-append">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <div class="card-body p-0">
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nomor Transaksi</th>
                        <th>Pelanggan</th>
                        <th>Kasir</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @if ($penjualans->isEmpty())
                        <tr>
                            <td colspan="9" class="text-center text-muted">
                                @if (request()->filled('search'))
                                    Transaksi dengan kata kunci "<strong>{{ request()->search }}</strong>" tidak ditemukan.
                                @else
                                    Belum ada data pelanggan.
                                @endif
                            </td>
                        </tr>
                    @else
                        @foreach ($penjualans as $key => $penjualan)
                            <tr>
                                <td>{{ $penjualans->firstItem() + $key }}</td>
                                <td>{{ $penjualan->nomor_transaksi }}</td>
                                <td>{{ $penjualan->nama_pelanggan }}</td>
                                <td>{{ $penjualan->nama_kasir }}</td>
                                <td>{{ $penjualan->total }}</td>
                                <td>
                                    @php
                                        $iconStatus = $penjualan->status == 'selesai' ? 'fa-check text-success' : 'fa-times text-danger';
                                    @endphp
                                    <i class="fas {{ $iconStatus }}"></i>
                                </td>
                                <td>{{ date('d/m/Y H:i:s', strtotime($penjualan->tanggal)) }}</td>
                                <td class="text-right">
                                    <a href="{{ route('transaksi.show', [
                                        'transaksi' => $penjualan->id,
                                    ]) }}"
                                        class="btn btn-xs btn-success">
                                        <i class="fas fa-file-invoice mr-1"></i> Invoice
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    @endif
                </tbody>
            </table>
        </div>

        <div class="card-footer">
            {{ $penjualans->appends(request()->query())->links('vendor.pagination.bootstrap-4') }}
        </div>
    </div>
@endsection
