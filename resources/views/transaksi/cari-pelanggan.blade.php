<form action="" method="get" id="formCariPelanggan">
    <div class="input-group">
        <input type="text" class="form-control" placeholder="Nama Pelanggan" id="searchPelanggan" autocomplete="off">
        <div class="input-group-append">
            <button type="submit" class="btn btn-primary">
                Cari
            </button>
            <button type="button" class="btn btn-secondary" onclick="addPelanggan('biasa')">
                Pelanggan Biasa
            </button>
        </div>
    </div>
</form>

<table class="table table-sm mt-3">
    <thead>
        <tr>
            <th colspan="2" class="border-0">Hasil Pencarian :</th>
        </tr>
    </thead>
    <tbody id="resultPelanggan"></tbody>
</table>

@push('scripts')
<script>
    $(function() {
        // cari manual pakai tombol
        $('#formCariPelanggan').submit(function(e) {
            e.preventDefault();
            const search = $('#searchPelanggan').val();
            if (search.length >= 2) {
                fetchCariPelanggan(search);
            }
        });

        // pencarian otomatis saat ketik
        $('#searchPelanggan').on('keyup', function() {
            const search = $(this).val();
            if (search.length >= 2) {
                fetchCariPelanggan(search);
            } else {
                $('#resultPelanggan').html('');
            }
        });
    });

    function fetchCariPelanggan(search) {
        $.getJSON("/transaksi/pelanggan", { search: search }, function(response) {
            $('#resultPelanggan').html('');
            if (response.length === 0) {
                $('#resultPelanggan').append(`<tr><td colspan="2">Tidak ada hasil</td></tr>`);
            } else {
                response.forEach(item => {
                    addResultPelanggan(item, search);
                });
            }
        });
    }

    function addResultPelanggan(item, keyword) {
        const { id, nama } = item;

        // highlight keyword di nama pelanggan
        const regex = new RegExp(`(${keyword})`, "gi");
        const highlighted = nama.replace(regex, "<b>$1</b>");

        const btn = `<button type="button" class="btn btn-xs btn-success" onclick="addPelanggan(${id})">
            Pilih
        </button>`;

        const row = `<tr>
            <td>${highlighted}</td>
            <td class="text-right">${btn}</td>
        </tr>`;
        $('#resultPelanggan').append(row);
    }

    function addPelanggan(id) {
        $.post("/transaksi/pelanggan", { id: id }, function(response) {
            fetchCart();
        }, "json");
    }
</script>
@endpush
