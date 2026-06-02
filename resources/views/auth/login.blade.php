@extends('layouts.app')

@section('title', 'Login — Fafa Shop')

@section('content')

<div style="min-height:80vh; display:flex; align-items:center; justify-content:center; padding:40px 120px; background:white;">
    <div style="display:flex; width:100%; max-width:1100px; gap:80px; align-items:center;">

        {{-- KIRI: Gambar --}}
        <div style="flex:1; border-radius:12px; overflow:hidden; height:420px;">
            <img src="{{ asset('images/hero.png') }}" alt="Fafa Shop"
                style="width:100%; height:100%; object-fit:cover;">
        </div>

        {{-- KANAN: Form --}}
        <div style="flex:1;">
            <h1 style="font-weight:800; font-size:2rem; color:#181818; margin:0 0 8px;">Login ke FaFa Shop</h1>
            <p style="color:#747474; font-size:.95rem; margin:0 0 28px;">Login untuk akses akun FaFa Shopmu</p>

            {{-- Error --}}
            @if($errors->any())
            <div style="background:#fff0f3; border:1px solid #ffb3c1; border-radius:8px; padding:12px 16px; margin-bottom:20px; font-size:.875rem; color:#c0392b;">
                @foreach($errors->all() as $error)
                    <p style="margin:0;">{{ $error }}</p>
                @endforeach
            </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                {{-- Email / No HP --}}
                <div style="margin-bottom:16px;">
                    <label style="font-size:.85rem; font-weight:600; color:#333; display:block; margin-bottom:6px;">Email atau Nomor Telepon</label>
                    <input type="text" name="email" value="{{ old('email') }}" placeholder="081000000000"
                        style="width:100%; padding:12px 16px; border:1px solid #ddd; border-radius:8px; font-family:'Mulish',sans-serif; font-size:.95rem; outline:none; box-sizing:border-box;"
                        onfocus="this.style.borderColor='#942A59'" onblur="this.style.borderColor='#ddd'">
                </div>

                {{-- Kata Sandi --}}
                <div style="margin-bottom:12px; position:relative;">
                    <label style="font-size:.85rem; font-weight:600; color:#333; display:block; margin-bottom:6px;">Kata Sandi</label>
                    <input type="password" name="password" id="password" placeholder="••••••••••••"
                        style="width:100%; padding:12px 44px 12px 16px; border:1px solid #ddd; border-radius:8px; font-family:'Mulish',sans-serif; font-size:.95rem; outline:none; box-sizing:border-box;"
                        onfocus="this.style.borderColor='#942A59'" onblur="this.style.borderColor='#ddd'">
                    <button type="button" onclick="togglePassword()"
                        style="position:absolute; right:14px; bottom:12px; background:none; border:none; cursor:pointer; color:#747474;">
                        <span class="material-symbols-outlined" id="eye-icon" style="font-size:1.2rem;">visibility_off</span>
                    </button>
                </div>

                {{-- Ingat saya + Lupa password --}}
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px;">
                    <label style="display:flex; align-items:center; gap:8px; font-size:.875rem; color:#333; cursor:pointer;">
                        <input type="checkbox" name="remember" style="accent-color:#942A59; width:16px; height:16px;">
                        Ingat saya
                    </label>
                    @if(Route::has('password.request'))
                    <a href="{{ route('password.request') }}"
                        style="font-size:.875rem; color:#942A59; font-weight:600; text-decoration:none;">
                        Lupa Kata Sandi
                    </a>
                    @endif
                </div>

                {{-- Tombol Login --}}
                <button type="submit"
                    style="width:100%; background:#2e7d32; color:white; padding:13px; border:none; border-radius:8px; font-family:'Mulish',sans-serif; font-weight:700; font-size:1rem; cursor:pointer; margin-bottom:16px;">
                    Login
                </button>

                {{-- Link Daftar --}}
                <p style="text-align:center; font-size:.875rem; color:#747474; margin:0 0 16px;">
                    Belum memiliki akun?
                    <a href="{{ route('register') }}" style="color:#942A59; font-weight:700; text-decoration:none;">Daftar Sekarang</a>
                </p>

                {{-- Divider --}}
                <div style="display:flex; align-items:center; gap:12px; margin-bottom:16px;">
                    <div style="flex:1; height:1px; background:#eee;"></div>
                    <span style="font-size:.8rem; color:#aaa;">atau Login menggunakan</span>
                    <div style="flex:1; height:1px; background:#eee;"></div>
                </div>

                {{-- Google --}}
                <a href="#"
                    style="display:flex; align-items:center; justify-content:center; gap:10px; width:100%; padding:12px; border:1px solid #ddd; border-radius:8px; text-decoration:none; color:#333; font-weight:600; font-size:.95rem; background:white; box-sizing:border-box;">
                    <img src="https://www.google.com/favicon.ico" style="width:18px; height:18px;">
                    Login menggunakan Google
                </a>

            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
function togglePassword() {
    const input = document.getElementById('password');
    const icon = document.getElementById('eye-icon');
    if (input.type === 'password') {
        input.type = 'text';
        icon.textContent = 'visibility';
    } else {
        input.type = 'password';
        icon.textContent = 'visibility_off';
    }
}
</script>
@endpush

@endsection
