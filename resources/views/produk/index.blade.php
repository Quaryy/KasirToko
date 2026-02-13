@extends('layouts.main', ['title' => 'Produk'])
@section('title-content')
 <i class="fas fa-box-open mr-2"></i>
 Produk
@endsection

@section('content')
    @if (session('store') == 'success')
        <x-alert type="success">
            <strong>Berhasil dibuat!</strong> Produk berhasil dibuat.
        </x-alert>
    @endif

    @if (session('update') == 'success')
        <x-alert type="success">
            <strong>Berhasil diupdate!</strong> Produk berhasil diupdate.
        </x-alert>
    @endif

    @if (session('destroy') == 'success')
        <x-alert type="success">
            <strong>Berhasil dihapus!</strong> Produk berhasil dihapus.
        </x-alert>
    @endif

    <div class="card card-orange card-outline">
        <div class="card-header form-inline">
            <a href="{{ route('produk.create') }}" class="btn btn-primary">
                <i class="fas fa-plus mr-2"></i> Tambah
            </a>
            <form action="?" method="get" class="ml-auto d-flex">
                <div class="input-group mr-2">
                    <input type="text" class="form-control" name="search" value="{{ request()->search }}"
                        placeholder="Kode, Nama Produk, atau Kategori">
                </div>
                <div class="input-group mr-2">
                    <select name="kategori" class="form-control">
                        <option value="">-- Semua Kategori --</option>
                        @foreach($kategoris as $kategori)
                            <option value="{{ $kategori->nama_kategori }}" {{ request()->kategori == $kategori->nama_kategori ? 'selected' : '' }}>
                                {{ $kategori->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-search"></i> Cari
                </button>
            </form>
        </div>
        <div class="card-body p-0">
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Kode</th>
                        <th>Nama Produk</th>
                        <th>Kategori</th>
                        <th>Harga Produk</th>
                        <th>Diskon</th>
                        <th>Harga Jual</th>
                        <th>Stok</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @if ($produks->isEmpty())
                        <tr>
                            <td colspan="9" class="text-center text-muted">
                                @if (request()->filled('search') || request()->filled('kategori'))
                                    Produk dengan kata kunci "<strong>{{ request()->search ?? request()->kategori }}</strong>" tidak ditemukan.
                                @else
                                    Belum ada data produk.
                                @endif
                            </td>
                        </tr>
                    @else
                        @foreach ($produks as $key => $produk)
                            <tr>
                                <td>{{ $produks->firstItem() + $key }}</td>
                                <td>{{ $produk->kode_produk }}</td>
                                <td>{{ $produk->nama_produk }}</td>
                                <td>{{ $produk->nama_kategori }}</td>
                                <td>{{ $produk->harga_produk }}</td>
                                <td>{{ $produk->diskon }}%</td>
                                <td>{{ $produk->harga }}</td>
                                <td>{{ $produk->stok }}</td>
                                <td class="text-right">
                                    <a href="{{ route('produk.edit', ['produk' => $produk->id]) }}"
                                        class="btn btn-xs text-success p-0 mr-1">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <button type="button" data-toggle="modal" data-target="#modalDelete"
                                        data-url="{{ route('produk.destroy', ['produk' => $produk->id]) }}"
                                        class="btn btn-xs text-danger p-0 btn-delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    @endif
                </tbody>
            </table>
        </div>
        <div class="card-footer">
            {{ $produks->links('vendor.pagination.bootstrap-4') }}
        </div>
    </div>
@endsection

@push('modals')
    <x-modal-delete />
@endpush

@push('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function () {
        let alerts = document.querySelectorAll('.alert');
        alerts.forEach(function(alert) {
            setTimeout(() => {
                alert.classList.add('fade');
                setTimeout(() => alert.remove(), 500);
            }, 4000); // hilang otomatis 4 detik
        });
    });
</script>
@endpush
