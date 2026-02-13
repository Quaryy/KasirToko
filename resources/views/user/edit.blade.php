@extends('layouts.main', ['title' => 'User'])

@section('title-content')
    <i class="fas fa-user-tie mr-2"></i>
    User
@endsection

@section('content')
<div class="row">
    <div class="col-xl-4 col-lg-6">
        <form method="POST" class="card card-orange card-outline" action="{{ route('user.update', ['user' => $user->id]) }}">
            @csrf
            @method('PUT')

            <div class="card-header">
                <h3 class="card-title">Ubah User</h3>
            </div>

            <div class="card-body">
                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <x-input name="name" type="text" :value="$user->name" />
                </div>

                <div class="form-group">
                    <label>Username</label>
                    <x-input name="username" type="text" :value="$user->username" />
                </div>

                <div class="form-group">
                    <label>Role / Peran</label>
                    <x-select name="role" :value="$user->role" :options="[['', 'Pilih'], ['petugas', 'Petugas'], ['admin', 'Administrator']]" />
                </div>

                <div class="form-group">
                    <label>Password Baru</label>
                    <input name="password_baru" id="password_baru" type="password" class="form-control">
                    <ul class="mt-2 small" id="password-rules" style="display:none;">
                        <li id="rule-length" class="text-danger">Minimal 8 karakter</li>
                        <li id="rule-uppercase" class="text-danger">Mengandung huruf besar (A-Z)</li>
                        <li id="rule-lowercase" class="text-danger">Mengandung huruf kecil (a-z)</li>
                        <li id="rule-number" class="text-danger">Mengandung angka (0-9)</li>
                        <li id="rule-symbol" class="text-danger">Mengandung simbol (@ $ ! % * ? &)</li>
                    </ul>
                </div>

                <div class="form-group">
                    <label>Konfirmasi Password Baru</label>
                    <input name="password_baru_confirmation" id="password_baru_confirmation" type="password" class="form-control">
                    <small id="match-status" class="d-block mt-2 text-danger" style="display:none;">Password belum sama</small>
                </div>
            </div>

            <div class="card-footer form-inline">
                <button type="submit" class="btn btn-primary">
                    Update User
                </button>
                <a href="{{ route('user.index') }}" class="btn btn-secondary ml-auto">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    const passwordInput = document.getElementById('password_baru');
    const confirmInput = document.getElementById('password_baru_confirmation');

    const rules = {
        length: document.getElementById('rule-length'),
        uppercase: document.getElementById('rule-uppercase'),
        lowercase: document.getElementById('rule-lowercase'),
        number: document.getElementById('rule-number'),
        symbol: document.getElementById('rule-symbol'),
    };

    const rulesList = document.getElementById('password-rules');
    const matchStatus = document.getElementById('match-status');

    function validatePassword() {
        const val = passwordInput.value;

        // Tampilkan rules hanya jika ada isi
        rulesList.style.display = val.length > 0 ? 'block' : 'none';
        matchStatus.style.display = confirmInput.value.length > 0 ? 'block' : 'none';

        // Validasi aturan password
        rules.length.className = val.length >= 8 ? 'text-success' : 'text-danger';
        rules.uppercase.className = /[A-Z]/.test(val) ? 'text-success' : 'text-danger';
        rules.lowercase.className = /[a-z]/.test(val) ? 'text-success' : 'text-danger';
        rules.number.className = /[0-9]/.test(val) ? 'text-success' : 'text-danger';
        rules.symbol.className = /[@$!%*?&]/.test(val) ? 'text-success' : 'text-danger';

        // Cek kecocokan password baru dan konfirmasi
        const match = val === confirmInput.value && val.length > 0;
        matchStatus.textContent = match ? 'Password sudah sama' : 'Password belum sama';
        matchStatus.className = match ? 'd-block mt-2 text-success' : 'd-block mt-2 text-danger';
    }

    passwordInput.addEventListener('input', validatePassword);
    confirmInput.addEventListener('input', validatePassword);
</script>
@endpush
@endsection
