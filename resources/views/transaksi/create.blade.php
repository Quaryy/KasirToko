@extends('layouts.main', ['title' => 'Transaksi'])

@section('title-content')
    <i class="fas fa-cash-register mr-2"></i>
    Transaksi
@endsection

@section('content')

{{-- ALERT SUCCESS --}}
@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show auto-dismiss" role="alert">
        <strong>Berhasil!</strong> {{ session('success') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
@endif

{{-- ALERT ERROR --}}
@if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show auto-dismiss" role="alert">
        <strong>Gagal!</strong> {{ session('error') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
@endif

<div class="row">
    <div class="col-4">
        @include('transaksi.form-code')
        <div class="card card-orange card-outline card-tabs">
            <div class="card-header p-0 pt-1 border-bottom-0">
                <ul class="nav nav-tabs" id="cari-tab" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" id="cari-produk-tab" data-toggle="pill"
                           href="#cari-produk" role="tab">
                            Cari Produk
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="cari-pelanggan-tab" data-toggle="pill"
                           href="#cari-pelanggan" role="tab">
                            Cari Pelanggan
                        </a>
                    </li>
                </ul>
            </div>
            <div class="card-body">
                <div class="tab-content" id="cari-tabContent">
                    <div class="tab-pane fade active show" id="cari-produk" role="tabpanel">
                        @include('transaksi.cari-produk')
                    </div>
                    <div class="tab-pane fade" id="cari-pelanggan" role="tabpanel">
                        @include('transaksi.cari-pelanggan')
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col">
        @include('transaksi.form-cart')
    </div>
</div>
@endsection

@push('scripts')
<script>
    // auto hilang setelah 3 detik, tapi tombol ❌ tetap ada
    setTimeout(() => {
        document.querySelectorAll('.auto-dismiss').forEach(el => {
            if (el.classList.contains('show')) {
                el.classList.remove('show');   // hilangkan kelas show (fade out)
                setTimeout(() => el.remove(), 500); // hapus dari DOM setelah animasi
            }
        });
    }, 3000); // 3 detik

    // --- Tambahan untuk format old('cash') jadi Rupiah ---
    function formatRupiah(angka) {
        return 'Rp ' + angka.replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    }

    document.addEventListener("DOMContentLoaded", function() {
        const cashDisplay = document.getElementById('cash_display');
        const cashHidden = document.getElementById('cash');
        if (cashDisplay && cashHidden && cashHidden.value) {
            cashDisplay.value = formatRupiah(cashHidden.value);
        }
    });
</script>
@endpush
