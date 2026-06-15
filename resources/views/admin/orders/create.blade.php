@extends('layouts.admin')

@section('title', 'Buat Pesanan — Admin Fafa Shop')

@section('breadcrumb')
/ <a href="{{ route('admin.orders.index') }}">Pesanan</a> / <span>Buat Pesanan</span>
@endsection

@section('content')

<h1 style="font-size:1.3rem; font-weight:800; color:#181818; margin-bottom:20px;">Buat Pesanan</h1>

<div style="display:flex; gap:24px; align-items:flex-start;">

    {{-- KIRI: Produk Dipilih + Total --}}
    <div style="width:340px; flex-shrink:0; display:flex; flex-direction:column; gap:16px;">

        <div class="card">
            <h3 style="font-weight:800; margin-bottom:16px;">Produk Dipilih</h3>
            <div id="selected-products" style="display:flex; flex-direction:column; gap:10px; min-height:60px;">
                <p id="empty-msg" style="color:#aaa; font-size:.875rem; text-align:center; padding:20px 0;">Belum ada produk dipilih</p>
            </div>
        </div>

        <div class="card" style="display:flex; justify-content:space-between; align-items:center;">
            <span style="font-weight:700; font-size:.95rem;">Total Harga</span>
            <span id="total-price" style="font-weight:800; font-size:1.1rem; color:#181818;">Rp. 0</span>
        </div>

        <button type="button" onclick="submitOrder()" class="btn-success" style="width:100%; padding:14px; font-size:1rem; border-radius:8px; justify-content:center;">
            Buat Pesanan Sekarang
        </button>
    </div>

    {{-- KANAN: Identitas + Pilih Produk --}}
    <div style="flex:1; display:flex; flex-direction:column; gap:16px;">

        {{-- Identitas Pemesan --}}
        <div class="card">
            <h3 style="font-weight:800; margin-bottom:16px;">Identitas Pemesan</h3>
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px;">
                <div class="form-group" style="margin:0;">
                    <label>Nama</label>
                    <input type="text" id="customer_name" class="form-control" placeholder="Masukkan namamu disini">
                </div>
                <div class="form-group" style="margin:0;">
                    <label>No. Handphone</label>
                    <input type="text" id="customer_phone" class="form-control" placeholder="Masukkan nomor handphone disini">
                </div>
                <div class="form-group" style="margin:0;">
                    <label>Alamat Pemesan</label>
                    <input type="text" id="address" class="form-control" placeholder="Masukkan alamatmu disini">
                </div>
                <div class="form-group" style="margin:0;">
                    <label>Pilih Pengantaran</label>
                    <select id="delivery_type" class="form-control">
                        <option value="delivery">Delivery</option>
                        <option value="pickup">Pickup</option>
                    </select>
                </div>
            </div>
            <div class="form-group" style="margin-top:12px; margin-bottom:0;">
                <label>Catatan</label>
                <input type="text" id="notes" class="form-control" placeholder="Catatan tambahan">
            </div>
        </div>

        {{-- Pilih Produk --}}
        <div class="card">
            <h3 style="font-weight:800; margin-bottom:16px;">Pilih Produk</h3>
            <div style="display:flex; gap:16px;">
                <div style="flex:1; display:flex; flex-direction:column; gap:12px;">
                    <div class="form-group" style="margin:0;">
                        <label>Nama / Kode Produk</label>
                        <select id="product_select" class="form-control" onchange="loadProduct()">
                            <option value="">Pilih Produk</option>
                            @foreach($products as $product)
                            <option value="{{ $product->id }}"
                                data-name="{{ $product->name }}"
                                data-price="{{ $product->price }}"
                                data-image="{{ $product->primary_image_url }}">
                                {{ $product->name }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group" style="margin:0;">
                        <label>Jumlah Pemesanan</label>
                        <input type="number" id="quantity" class="form-control" value="1" min="1" placeholder="Jumlah">
                    </div>
                    <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px;">
                        <div class="form-group" style="margin:0;">
                            <label>Ukuran</label>
                            <select id="size_select" class="form-control">
                                <option value="">-</option>
                                <option value="S">S</option>
                                <option value="M">M</option>
                                <option value="L">L</option>
                                <option value="XL">XL</option>
                                <option value="2XL">2XL</option>
                            </select>
                        </div>
                        <div class="form-group" style="margin:0;">
                            <label>Warna</label>
                            <select id="color_select" class="form-control">
                                <option value="">-</option>
                            </select>
                        </div>
                    </div>
                    <button type="button" onclick="addProduct()" class="btn-success" style="justify-content:center;">
                        Tambahkan produk untuk dipilih
                    </button>
                </div>

                {{-- Preview Foto Produk --}}
                <div style="width:180px; flex-shrink:0;">
                    <div id="product-preview" style="width:180px; height:200px; background:#F5F1EA; border-radius:8px; overflow:hidden; display:flex; align-items:center; justify-content:center;">
                        <span class="material-symbols-outlined" style="font-size:2rem; color:#ccc;">image</span>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

@endsection

@push('scripts')
<script>
let selectedProducts = [];

function loadProduct() {
    const select = document.getElementById('product_select');
    const opt = select.options[select.selectedIndex];
    if (!opt.value) return;

    const img = opt.dataset.image;
    const preview = document.getElementById('product-preview');
    preview.innerHTML = `<img src="${img}" style="width:100%; height:100%; object-fit:cover;">`;
}

function addProduct() {
    const select = document.getElementById('product_select');
    const opt = select.options[select.selectedIndex];
    if (!opt.value) return alert('Pilih produk dulu!');

    const qty = parseInt(document.getElementById('quantity').value) || 1;
    const size = document.getElementById('size_select').value;
    const color = document.getElementById('color_select').value;
    const price = parseFloat(opt.dataset.price) || 0;

    selectedProducts.push({
        product_id: opt.value,
        product_name: opt.dataset.name,
        price: price,
        quantity: qty,
        size: size,
        color: color,
        subtotal: price * qty,
    });

    renderProducts();
}

function removeProduct(index) {
    selectedProducts.splice(index, 1);
    renderProducts();
}

function renderProducts() {
    const container = document.getElementById('selected-products');
    const emptyMsg = document.getElementById('empty-msg');

    if (selectedProducts.length === 0) {
        container.innerHTML = '<p id="empty-msg" style="color:#aaa; font-size:.875rem; text-align:center; padding:20px 0;">Belum ada produk dipilih</p>';
        document.getElementById('total-price').textContent = 'Rp. 0';
        return;
    }

    let total = 0;
    container.innerHTML = selectedProducts.map((p, i) => {
        total += p.subtotal;
        return `
        <div style="display:flex; align-items:center; gap:10px; padding:10px; background:#f9f9f9; border-radius:8px;">
            <div style="flex:1;">
                <p style="font-weight:700; font-size:.875rem; margin:0;">${p.product_name}</p>
                <p style="font-size:.75rem; color:#555; margin:2px 0;">Rp. ${p.price.toLocaleString('id')} x${p.quantity} ${p.size ? '/ '+p.size : ''} ${p.color ? '/ '+p.color : ''}</p>
            </div>
            <button onclick="removeProduct(${i})" style="background:none; border:none; cursor:pointer; color:#dc2626;">
                <span class="material-symbols-outlined" style="font-size:1.1rem;">close</span>
            </button>
        </div>`;
    }).join('');

    document.getElementById('total-price').textContent = 'Rp. ' + total.toLocaleString('id');
}

function submitOrder() {
    const name = document.getElementById('customer_name').value;
    const phone = document.getElementById('customer_phone').value;
    const address = document.getElementById('address').value;

    if (!name || !phone || !address) return alert('Isi identitas pemesan dulu!');
    if (selectedProducts.length === 0) return alert('Pilih produk dulu!');

    const total = selectedProducts.reduce((sum, p) => sum + p.subtotal, 0);

    fetch('{{ route("admin.orders.store") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
        },
        body: JSON.stringify({
            customer_name: name,
            customer_phone: phone,
            address: address,
            delivery_type: document.getElementById('delivery_type').value,
            notes: document.getElementById('notes').value,
            total_price: total,
            items: selectedProducts,
        })
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) window.location.href = '{{ route("admin.orders.index") }}';
        else alert('Gagal menyimpan pesanan!');
    });
}
</script>
@endpush
