{{-- ANNOUNCEMENT BAR --}}
<div style="background:#942A59; color:white; text-align:center; padding:8px; font-family:'Mulish',sans-serif; font-weight:600; font-size:1rem; letter-spacing:.3px; position:sticky; top:0; z-index:101;">
    Selamat Datang di FaFa Bouquet x Farikha Fashion!
</div>

{{-- NAVBAR --}}
<nav style="background:white; padding:0 120px; display:flex; align-items:center; justify-content:space-between; height:90px; position:sticky; top:41px; z-index:100; box-shadow:0 2px 8px rgba(0,0,0,.06);">

    {{-- Logo --}}
    <a href="{{ route('home') }}">
        <img src="{{ asset('images/logo.png') }}" alt="Farikha Shop" style="height:82px; object-fit:contain;">
    </a>

    {{-- Menu --}}
    <div style="display:flex; align-items:center;">
        <a href="{{ route('home') }}"
            style="color:#942A59; font-weight:700; font-size:1rem; padding:7px 29px; text-decoration:{{ request()->routeIs('home') ? 'underline' : 'none' }}; letter-spacing:.32px;">
            Beranda
        </a>
        <a href="{{ route('koleksi.hijab') }}"
            style="color:#942A59; font-weight:{{ request()->routeIs('koleksi.hijab') ? '700' : '600' }}; font-size:.9rem; padding:7px 29px; letter-spacing:.29px; text-decoration:{{ request()->routeIs('koleksi.hijab') ? 'underline' : 'none' }};">
            Koleksi Hijab
        </a>
        <a href="{{ route('koleksi.buket') }}"
            style="color:#942A59; font-weight:{{ request()->routeIs('koleksi.buket') ? '700' : '600' }}; font-size:.9rem; padding:7px 29px; letter-spacing:.29px; text-decoration:{{ request()->routeIs('koleksi.buket') ? 'underline' : 'none' }};">
            Koleksi Buket
        </a>
        <a href="{{ route('bestseller') }}"
            style="color:#942A59; font-weight:{{ request()->routeIs('bestseller') ? '700' : '600' }}; font-size:.9rem; padding:7px 29px; letter-spacing:.29px; text-decoration:{{ request()->routeIs('bestseller') ? 'underline' : 'none' }};">
            Best Seller
        </a>
        <a href="{{ route('informasi') }}"
            style="color:#942A59; font-weight:{{ request()->routeIs('informasi') ? '700' : '600' }}; font-size:.9rem; padding:7px 29px; letter-spacing:.29px; text-decoration:{{ request()->routeIs('informasi') ? 'underline' : 'none' }};">
            Informasi
        </a>
        @auth
        <a href="{{ route('wishlist.index') }}"
            style="color:#942A59; font-weight:{{ request()->routeIs('wishlist.index') ? '700' : '600' }}; font-size:.9rem; padding:7px 29px; letter-spacing:.29px; text-decoration:{{ request()->routeIs('wishlist.index') ? 'underline' : 'none' }};">
            Wish List
        </a>
        @endauth
    </div>

    {{-- Search + User --}}
    <div style="display:flex; align-items:center; gap:16px; position:relative;">

        {{-- Search Wrapper --}}
        <div id="search-wrapper" style="position:relative;">
            <div style="display:flex; align-items:center; border:1px solid #9c9c9c; border-radius:38px; padding:5px 11px; gap:4px; width:246px; background:white;">
                <input id="navbar-search-input" placeholder="Cari Katalog" autocomplete="off"
                    style="border:none; outline:none; font-size:.875rem; width:180px; background:transparent; font-family:'Mulish',sans-serif; color:#6a6a6a; font-weight:300;"
                    onfocus="openNavSearch()"
                    oninput="handleNavSearch(this.value)">
                <button onclick="submitNavSearch()" type="button"
                    style="background:none; border:none; cursor:pointer; display:flex; align-items:center;">
                    <span class="material-symbols-outlined" style="font-size:1.2rem; color:#942A59;">search</span>
                </button>
            </div>

            {{-- DROPDOWN --}}
            <div id="navbar-dropdown"
                style="display:none; position:absolute; top:calc(100% + 8px); right:0; width:380px; background:white; border-radius:12px; box-shadow:0 8px 32px rgba(0,0,0,.12); z-index:200; overflow:hidden;">

                {{-- Pencarian Terakhir --}}
                <div id="nav-history-section" style="display:none; padding:16px 16px 8px;">
                    <p style="font-size:.75rem; color:#747474; margin:0 0 10px; font-weight:700; letter-spacing:.5px;">PENCARIAN TEAKHIR</p>
                    <div id="nav-history-list" style="display:flex; flex-direction:column; gap:2px;"></div>
                </div>

                <div id="nav-divider" style="display:none; height:1px; background:#f0f0f0; margin:4px 0;"></div>

                {{-- Pencarian Terpopuler --}}
                <div id="nav-popular-section" style="padding:16px 16px 16px;">
                    <p style="font-size:.75rem; color:#747474; margin:0 0 10px; font-weight:700; letter-spacing:.5px;">PENCARIAN TERPOPULER</p>
                    <div style="display:flex; flex-direction:column; gap:2px;">
                        @foreach(['Hijab pashmina', 'Buket Bunga Besar', 'Hijab terkini'] as $popular)
                        <a href="{{ route('search', ['q' => $popular]) }}"
                            style="display:flex; align-items:center; gap:10px; padding:8px 4px; text-decoration:none; color:#181818; border-radius:6px; font-size:.9rem;"
                            onmouseover="this.style.background='#f9f9f9'" onmouseout="this.style.background='transparent'">
                            <span class="material-symbols-outlined" style="font-size:1rem; color:#747474;">search</span>
                            {{ $popular }}
                        </a>
                        @endforeach
                    </div>
                </div>

                {{-- Rekomendasi saat ngetik --}}
                <div id="nav-suggestions-section" style="display:none; padding:8px 16px 16px;">
                    <p style="font-size:.75rem; color:#747474; margin:0 0 10px; font-weight:700; letter-spacing:.5px;">REKOMENDASI</p>
                    <div id="nav-suggestions-list" style="display:flex; flex-direction:column; gap:2px;"></div>
                </div>

            </div>
        </div>

        @auth
            <a href="{{ route('profile.edit') }}">
                <span class="material-symbols-outlined" style="font-size:1.9rem; color:#942A59; vertical-align:middle;">account_circle</span>
            </a>
        @else
            <a href="{{ route('login') }}">
                <span class="material-symbols-outlined" style="font-size:1.9rem; color:#942A59; vertical-align:middle;">account_circle</span>
            </a>
        @endauth
    </div>
