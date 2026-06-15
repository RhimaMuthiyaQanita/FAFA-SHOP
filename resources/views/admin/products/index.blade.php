@extends('layouts.admin')

@section('title', 'Produk — Admin Fafa Shop')

@section('breadcrumb')
/ <span>Produk</span>
@endsection

@section('content')

<div class="card">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
        <h1 style="font-size:1.5rem; font-weight:800; color:#181818;">Produk</h1>
        <a href="{{ route('admin.products.create') }}" class="btn-admin">
            <span class="material-symbols-outlined" style="font-size:1rem;">add</span> Tambah Produk
        </a>
    </div>

    {{-- SEARCH --}}
    <div class="search-bar">
        <span class="material-symbols-outlined" style="color:#747474; font-size:1.2rem;">search</span>
        <input type="text" id="searchInput" placeholder="Search..." onkeyup="filterTable()">
    </div>

    {{-- TABLE --}}
    <table>
        <thead>
            <tr>
                <th style="width:40px;"><input type="checkbox"></th>
                <th>Nama Produk</th>
                <th>Kategori</th>
                <th>Stok Tersedia</th>
                <th>Status Stok</th>
                <th>Harga</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody id="productTable">
            @foreach($products as $product)
            <tr>
                <td><input type="checkbox"></td>
                <td>
                    <div style="display:flex; align-items:center; gap:12px;">
                        <div style="width:40px; height:40px; border-radius:8px; overflow:hidden; background:#F5F1EA; flex-shrink:0;">
                            <img src="{{ $product->primary_image_url }}" alt="{{ $product->name }}"
                                style="width:100%; height:100%; object-fit:cover;">
                        </div>
                        <div>
                            <p style="font-weight:700; margin:0; font-size:.875rem;">{{ $product->name }}</p>
                            <p style="color:#747474; margin:0; font-size:.75rem;">{{ $product->slug }}</p>
                        </div>
                    </div>
                </td>
                <td style="color:#555; font-size:.875rem;">{{ $product->category->name ?? '-' }}</td>
                <td style="font-size:.875rem;">{{ $product->stock }}</td>
                <td>
                    @if($product->stock > 0)
                        <span class="badge badge-green">✓ Aman</span>
                    @else
                        <span class="badge badge-red">✗ Habis</span>
                    @endif
                </td>
                <td style="font-size:.875rem; font-weight:700;">Rp. {{ number_format($product->price_min, 0, ',', '.') }}</td>
                <td>
                    <div style="display:flex; gap:8px;">
                        <a href="{{ route('admin.products.edit', $product) }}" class="btn-outline">
                            <span class="material-symbols-outlined" style="font-size:1rem; color:#3b82f6;">edit</span>
                        </a>
                        <form action="{{ route('admin.products.destroy', $product) }}" method="POST"
                            onsubmit="return confirm('Hapus produk ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn-danger">
                                <span class="material-symbols-outlined" style="font-size:1rem;">delete</span>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{-- PAGINATION --}}
    <div style="display:flex; justify-content:space-between; align-items:center; margin-top:20px;">
        <a href="{{ $products->previousPageUrl() }}"
            style="display:flex; align-items:center; gap:6px; padding:8px 16px; border:1px solid #ddd; border-radius:8px; text-decoration:none; color:#333; font-size:.875rem; font-weight:600;">
            ← Sebelumnya
        </a>
        <div style="display:flex; gap:6px;">
            @foreach($products->getUrlRange(1, $products->lastPage()) as $page => $url)
                @if($page == $products->currentPage())
                    <span style="padding:8px 12px; background:#E91E8C; color:white; border-radius:6px; font-size:.875rem; font-weight:700;">{{ $page }}</span>
                @else
                    <a href="{{ $url }}" style="padding:8px 12px; border:1px solid #ddd; border-radius:6px; color:#333; font-size:.875rem; text-decoration:none;">{{ $page }}</a>
                @endif
            @endforeach
        </div>
        <a href="{{ $products->nextPageUrl() }}"
            style="display:flex; align-items:center; gap:6px; padding:8px 16px; border:1px solid #ddd; border-radius:8px; text-decoration:none; color:#333; font-size:.875rem; font-weight:600;">
            Selanjutnya →
        </a>
    </div>
</div>

@endsection

@push('scripts')
<script>
function filterTable() {
    const input = document.getElementById('searchInput').value.toLowerCase();
    const rows = document.querySelectorAll('#productTable tr');
    rows.forEach(row => {
        row.style.display = row.textContent.toLowerCase().includes(input) ? '' : 'none';
    });
}
</script>
@endpush
