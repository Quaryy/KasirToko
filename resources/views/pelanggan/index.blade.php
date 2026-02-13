@extends('layouts.main', ['title' => 'Pelanggan'])

@section('title-content')
    <i class="fas fa-users mr-2"></i>
    Pelanggan
@endsection

@section('content')
    @if (session('store') == 'success')
        <x-alert type="success">
            <strong>Berhasil dibuat!</strong> Pelanggan berhasil dibuat.
        </x-alert>
    @endif

    @if (session('update') == 'success')
        <x-alert type="success">
            <strong>Berhasil diupdate!</strong> Pelanggan berhasil diupdate.
        </x-alert>
    @endif

    @if (session('destroy') == 'success')
        <x-alert type="success">
            <strong>Berhasil dihapus!</strong> Pelanggan berhasil dihapus.
        </x-alert>
    @endif

    <div class="card card-orange card-outline">
        <div class="card-header form-inline">
            <a href="{{ route('pelanggan.create') }}" class="btn btn-primary">
                <i class="fas fa-plus mr-2"></i> Tambah
            </a>
            <div class="ml-auto d-flex" style="width: 300px;">
                <form action="{{ route('pelanggan.index') }}" method="GET" class="ml-auto">
                    <div class="input-group">
                        <input type="text" class="form-control" name="search"
                            value="{{ request()->search }}" placeholder="Nama">
                        <div class="input-group-append">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="card-body p-0">
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Nomor Hp</th>
                        <th>Alamat</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pelanggans as $key => $pelanggan)
                        <tr>
                            <td>{{ $pelanggans->firstItem() + $key }}</td>
                            <td>{{ $pelanggan->nama }}</td>
                            <td>{{ $pelanggan->nomor_tlpn }}</td>
                            <td>{{ $pelanggan->alamat }}</td>
                            <td class="text-right">
                                <a href="{{ route('pelanggan.edit', ['pelanggan' => $pelanggan->id]) }}"
                                    class="btn btn-xs text-success p-0 me-1">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button type="button" class="btn btn-xs text-danger p-0 btn-delete"
                                    data-toggle="modal" data-target="#modalDelete"
                                    data-url="{{ route('pelanggan.destroy', ['pelanggan' => $pelanggan->id]) }}">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted">
                                <em>Tidak ada data pelanggan ditemukan.</em>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="card-footer">
            {{ $pelanggans->links('vendor.pagination.bootstrap-4') }}
        </div>
    </div>
@endsection

@push('modals')
    @include('components.modal-delete')
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(alert => {
            // Delay 3 detik lalu hilang pelan²
            setTimeout(() => {
                alert.style.transition = 'opacity 0.8s ease';
                alert.style.opacity = '0';
                setTimeout(() => {
                    alert.remove();
                }, 800); // tunggu transisi selesai
            }, 3000);
        });
    });
</script>
@endpush