</nav>

@push('scripts')
<script>
const searchHistory = @json(auth()->check() ? \App\Models\SearchHistory::where('user_id', auth()->id())->latest()->take(6)->pluck('keyword') : []);

function openNavSearch() {
    const dropdown = document.getElementById('navbar-dropdown');
    dropdown.style.display = 'block';

    const historySection = document.getElementById('nav-history-section');
    const historyList = document.getElementById('nav-history-list');
    const divider = document.getElementById('nav-divider');

    if (searchHistory.length > 0) {
        historySection.style.display = 'block';
        divider.style.display = 'block';
        historyList.innerHTML = searchHistory.map(h => `
            <a href="/fafa-shop/public/cari?q=${encodeURIComponent(h)}"
                style="display:flex; align-items:center; gap:10px; padding:8px 4px; text-decoration:none; color:#181818; border-radius:6px; font-size:.9rem;"
                onmouseover="this.style.background='#f9f9f9'" onmouseout="this.style.background='transparent'">
                <span class="material-symbols-outlined" style="font-size:1rem; color:#747474;">history</span>
                ${h}
            </a>
        `).join('');
    } else {
        historySection.style.display = 'none';
        divider.style.display = 'none';
    }
}

let debounceTimer;
function handleNavSearch(value) {
    const suggestionsSection = document.getElementById('nav-suggestions-section');
    const popularSection = document.getElementById('nav-popular-section');
    const historySection = document.getElementById('nav-history-section');
    const divider = document.getElementById('nav-divider');

    if (value.length === 0) {
        suggestionsSection.style.display = 'none';
        popularSection.style.display = 'block';
        historySection.style.display = searchHistory.length > 0 ? 'block' : 'none';
        divider.style.display = searchHistory.length > 0 ? 'block' : 'none';
        return;
    }

    popularSection.style.display = 'none';
    historySection.style.display = 'none';
    divider.style.display = 'none';

    clearTimeout(debounceTimer);
    debounceTimer = setTimeout(() => {
        fetch(`/fafa-shop/public/cari?q=${encodeURIComponent(value)}`, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(r => r.json())
        .then(data => {
            const list = document.getElementById('nav-suggestions-list');
            if (data.length > 0) {
                suggestionsSection.style.display = 'block';
                list.innerHTML = data.map(item => `
                    <a href="/fafa-shop/public/produk/${item.slug}"
                        style="display:flex; align-items:center; gap:10px; padding:8px 4px; text-decoration:none; color:#181818; border-radius:6px; font-size:.9rem;"
                        onmouseover="this.style.background='#f9f9f9'" onmouseout="this.style.background='transparent'">
                        <span class="material-symbols-outlined" style="font-size:1rem; color:#747474;">search</span>
                        ${item.name}
                    </a>
                `).join('');
            } else {
                suggestionsSection.style.display = 'none';
            }
        })
        .catch(() => {});
    }, 300);
}

function submitNavSearch() {
    const q = document.getElementById('navbar-search-input').value;
    if (q.trim()) {
        window.location.href = `/fafa-shop/public/cari?q=${encodeURIComponent(q)}`;
    }
}

document.getElementById('navbar-search-input').addEventListener('keydown', function(e) {
    if (e.key === 'Enter') submitNavSearch();
});

document.addEventListener('click', function(e) {
    const wrapper = document.getElementById('search-wrapper');
    if (!wrapper.contains(e.target)) {
        document.getElementById('navbar-dropdown').style.display = 'none';
    }
});
</script>
@endpush
