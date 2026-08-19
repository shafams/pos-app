@extends('layouts.app')

@section('content')
<div class="row">
    <!-- Katalog Produk -->
    <div class="col-md-7">
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white fw-bold">Pilih Produk</div>
            <div class="card-body">
                <div class="row">
                    @forelse($products as $p)
                    <div class="col-md-4 mb-3">
                        <div class="card h-100 border text-center p-2">
                            <h6 class="fw-bold text-truncate">{{ $p->nama_produk }}</h6>
                            <p class="text-primary fw-bold mb-1">Rp {{ number_format($p->harga) }}</p>
                            <small class="text-muted mb-2">Stok: {{ $p->stok }}</small>
                            <button class="btn btn-sm btn-outline-primary" 
                                onclick="addToCart({{ $p->id }}, '{{ $p->nama_produk }}', {{ $p->harga }}, {{ $p->stok }})">
                                + Tambah
                            </button>
                        </div>
                    </div>
                    @empty
                    <p class="text-muted text-center">Tidak ada produk tersedia.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- Keranjang & Form Bayar -->
    <div class="col-md-5">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white fw-bold">Keranjang Belanja</div>
            <div class="card-body">
                <form action="{{ route('transactions.store') }}" method="POST">
                    @csrf
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th>Qty</th>
                                <th>Subtotal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="cartTable">
                            <!-- Items ditambahkan via JavaScript -->
                        </tbody>
                    </table>
                    <hr>
                    <div class="d-flex justify-content-between fw-bold fs-5 mb-3">
                        <span>Total:</span>
                        <span id="totalText">Rp 0</span>
                    </div>

                    <div class="mb-3">
                        <label class="fw-bold">Nominal Pembayaran (Rp)</label>
                        <input type="number" name="bayar" class="form-control form-control-lg" required min="1">
                    </div>

                    <button type="submit" class="btn btn-success btn-lg w-100">Bayar Transaksi</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
let cart = [];

function addToCart(id, name, price, maxStock) {
    let item = cart.find(i => i.product_id === id);
    if (item) {
        if (item.jumlah < maxStock) {
            item.jumlah++;
            item.subtotal = item.jumlah * price;
        } else {
            alert('Stok tidak mencukupi!');
        }
    } else {
        cart.push({ product_id: id, name: name, price: price, jumlah: 1, subtotal: price });
    }
    renderCart();
}

function removeFromCart(index) {
    cart.splice(index, 1);
    renderCart();
}

function renderCart() {
    let tbody = document.getElementById('cartTable');
    let totalText = document.getElementById('totalText');
    tbody.innerHTML = '';
    let total = 0;

    cart.forEach((item, index) => {
        total += item.subtotal;
        tbody.innerHTML += `
            <tr>
                <td>${item.name}</td>
                <td>${item.jumlah}</td>
                <td>Rp ${item.subtotal.toLocaleString()}</td>
                <td><button type="button" class="btn btn-sm btn-danger" onclick="removeFromCart(${index})">x</button></td>
                <input type="hidden" name="cart[${index}][product_id]" value="${item.product_id}">
                <input type="hidden" name="cart[${index}][jumlah]" value="${item.jumlah}">
                <input type="hidden" name="cart[${index}][subtotal]" value="${item.subtotal}">
            </tr>
        `;
    });

    totalText.innerText = 'Rp ' + total.toLocaleString();
}
</script>
@endsection