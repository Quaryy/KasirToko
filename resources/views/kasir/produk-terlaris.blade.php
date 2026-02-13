@extends('layouts.main', ['title' => 'Produk Terlaris'])

@section('title-content')
    <i class="fas fa-star mr-2"></i> Daftar Produk Terlaris
@endsection

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white text-dark d-flex justify-content-between align-items-center" 
                 style="padding: 1rem 1.25rem; border-bottom: none;">
                <h5 class="mb-0">
                    <i class="fas fa-crown me-2 text-warning"></i> 10 Produk Terlaris
                </h5>
            </div>

            {{-- garis orange --}}
            <div style="border-top: 4px solid orange;"></div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover align-middle">
                        <thead class="table-light">
                            <tr class="text-center">
                                <th style="width: 60px;">No</th>
                                <th>Nama Produk</th>
                                <th>Total Terjual</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($produkTerlaris as $i => $produk)
                            <tr>
                                <td class="text-center">{{ $i+1 }}</td>
                                <td>{{ $produk->nama_produk }}</td>
                                <td class="text-center">{{ $produk->total_terjual }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted">
                                    <em>Belum ada data produk terlaris.</em>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
