
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Pesanan | TellHer Admin</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, sans-serif;
            background: #faf8f5;
            color: #39343a;
        }

        .container {
            max-width: 1050px;
            margin: 40px auto;
            padding: 20px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
            flex-wrap: wrap;
        }

        h1 {
            font-size: 26px;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #888;
            font-size: 14px;
        }

        .card {
            background: white;
            border: 1px solid #eee5e5;
            border-radius: 14px;
            padding: 25px;
            margin-bottom: 20px;
        }

        h2 {
            font-size: 18px;
            margin-bottom: 20px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .full {
            grid-column: 1 / -1;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        input, select, textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #e4dddd;
            border-radius: 8px;
            font-size: 14px;
            background: white;
            color: #39343a;
        }

        textarea {
            min-height: 100px;
            resize: vertical;
        }

        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: #c995a0;
        }

        .product-row {
            display: grid;
            grid-template-columns: 2fr 100px 140px 45px;
            gap: 12px;
            align-items: end;
            margin-bottom: 15px;
        }

        .product-row label {
            font-size: 12px;
        }

        .remove-btn {
            height: 42px;
            border: none;
            background: #f9e8e9;
            color: #a34e60;
            border-radius: 8px;
            cursor: pointer;
            font-size: 18px;
        }

        .add-btn {
            border: 1px solid #c995a0;
            color: #a66f7c;
            background: white;
            padding: 11px 16px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
        }

        .add-btn:hover {
            background: #fbf1f2;
        }

        .summary {
            background: #faf8f5;
            border-radius: 10px;
            padding: 20px;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 15px;
            font-size: 14px;
        }

        .summary-row.total {
            border-top: 1px solid #e4dddd;
            padding-top: 15px;
            font-weight: bold;
            font-size: 18px;
        }

        .actions {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            margin-top: 25px;
        }

        .btn {
            padding: 12px 20px;
            border-radius: 8px;
            text-decoration: none;
            cursor: pointer;
            border: none;
            font-weight: bold;
            font-size: 14px;
        }

        .btn-back {
            background: #eee;
            color: #555;
        }

        .btn-save {
            background: #c995a0;
            color: white;
        }

        .btn-save:hover {
            background: #b67e8a;
        }

        .alert {
            background: #fff0f0;
            color: #a33;
            border: 1px solid #f0d0d0;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .stock-info {
            font-size: 11px;
            color: #888;
            margin-top: 5px;
        }

        @media(max-width: 700px) {
            .container {
                margin: 15px auto;
                padding: 12px;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .full {
                grid-column: auto;
            }

            .product-row {
                grid-template-columns: 1fr 1fr;
                border: 1px solid #eee;
                padding: 15px;
                border-radius: 10px;
            }

            .product-row .product-select {
                grid-column: 1 / -1;
            }

            .product-row .remove-btn {
                width: 100%;
            }

            .card {
                padding: 18px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <div>
            <h1>Tambah Pesanan</h1>
            <p class="subtitle">Buat pesanan HerShop melalui admin TellHer</p>
        </div>
    </div>

    @if(session('success'))
        <div class="alert" style="background:#edf8ef;color:#28733b;border-color:#cce8d1;">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert">
            <strong>Pesanan gagal dibuat:</strong>
            <ul style="margin:10px 0 0 20px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.orders.store') }}" method="POST" id="orderForm">
        @csrf

        <div class="card">
            <h2>Informasi Pelanggan</h2>

            <div class="form-grid">

                <div class="form-group full">
                    <label>Pilih Pelanggan</label>
                    <select name="user_id" id="userSelect" required>
                        <option value="">-- Pilih pelanggan --</option>

                        @foreach($users as $user)
                            <option value="{{ $user->id }}"
                                {{ old('user_id') == $user->id ? 'selected' : '' }}>
                                {{ $user->name }} - {{ $user->email }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>Nama Penerima</label>
                    <input type="text"
                        name="recipient"
                        value="{{ old('recipient') }}"
                        placeholder="Nama penerima"
                        required>
                </div>

                <div class="form-group">
                    <label>Nomor Telepon</label>
                    <input type="text"
                        name="phone"
                        value="{{ old('phone') }}"
                        placeholder="08xxxxxxxxxx"
                        required>
                </div>

                <div class="form-group full">
                    <label>Alamat Pengiriman</label>
                    <textarea name="address"
                        placeholder="Alamat lengkap pengiriman"
                        required>{{ old('address') }}</textarea>
                </div>

            </div>
        </div>

        <div class="card">
            <h2>Produk Pesanan</h2>

            <div id="productContainer"></div>

            <button type="button" class="add-btn" id="addProduct">
                + Tambah Produk
            </button>
        </div>

        <div class="card">
            <h2>Informasi Pembayaran</h2>

            <div class="form-grid">

                <div class="form-group">
                    <label>Metode Pembayaran</label>
                    <select name="payment_method">
                        <option value="">Belum ditentukan</option>
                        <option value="Transfer Bank">Transfer Bank</option>
                        <option value="E-Wallet">E-Wallet</option>
                        <option value="COD">COD</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Ongkir (Rp)</label>
                    <input type="number"
                        name="shipping"
                        id="shipping"
                        min="0"
                        value="{{ old('shipping', 0) }}">
                </div>

                <div class="form-group">
                    <label>Diskon (Rp)</label>
                    <input type="number"
                        name="discount"
                        id="discount"
                        min="0"
                        value="{{ old('discount', 0) }}">
                </div>

                <div class="form-group">
                    <label>Packaging Privat</label>
                    <select name="privacy_packaging">
                        <option value="1">Ya</option>
                        <option value="0">Tidak</option>
                    </select>
                </div>

            </div>
        </div>

        <div class="card">
            <h2>Ringkasan Pesanan</h2>

            <div class="summary">
                <div class="summary-row">
                    <span>Subtotal Produk</span>
                    <strong id="subtotalDisplay">Rp 0</strong>
                </div>

                <div class="summary-row">
                    <span>Diskon</span>
                    <strong id="discountDisplay">Rp 0</strong>
                </div>

                <div class="summary-row">
                    <span>Ongkir</span>
                    <strong id="shippingDisplay">Rp 0</strong>
                </div>

                <div class="summary-row total">
                    <span>Total Pembayaran</span>
                    <strong id="totalDisplay">Rp 0</strong>
                </div>
            </div>

            <div class="actions">
                <a href="{{ route('admin.orders.index') }}"
                    class="btn btn-back">
                    Kembali
                </a>

                <button type="submit" class="btn btn-save">
                    Simpan Pesanan
                </button>
            </div>
        </div>

    </form>
</div>

<script>
const products = @json($products);

const container = document.getElementById('productContainer');
const addButton = document.getElementById('addProduct');
const shippingInput = document.getElementById('shipping');
const discountInput = document.getElementById('discount');

let rowIndex = 0;

function formatRupiah(value) {
    return 'Rp ' + new Intl.NumberFormat('id-ID').format(value);
}

function addProductRow(selectedId = '', selectedQty = 1) {

    const index = rowIndex++;

    const row = document.createElement('div');
    row.className = 'product-row';

    let options = `<option value="">-- Pilih produk --</option>`;

    products.forEach(product => {
        options += `
            <option value="${product.id}"
                data-price="${product.price}"
                data-stock="${product.stock}"
                ${selectedId == product.id ? 'selected' : ''}>
                ${product.name} - ${formatRupiah(product.price)}
            </option>
        `;
    });

    row.innerHTML = `
        <div class="product-select">
            <label>Produk</label>
            <select name="items[${index}][product_id]"
                class="product-choice"
                required>
                ${options}
            </select>
            <div class="stock-info stock-label">Stok tersedia: -</div>
        </div>

        <div>
            <label>Jumlah</label>
            <input type="number"
                name="items[${index}][quantity]"
                class="quantity"
                min="1"
                value="${selectedQty}"
                required>
        </div>

        <div>
            <label>Subtotal</label>
            <input type="text"
                class="row-subtotal"
                value="Rp 0"
                readonly>
        </div>

        <div>
            <label>&nbsp;</label>
            <button type="button" class="remove-btn">×</button>
        </div>
    `;

    container.appendChild(row);

    const select = row.querySelector('.product-choice');
    const quantity = row.querySelector('.quantity');
    const stockLabel = row.querySelector('.stock-label');

    function updateRow() {
        const option = select.options[select.selectedIndex];

        if (!option || !option.value) {
            stockLabel.textContent = 'Stok tersedia: -';
            row.querySelector('.row-subtotal').value = 'Rp 0';
            calculateTotal();
            return;
        }

        const stock = Number(option.dataset.stock);
        const price = Number(option.dataset.price);

        stockLabel.textContent = 'Stok tersedia: ' + stock;

        quantity.max = stock;

        if (Number(quantity.value) > stock) {
            quantity.value = stock;
        }

        if (Number(quantity.value) < 1) {
            quantity.value = 1;
        }

        const subtotal = price * Number(quantity.value);

        row.querySelector('.row-subtotal').value =
            formatRupiah(subtotal);

        calculateTotal();
    }

    select.addEventListener('change', updateRow);
    quantity.addEventListener('input', updateRow);

    row.querySelector('.remove-btn').addEventListener('click', function() {
        row.remove();
        calculateTotal();
    });

    updateRow();
}

function calculateTotal() {

    let subtotal = 0;

    document.querySelectorAll('.product-row').forEach(row => {

        const select = row.querySelector('.product-choice');
        const quantity = row.querySelector('.quantity');

        if (!select || !select.value) return;

        const option = select.options[select.selectedIndex];

        const price = Number(option.dataset.price || 0);
        const qty = Number(quantity.value || 0);

        subtotal += price * qty;
    });

    const discount = Number(discountInput.value || 0);
    const shipping = Number(shippingInput.value || 0);

    const total = subtotal - discount + shipping;

    document.getElementById('subtotalDisplay').textContent =
        formatRupiah(subtotal);

    document.getElementById('discountDisplay').textContent =
        formatRupiah(discount);

    document.getElementById('shippingDisplay').textContent =
        formatRupiah(shipping);

    document.getElementById('totalDisplay').textContent =
        formatRupiah(Math.max(total, 0));
}

addButton.addEventListener('click', function() {
    addProductRow();
});

shippingInput.addEventListener('input', calculateTotal);
discountInput.addEventListener('input', calculateTotal);

addProductRow();

document.getElementById('orderForm').addEventListener('submit', function(e) {

    let valid = true;

    document.querySelectorAll('.product-row').forEach(row => {

        const select = row.querySelector('.product-choice');
        const quantity = row.querySelector('.quantity');

        if (!select.value) {
            valid = false;
        }

        const option = select.options[select.selectedIndex];

        if (option && option.value) {
            const stock = Number(option.dataset.stock);

            if (Number(quantity.value) > stock || Number(quantity.value) < 1) {
                valid = false;
            }
        }
    });

    const discount = Number(discountInput.value || 0);

    let subtotal = 0;

    document.querySelectorAll('.product-row').forEach(row => {
        const select = row.querySelector('.product-choice');

        if (!select.value) return;

        const option = select.options[select.selectedIndex];
        const price = Number(option.dataset.price);
        const qty = Number(row.querySelector('.quantity').value);

        subtotal += price * qty;
    });

    if (discount > subtotal) {
        valid = false;
        alert('Diskon tidak boleh melebihi subtotal produk.');
    }

    if (!valid) {
        e.preventDefault();
        alert('Periksa kembali produk dan jumlah pembelian. Stok tidak mencukupi atau produk belum dipilih.');
    }
});
</script>

</body>
</html>
