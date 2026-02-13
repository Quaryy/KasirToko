@extends('layouts.main', ['title' => 'Kategori'])
@section('title-content')
    <i class="fas fa-list mr-2"></i>
    Kategori
@endsection
@section('content')
<div class="row">
    <div class="col-x1-4 col-lg-6">
        <form method="POST" action="{{ route('kategori.store') }}" class="card card-orange caerd-outlane">
            <div class="card-header">
                <h3 class="card-title">Buat Kategori Baru</h3>
            </div>
            <div class="card-body">
                @csrf
                <div class="form-group">
                    <label>Nama Kategori</label>
                    <x-input name="nama_kategori" type="text" />
                </div>
            </div>
            <div class="card-footer form-inlane">
                <button type="submit" class="btn btn-primary">
                    Simpan Kategori
                </button>
                <a href="{{ route('kategori.index') }}" class="btn btn-secondary ml-auto">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection