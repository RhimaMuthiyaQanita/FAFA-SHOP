@extends('layouts.admin')

@section('title', 'Buat Produk — Admin Fafa Shop')

@section('breadcrumb')
/ <a href="{{ route('admin.products.index') }}">Produk</a> / <span>Buat Produk</span>
@endsection

@section('content')

<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
    <h1 style="font-size:1.2rem; font-weight:700; color:#555;">Buat Produk</h1>
    <a href="{{ route('admin.products.index') }}" class="btn-success">Kembali</a>
</div>

<form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
@csrf

<div style="display:flex; gap:24px;">

    {{-- KIRI: Foto + Info Produk --}}
    <div style="flex:1; display:flex; flex-direction:column; gap:16px;">

        {{-- Foto Produk --}}
        <div class="card">
            <div style="display:flex; gap:12px;">
                {{-- Thumbnails --}}
                <div style="display:flex; flex-direction:column; gap:8px; width:80px;">
                    @for($i = 0; $i < 4; $i++)
                    <div id="thumb-{{ $i }}" style="width:80px; height:80px; background:#F5F1EA; border-radius:6px; border:2px dashed #ddd; overflow:hidden;">
                        <img id="thumb-img-{{ $i }}" src="" style="width:100%; height:100%; object-fit:cover; display:none;">
                    </div>
                    @endfor
                </div>

                {{-- Foto Utama --}}
                <div style="flex:1; position:relative;">
                    <div id="main-preview-box" style="height:280px; background:#F5F1EA; border-radius:8px; overflow:hidden; display:flex; align-items:center; justify-content:center;">
                        <div id="placeholder" style="text-align:center; color:#aaa;">
                            <span class="material-symbols-outlined" style="font-size:2.5rem;">add_photo_alternate</span>
                            <p style="font-size:.8rem; margin-top:4px;">Upload foto produk</p>
                        </div>
                        <img id="main-preview" src="" style="width:100%; height:100%; object-fit:cover; display:none;">
                    </div>
                    <label style="position:absolute; top:10px; right:10px; background:white; border-radius:6px; padding:6px; cursor:pointer; box-shadow:0 2px 6px rgba(0,0,0,.1);">
                        <span class="material-symbols-outlined" style="font-size:1.1rem; color:#555;">edit</span>
                        <input type="file" name="images[]" multiple accept="image/*" style="display:none;" onchange="previewImages(this)">
                    </label>
                </div>
            </div>
        </div>

        {{-- Info Produk --}}
        <div class="card">
            <h3 style="font-weight:800; margin-bottom:16px;">Produk</h3>
            <div class="form-group">
                <label>Nama <span>*</span></label>
                <input type="text" name="name" value="{{ old('name') }}" class="form-control" placeholder="Masukkan nama produk" required>
            </div>
            <div class="form-group">
                <label>Kode Produk <span style="color:#747474; font-weight:400;">(Tidak dapat diubah)</span> <span>*</span></label>
                <input type="text" name="code" value="{{ old('code') }}" class="form-control" placeholder="Masukkan kode produk">
            </div>
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px;">
                <div class="form-group">
                    <label>Harga Min <span>*</span></label>
                    <input type="number" name="price_min" value="{{ old('price_min') }}" class="form-control" placeholder="0" required>
                </div>
                <div class="form-group">
                    <label>Harga Max <span>*</span></label>
                    <input type="number" name="price_max" value="{{ old('price_max') }}" class="form-control" placeholder="0" required>
                </div>
            </div>
            <div class="form-group">
                <label>Stok</label>
                <input type="number" name="stock" value="{{ old('stock', 0) }}" class="form-control">
            </div>
            <div class="form-group">
                <label style="display:flex; align-items:center; gap:8px; cursor:pointer;">
                    <input type="checkbox" name="is_bestseller" value="1" style="accent-color:#E91E8C; width:16px; height:16px;">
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
                        <option value="">Pilih Kategori</option>
                        @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group" style="margin:0;">
                    <label>Ukuran <span>*</span></label>
                    <input type="text" name="sizes" value="{{ old('sizes') }}" class="form-control" placeholder="Masukkan semua ukuran produk">
                </div>
            </div>

            <div class="form-group">
                <label>Warna <span>*</span></label>
                <input type="text" name="colors" value="{{ old('colors') }}" class="form-control" placeholder="Masukkan semua warna produk">
            </div>

            <div class="form-group">
                <label>Detail Produk <span style="color:#747474; font-weight:400;">(Kain & Perawatan)</span> <span>*</span></label>
                <textarea name="material" class="form-control" rows="5" placeholder="Masukkan detail produk">{{ old('material') }}</textarea>
            </div>

            <div class="form-group">
                <label>Informasi Lainnya <span style="color:#747474; font-weight:400;">(Pengiriman dan Pengembalian)</span> <span>*</span></label>
                <textarea name="recommendation" class="form-control" rows="5" placeholder="Masukkan informasi lainnya terkait produk">{{ old('recommendation') }}</textarea>
            </div>

            <div class="form-group">
                <label>Deskripsi</label>
                <textarea name="description" class="form-control" rows="3" placeholder="Masukkan deskripsi produk">{{ old('description') }}</textarea>
            </div>
        </div>
    </div>

</div>

{{-- TOMBOL BUAT --}}
<div style="margin-top:24px; text-align:center;">
    <button type="submit" class="btn-success" style="padding:14px 80px; font-size:1rem; border-radius:30px;">
        Buat Produk
    </button>
</div>

</form>

@endsection

@push('scripts')
<script>
function previewImages(input) {
    if (!input.files.length) return;
    const files = Array.from(input.files);

    // Main preview
    const reader = new FileReader();
    reader.onload = e => {
        document.getElementById('main-preview').src = e.target.result;
        document.getElementById('main-preview').style.display = 'block';
        document.getElementById('placeholder').style.display = 'none';
    };
    reader.readAsDataURL(files[0]);

    // Thumbnails
    files.slice(0, 4).forEach((file, i) => {
        const r = new FileReader();
        r.onload = e => {
            const img = document.getElementById('thumb-img-' + i);
            img.src = e.target.result;
            img.style.display = 'block';
            document.getElementById('thumb-' + i).style.border = '2px solid #E91E8C';
        };
        r.readAsDataURL(file);
    });
}
</script>
@endpush
