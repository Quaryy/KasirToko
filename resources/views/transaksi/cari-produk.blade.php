<form action="" method="get" id="formCariProduk">
    <div class="input-group">
        <input type="text" class="form-control" placeholder="Nama Produk" id="searchProduk" autocomplete="off">
        <div class="input-group-append">
            <button type="submit" class="btn btn-primary">
                Cari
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
    <tbody id="resultProduk"></tbody>
</table>

@push('scripts')
<script>
    $(function() {
        // cari manual pakai tombol
        $('#formCariProduk').submit(function(e) {
            e.preventDefault();
            const search = $('#searchProduk').val();
            if (search.length >= 2) {
                fetchCariProduk(search);
            }
        });

        // pencarian otomatis saat ketik
        $('#searchProduk').on('keyup', function() {
            const search = $(this).val();
            if (search.length >= 2) {
                fetchCariProduk(search);
            } else {
                $('#resultProduk').html('');
            }
        });
    });

    function fetchCariProduk(search) {
        $.getJSON("/transaksi/produk", { search: search }, function(response) {
            $('#resultProduk').html('');
            if (response.length === 0) {
                $('#resultProduk').append(`<tr><td colspan="2">Tidak ada hasil</td></tr>`);
            } else {
                response.forEach(item => {
                    addResultProduk(item, search);
                });
            }
        });
    }

    function addResultProduk(item, keyword) {
        const { nama_produk, kode_produk } = item;

        // highlight keyword di nama produk
        const regex = new RegExp(`(${keyword})`, "gi");
        const highlighted = nama_produk.replace(regex, "<b>$1</b>");

        const btn = `<button type="button"
            class="btn btn-xs btn-success" onclick="addItem('${kode_produk}')">
            Add
        </button>`;

        const row = `<tr>
            <td>${highlighted}</td>
            <td class="text-right">${btn}</td>
        </tr>`;
        
        $('#resultProduk').append(row);
    }
</script>
@endpush
 