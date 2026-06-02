@extends('layouts.app')

@section('title', $product->name . ' — Fafa Shop')

@section('content')

<div style="max-width:1440px; margin:0 auto; padding:40px 120px;">

    {{-- BREADCRUMB --}}
    <div style="font-size:.85rem; color:#747474; margin-bottom:24px;">
        <a href="{{ route('home') }}" style="color:#747474; text-decoration:none;">Beranda</a>
        <span style="margin:0 8px;">/</span>
        <a href="{{ $product->category->slug == 'koleksi-hijab' ? route('koleksi.hijab') : route('koleksi.buket') }}"
            style="color:#747474; text-decoration:none;">{{ $product->category->name }}</a>
        <span style="margin:0 8px;">/</span>
        <span style="color:#181818;">{{ $product->name }}</span>
    </div>

    <div style="display:flex; gap:40px;">

        {{-- KIRI: Foto Produk --}}
        <div style="width:560px; flex-shrink:0;">
            <div style="display:flex; gap:16px;">

                {{-- Thumbnail kiri --}}
                <div style="display:flex; flex-direction:column; gap:12px; width:110px; flex-shrink:0;">
                    @if($product->images->count() > 0)
                        @foreach($product->images->take(4) as $img)
                        <div onclick="changeMainImage('{{ asset('storage/' . $img->image) }}', this)"
                            style="width:110px; height:110px; background:#F5F1EA; border-radius:4px; overflow:hidden; cursor:pointer; border:2px solid transparent;"
                            class="thumb-item">
                            <img src="{{ asset('storage/' . $img->image) }}" alt="{{ $product->name }}"
                                style="width:100%; height:100%; object-fit:cover;">
                        </div>
                        @endforeach
                    @else
                        @for($i = 0; $i < 4; $i++)
                        <div style="width:110px; height:110px; background:#F5F1EA; border-radius:4px;"></div>
                        @endfor
                    @endif
                </div>

                {{-- Foto Utama --}}
                <div style="flex:1; background:#F5F1EA; border-radius:4px; overflow:hidden; height:460px;">
                    <img id="main-image" src="{{ $product->primary_image_url }}" alt="{{ $product->name }}"
                        style="width:100%; height:100%; object-fit:cover;">
                </div>
            </div>

            {{-- Accordion KIRI --}}
            <div style="margin-top:24px;">
                <div style="border:1px solid #eee; border-radius:8px; overflow:hidden;">
                    <div onclick="toggleAccordion('detail')"
                        style="display:flex; justify-content:space-between; align-items:center; padding:16px 20px; cursor:pointer; background:white;">
                        <span style="font-weight:700; color:#181818;">Detail Produk</span>
                        <span id="detail-icon" style="font-size:1.2rem; color:#181818;">+</span>
                    </div>
                    <div id="detail-content" style="display:none; padding:16px 20px; background:white; border-top:1px solid #eee; font-size:.875rem; color:#555; line-height:1.7;">
                        {{ $product->description }}
                    </div>
                </div>

                <div style="border:1px solid #eee; border-radius:8px; overflow:hidden; margin-top:8px;">
                    <div onclick="toggleAccordion('kain')"
                        style="display:flex; justify-content:space-between; align-items:center; padding:16px 20px; cursor:pointer; background:white;">
                        <span style="font-weight:700; color:#942A59;">Kain &amp; Perawatan</span>
                        <span id="kain-icon" style="font-size:1.2rem; color:#942A59;">−</span>
                    </div>
                    <div id="kain-content" style="padding:16px 20px; background:white; border-top:1px solid #eee; font-size:.875rem; color:#555; line-height:1.7;">
                        @if($product->material)
                        <p style="margin:0 0 8px;"><strong>Kain :</strong></p>
                        <p style="margin:0 0 12px;">{{ $product->material }}</p>
                        @endif
                        @if($product->recommendation)
                        <p style="margin:0 0 8px;"><strong>Perawatan:</strong></p>
                        <p style="margin:0;">{{ $product->recommendation }}</p>
                        @endif
                    </div>
                </div>

                <div style="border:1px solid #eee; border-radius:8px; overflow:hidden; margin-top:8px;">
                    <div onclick="toggleAccordion('pengiriman')"
                        style="display:flex; justify-content:space-between; align-items:center; padding:16px 20px; cursor:pointer; background:white;">
                        <span style="font-weight:700; color:#942A59;">Pengiriman Dan Pengembalian</span>
                        <span id="pengiriman-icon" style="font-size:1.2rem; color:#942A59;">−</span>
                    </div>
                    <div id="pengiriman-content" style="padding:16px 20px; background:white; border-top:1px solid #eee; font-size:.875rem; color:#555; line-height:1.7;">
                        <p style="margin:0 0 4px;"><strong>Pengiriman:</strong></p>
                        <p style="margin:0 0 12px;">Gratis Ongkir Seluruh Indonesia Kecuali Lumajang</p>
                        <p style="margin:0 0 4px;"><strong>Pengembalian:</strong></p>
                        <p style="margin:0;">Barang Yang Belum Dicuci Dan Belum Dipakai Berhak Untuk Dikembalikan Atau Ditukar Dalam Waktu 30 Hari Setelah Pembelian. Barang Yang Berlabel "Final Sale" Tidak Berhak Untuk Dikembalikan Atau Ditukar.</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- KANAN: Info Produk --}}
        <div style="flex:1;">
            <h1 style="font-weight:800; font-size:1.8rem; color:#181818; margin:0 0 12px; line-height:1.3;">
                {{ $product->name }}
            </h1>
            <p style="font-size:1rem; color:#555; margin:0 0 24px; line-height:1.7;">
                {{ $product->description }}
            </p>

            {{-- Warna --}}
            @if($product->variants->whereNotNull('color')->count() > 0)
            <div style="margin-bottom:20px;">
                <p style="font-weight:700; font-size:1rem; margin:0 0 12px;">Warna</p>
                <div style="display:flex; gap:8px;">
                    @foreach($product->variants->whereNotNull('color')->unique('color') as $variant)
                    <button onclick="selectColor(this, '{{ $variant->color }}')"
                        style="width:26px; height:26px; border-radius:50%; background:{{ $variant->color_hex ?? '#ccc' }}; border:2px solid #ddd; cursor:pointer;"
                        title="{{ $variant->color }}">
                    </button>
                    @endforeach
                </div>
            </div>
            @endif

            {{-- Ukuran --}}
            @if($product->variants->whereNotNull('size')->count() > 0)
            <div style="margin-bottom:20px;">
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:12px;">
                    <p style="font-weight:700; font-size:1rem; margin:0;">Ukuran</p>
                    <a href="#" style="font-size:.85rem; color:#942A59; text-decoration:none;">Panduan Ukuran</a>
                </div>
                <select name="size" id="size-select"
                    style="width:100%; padding:12px 16px; border:1px solid #ddd; border-radius:6px; font-family:'Mulish',sans-serif; font-size:.9rem; cursor:pointer; outline:none; appearance:auto;">
                    <option value="">Ukuran</option>
                    @foreach($product->variants->whereNotNull('size')->unique('size') as $variant)
                    <option value="{{ $variant->size }}">{{ $variant->size }}</option>
                    @endforeach
                </select>
            </div>
            @endif

            {{-- Tombol Aksi --}}
            <div style="display:flex; gap:12px; margin-bottom:20px; align-items:stretch;">
                {{-- Lanjut Pesan --}}
                <a href="{{ route('order.create') }}"
                    style="flex:1; background:#2e7d32; color:white; padding:14px 20px; border-radius:6px; font-weight:700; font-size:.95rem; text-decoration:none; display:flex; align-items:center; justify-content:center; text-align:center;">
                    Lanjut Ke Form Pemesanan
                </a>

                {{-- Wishlist --}}
                @auth
                <button onclick="toggleWishlist({{ $product->id }}, this)"
                    style="display:flex; align-items:center; gap:8px; background:white; border:1px solid #ddd; padding:14px 20px; border-radius:6px; cursor:pointer; font-family:'Mulish',sans-serif; font-size:.9rem; white-space:nowrap;">
                    <span class="material-symbols-outlined" id="wishlist-icon" style="font-size:1.2rem; color:#942A59;">{{ $isWishlisted ? 'favorite' : 'favorite_border' }}</span>
                    Tambah ke Wish List
                </button>
                @else
                <a href="{{ route('login') }}"
                    style="display:flex; align-items:center; gap:8px; background:white; border:1px solid #ddd; padding:14px 20px; border-radius:6px; text-decoration:none; font-size:.9rem; color:#333; white-space:nowrap;">
                    <span class="material-symbols-outlined" style="font-size:1.2rem; color:#942A59;">favorite_border</span>
                    Tambah ke Wish List
                </a>
                @endauth
            </div>

            {{-- Pengembalian Mudah --}}
            <div style="display:flex; align-items:center; gap:8px; font-size:.875rem; color:#555; margin-bottom:24px;">
                <span class="material-symbols-outlined" style="font-size:1.1rem; color:#555;">cached</span>
                Pengembalian Mudah
            </div>

            {{-- Accordion KANAN --}}
            <div>
                <div style="border:1px solid #eee; border-radius:8px; overflow:hidden;">
                    <div onclick="toggleAccordion('info')"
                        style="display:flex; justify-content:space-between; align-items:center; padding:16px 20px; cursor:pointer; background:white;">
                        <span style="font-weight:700; color:#942A59;">Informasi Lainnya</span>
                        <span id="info-icon" style="font-size:1.2rem; color:#942A59;">+</span>
                    </div>
                    <div id="info-content" style="display:none; padding:16px 20px; background:white; border-top:1px solid #eee; font-size:.875rem; color:#555;">
                        Hubungi kami untuk informasi lebih lanjut.
                    </div>
                </div>

                <div style="border:1px solid #eee; border-radius:8px; overflow:hidden; margin-top:8px;">
                    <div onclick="toggleAccordion('pengiriman2')"
                        style="display:flex; justify-content:space-between; align-items:center; padding:16px 20px; cursor:pointer; background:white;">
                        <span style="font-weight:700; color:#942A59;">Pengiriman Dan Pengembalian</span>
                        <span id="pengiriman2-icon" style="font-size:1.2rem; color:#942A59;">−</span>
                    </div>
                    <div id="pengiriman2-content" style="padding:16px 20px; background:white; border-top:1px solid #eee; font-size:.875rem; color:#555; line-height:1.7;">
                        <p style="margin:0 0 4px;"><strong>Pengiriman:</strong> Gratis Ongkir Seluruh Indonesia Kecuali Lumajang</p>
                        <p style="margin:0;"><strong>Pengembalian:</strong> Barang Yang Belum Dicuci Dan Belum Dipakai Berhak Dikembalikan Dalam 30 Hari.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function changeMainImage(src, el) {
    document.getElementById('main-image').src = src;
    document.querySelectorAll('.thumb-item').forEach(t => t.style.border = '2px solid transparent');
    el.style.border = '2px solid #942A59';
}

function toggleAccordion(id) {
    const content = document.getElementById(id + '-content');
    const icon = document.getElementById(id + '-icon');
    if (content.style.display === 'none' || content.style.display === '') {
        content.style.display = 'block';
        icon.textContent = '−';
    } else {
        content.style.display = 'none';
        icon.textContent = '+';
    }
}

function toggleWishlist(productId, btn) {
    fetch(`/wishlist/${productId}`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json',
        }
    })
    .then(r => r.json())
    .then(data => {
        const icon = document.getElementById('wishlist-icon');
        icon.textContent = data.added ? 'favorite' : 'favorite_border';
    });
}
</script>
@endpush

@endsection
