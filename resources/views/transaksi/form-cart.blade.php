<div class="card card-orange card-outline">
    <div class="card-body">
        <h3 class="m-0 text-right">Rp <span id="totalJumlah">0</span> ,-</h3>
    </div>
</div>

<form action="{{ route('transaksi.store') }}" method="POST" class="card card-orange card-outline">
    @csrf
    <div class="card-body">
        <p class="text-right">Tanggal : {{ $tanggal }}</p>

        <div class="row">
            <div class="col">
                <label>Nama Pelanggan</label>
                <input type="text" id="namaPelanggan" class="form-control @error('pelanggan_id') is-invalid @enderror" disabled>
                @error('pelanggan_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <input type="hidden" name="pelanggan_id" id="pelangganId">
            </div>
            <div class="col">
                <label>Nama Kasir</label>
                <input type="text" class="form-control" value="{{ $nama_kasir }}" disabled>
            </div>
        </div>

        <table class="table table-striped table-hover table-bordered mt-3">
            <thead>
                <tr>
                    <th>Nama Produk</th>
                    <th>Qty</th>
                    <th>Harga Awal</th>
                    <th>Diskon</th>
                    <th>Sub Total</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody id="resultCart">
                <tr>
                    <td colspan="6" class="text-center">Tidak ada data.</td>
                </tr>
            </tbody>
        </table>

        <div class="row mt-3">
            <div class="col-2 offset-6">
                <p>Total</p>
                <p>Pajak 10%</p>
                <p>Total Bayar</p>
            </div>
            <div class="col-4 text-right">
                <p id="subtotal">0</p>
                <p id="taxAmount">0</p>
                <p id="total">0</p>
            </div>
        </div>

        <div class="col-6 offset-6">
            <hr class="mt-0">
            <div class="input-group">
                <div class="input-group-prepend">
                    <span class="input-group-text">Cash</span>
                </div>
                <!-- Input untuk tampilan rupiah -->
                <input type="text" id="cash_display" class="form-control @error('cash') is-invalid @enderror"
                       placeholder="Jumlah Cash" value="{{ old('cash') }}">
                <!-- Input hidden untuk angka mentah -->
                <input type="hidden" name="cash" id="cash" value="{{ old('cash') }}">
            </div>
            <input type="hidden" name="total_bayar" id="totalBayar" />
            @error('cash')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-12 form-inline mt-3">
            <a href="{{ route('transaksi.index') }}" class="btn btn-secondary mr-2">Ke Transaksi</a>
            <a href="{{ route('cart.clear') }}" class="btn btn-danger">Kosongkan</a>
            <button type="submit" class="btn btn-success ml-auto">
                <i class="fas fa-money-bill-wave mr-2"></i> Bayar Transaksi
            </button>
        </div>
    </div>
</form>

@push('scripts')
<script>
$(function () {
    fetchCart();
});

// format angka ke rupiah
function formatRupiah(angka) {
    return 'Rp ' + angka.replace(/\B(?=(\d{3})+(?!\d))/g, ".");
}

const cashDisplay = document.getElementById('cash_display');
const cashHidden = document.getElementById('cash');

// format otomatis saat ketik
if (cashDisplay) {
    cashDisplay.addEventListener('input', function() {
        let value = this.value.replace(/[^0-9]/g, ""); // hanya angka
        if (value) {
            this.value = formatRupiah(value);
            cashHidden.value = value; // angka mentah
        } else {
            this.value = "";
            cashHidden.value = "";
        }
    });
}

function fetchCart() {
    $.getJSON("/cart", function (response) {
        $('#resultCart').empty();

        const { items, subtotal, tax_amount, total, extra_info } = response;
        let subtotalAkhir = subtotal;
        let jumlahDiskon = 0;

        let pajak = subtotalAkhir * 0.10; // hitung pajak setelah diskon
        let finalTotal = subtotalAkhir + pajak;

        $('#subtotal').html(rupiah(subtotal));
        if (jumlahDiskon > 0) {
            $('#subtotal').append(`<br><small class="text-success">Diskon 25%: -${rupiah(jumlahDiskon)}</small>`);
        }
        $('#taxAmount').html(rupiah(pajak));
        $('#total, #totalJumlah').html(rupiah(finalTotal));
        $('#totalBayar').val(finalTotal);

        if (Object.keys(items).length === 0) {
            $('#resultCart').html('<tr><td colspan="6" class="text-center">Tidak ada data.</td></tr>');
        } else {
            for (const property in items) {
                addRow(items[property]);
            }
        }

        if (extra_info?.pelanggan) {
            $('#namaPelanggan').val(extra_info.pelanggan.nama);
            $('#pelangganId').val(extra_info.pelanggan.id);
        }
    });
}

function addRow(item) {
    const { hash, title, quantity, price, total_price, options } = item;
    const { diskon = 0, harga_produk = price } = options;
    const nilaiDiskon = diskon > 0 ? `(${diskon}%)` : "";

    let btn = `
        <input type="number" id="changeValue-${hash}" value="1" min="1" class="form-control form-control-sm d-inline-block" style="width:70px; margin-right:4px;">
        <button type="button" class="btn btn-xs btn-success mr-1" onclick="ePut('${hash}', getChange('${hash}'))">+ Tambah</button>
        <button type="button" class="btn btn-xs btn-primary mr-1" onclick="ePut('${hash}', -getChange('${hash}'))">- Kurang</button>
        <button type="button" class="btn btn-xs btn-warning mr-1" onclick="eSet('${hash}', getChange('${hash}'))">Set</button>
        <button type="button" class="btn btn-xs btn-danger" onclick="eDel('${hash}')"><i class="fas fa-times"></i></button>
    `;

    const row = `<tr id="row-${hash}">
        <td>${title}</td>
        <td>${quantity}</td>
        <td>${rupiah(harga_produk)}</td>
        <td>${nilaiDiskon}</td>
        <td>${rupiah(total_price)}</td>
        <td>${btn}</td>
    </tr>`;

    $('#resultCart').append(row);
}

function getChange(hash) {
    return parseInt(document.getElementById(`changeValue-${hash}`).value) || 1;
}

function rupiah(number) {
    return new Intl.NumberFormat("id-ID").format(number);
}

function ePut(hash, change) {
    $.ajax({
        type: "PUT",
        url: "/cart/" + hash,
        data: { qty: Math.max(1, changeQty(hash, change)) },
        dataType: "json",
        success: fetchCart
    });
}

function eSet(hash, value) {
    $.ajax({
        type: "PUT",
        url: "/cart/" + hash,
        data: { qty: Math.max(1, parseInt(value) || 1) },
        dataType: "json",
        success: fetchCart
    });
}

function eDel(hash) {
    $.ajax({
        type: "DELETE",
        url: "/cart/" + hash,
        dataType: "json",
        success: fetchCart
    });
}

function changeQty(hash, change) {
    let qtyCell = document.querySelector(`#row-${hash} td:nth-child(2)`);
    let currentQty = qtyCell ? parseInt(qtyCell.innerText) : 0;
    return currentQty + change;
}
</script>
@endpush
