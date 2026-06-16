@extends('layouts.admin')

@section('title', 'Edit Produk — Admin Fafa Shop')

@section('breadcrumb')
/ <a href="{{ route('admin.products.index') }}">Produk</a> / <span>{{ $product->name }}</span>
@endsection

@section('content')

<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
    <h1 style="font-size:1.2rem; font-weight:700; color:#555;">Edit Produk Anda</h1>
    <a href="{{ route('admin.products.index') }}" class="btn-success">Kembali</a>
</div>

<form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data">
@csrf @method('PUT')

<div style="display:flex; gap:24px;">

    {{-- KIRI: Foto + Info Produk --}}
    <div style="flex:1; display:flex; flex-direction:column; gap:16px;">

        {{-- Foto Produk --}}
        <div class="card">
            <div style="display:flex; gap:12px;">
                {{-- Thumbnails --}}
                <div style="display:flex; flex-direction:column; gap:8px; width:80px;">
                    @foreach($product->images->take(4) as $img)
                    <div style="position:relative; width:80px; height:80px; background:#F5F1EA; border-radius:6px; overflow:hidden;">
                        <img src="{{ asset('storage/' . $img->image) }}" style="width:100%; height:100%; object-fit:cover;">
                        <button type="button" onclick="deleteImage({{ $img->id }}, this)"
                            style="position:absolute; top:2px; right:2px; background:rgba(220,38,38,.8); border:none; border-radius:50%; width:18px; height:18px; color:white; cursor:pointer; font-size:.6rem; display:flex; align-items:center; justify-content:center;">×</button>
                    </div>
                    @endforeach
                    @for($i = $product->images->count(); $i < 4; $i++)
                    <div style="width:80px; height:80px; background:#F5F1EA; border-radius:6px; border:2px dashed #ddd;"></div>
                    @endfor
                </div>

                {{-- Foto Utama --}}
                <div style="flex:1; position:relative;">
                    <div style="height:280px; background:#F5F1EA; border-radius:8px; overflow:hidden;">
                        <img id="main-preview" src="{{ $product->primary_image_url }}" style="width:100%; height:100%; object-fit:cover;">
                    </div>
                    <label style="position:absolute; top:10px; right:10px; background:white; border-radius:6px; padding:6px; cursor:pointer; box-shadow:0 2px 6px rgba(0,0,0,.1);">
                        <span class="material-symbols-outlined" style="font-size:1.1rem; color:#555;">edit</span>
                        <input type="file" name="new_images[]" multiple accept="image/*" style="display:none;" onchange="previewImage(this)">
                    </label>
                </div>
            </div>
        </div>

        {{-- Info Produk --}}
        <div class="card">
            <h3 style="font-weight:800; margin-bottom:16px;">Produk</h3>
            <div class="form-group">
                <label>Nama <span>*</span></label>
                <input type="text" name="name" value="{{ $product->name }}" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Kode Produk <span style="color:#747474; font-weight:400;">(Tidak dapat diubah)</span></label>
                <input type="text" value="{{ $product->slug }}" class="form-control" disabled style="background:#f5f5f5; color:#747474;">
            </div>
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px;">
                <div class="form-group">
                    <label>Harga Min <span>*</span></label>
                    <input type="number" name="price_min" value="{{ $product->price_min }}" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Harga Max <span>*</span></label>
                    <input type="number" name="price_max" value="{{ $product->price_max }}" class="form-control" required>
                </div>
            </div>
            <div class="form-group">
                <label>Stok</label>
                <input type="number" name="stock" value="{{ $product->stock }}" class="form-control">
            </div>
            <div class="form-group">
                <label style="display:flex; align-items:center; gap:8px; cursor:pointer;">
                    <input type="checkbox" name="is_bestseller" value="1" {{ $product->is_bestseller ? 'checked' : '' }} style="accent-color:#E91E8C; width:16px; height:16px;">
                    Tandai sebagai Best Seller
                </label>
            </div>
        </div>
    </div>

    {{-- KANAN: Informasi Lain --}}
    <div style="width:480px; flex-shrink:0;">
        <div class="card">
            <h3 style="font-weight:800; margin-bottom:16px;">Informasi Lain</h3>

            <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px; margin-bottom:16px;">
                <div class="form-group" style="margin:0;">
                    <label>Kategori Produk <span>*</span></label>
                    <select name="category_id" class="form-control" required>
                        @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ $product->category_id == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group" style="margin:0;">
                    <label>Ukuran</label>
                    <input type="text" name="sizes" value="{{ $product->sizes ?? '' }}" class="form-control" placeholder="S, M, L, XL, 2XL">
                </div>
            </div>

            <div class="form-group">
                <label>Warna</label>
                <input type="text" name="colors" value="{{ $product->colors ?? '' }}" class="form-control" placeholder="Hitam-000000, Cokelat-94816F">
            </div>

            <div class="form-group">
                <label>Detail Produk <span style="color:#747474; font-weight:400;">(Kain & Perawatan)</span></label>
                <textarea name="material" class="form-control" rows="5" placeholder="Kain :\nPerawatan:">{{ $product->material }}</textarea>
            </div>

            <div class="form-group">
                <label>Informasi Lainnya <span style="color:#747474; font-weight:400;">(Pengiriman dan Pengembalian)</span></label>
                <textarea name="recommendation" class="form-control" rows="5" placeholder="Pengiriman:\nPengembalian:">{{ $product->recommendation }}</textarea>
            </div>

            <div class="form-group">
                <label>Deskripsi</label>
                <textarea name="description" class="form-control" rows="3">{{ $product->description }}</textarea>
            </div>
        </div>
    </div>

</div>

{{-- TOMBOL SIMPAN --}}
<div style="margin-top:24px; text-align:center;">
    <button type="submit" class="btn-success" style="padding:14px 80px; font-size:1rem; border-radius:30px;">
        Simpan Perubahan
    </button>
</div>

</form>

@endsection

@push('scripts')
<script>
function previewImage(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => document.getElementById('main-preview').src = e.target.result;
        reader.readAsDataURL(input.files[0]);
    }
}

function deleteImage(imageId, btn) {
    if (!confirm('Hapus foto ini?')) return;
    const productId = {{ $product->id }};
    fetch(`/admin/products/${productId}/images/${imageId}`, {
        method: 'DELETE',
        headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) btn.closest('div').remove();
    });
}
</script>
@endpush
