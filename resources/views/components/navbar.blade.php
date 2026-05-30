{{-- ANNOUNCEMENT BAR --}}
<div style="background:#942A59; color:white; text-align:center; padding:8px; font-family:'Mulish',sans-serif; font-weight:600; font-size:1rem; letter-spacing:.3px;">
    Selamat Datang di FaFa Bouquet x Farikha Fashion!
</div>

{{-- NAVBAR --}}
<nav style="background:white; padding:0 120px; display:flex; align-items:center; justify-content:space-between; height:90px; position:sticky; top:0px; z-index:100; box-shadow:0 2px 8px rgba(0,0,0,.06);">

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
            style="color:#942A59; font-weight:600; font-size:.9rem; padding:7px 29px; letter-spacing:.29px;">
            Koleksi Hijab
        </a>
        <a href="{{ route('koleksi.buket') }}"
            style="color:#942A59; font-weight:600; font-size:.9rem; padding:7px 29px; letter-spacing:.29px;">
            Koleksi Buket
        </a>
        <a href="{{ route('bestseller') }}"
            style="color:#942A59; font-weight:600; font-size:.9rem; padding:7px 29px; letter-spacing:.29px;">
            Best Seller
        </a>
        <a href="{{ route('informasi') }}"
            style="color:#942A59; font-weight:600; font-size:.9rem; padding:7px 29px; letter-spacing:.29px;">
            Informasi
        </a>
        @auth
        <a href="{{ route('wishlist.index') }}"
            style="color:#942A59; font-weight:600; font-size:.9rem; padding:7px 29px; letter-spacing:.29px;">
            Wish List
        </a>
        @endauth
    </div>

    {{-- Search + User --}}
    <div style="display:flex; align-items:center; gap:8px;">
        <form action="{{ route('search') }}" method="GET"
            style="display:flex; align-items:center; border:1px solid #9c9c9c; border-radius:38px; padding:5px 11px; gap:4px; width:246px;">
            <input name="q" placeholder="Cari Katalog" value="{{ request('q') }}"
                style="border:none; outline:none; font-size:.875rem; width:180px; background:transparent; font-family:'Mulish',sans-serif; color:#6a6a6a; font-weight:300;">
            <button type="submit" style="background:none; border:none; cursor:pointer; display:flex; align-items:center;">
                <span class="material-symbols-outlined" style="font-size:1.2rem; color:#942A59;">search</span>
            </button>
        </form>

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
