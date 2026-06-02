@extends('layouts.app')

@section('title', 'Daftar — Fafa Shop')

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
            <h1 style="font-weight:800; font-size:2rem; color:#181818; margin:0 0 8px;">Buat Akun</h1>
            <p style="color:#747474; font-size:.95rem; margin:0 0 28px;">Isi identitas anda dibawah ini</p>

            {{-- Error --}}
            @if($errors->any())
            <div style="background:#fff0f3; border:1px solid #ffb3c1; border-radius:8px; padding:12px 16px; margin-bottom:20px; font-size:.875rem; color:#c0392b;">
                @foreach($errors->all() as $error)
                    <p style="margin:0;">{{ $error }}</p>
                @endforeach
            </div>
            @endif

            <form method="POST" action="{{ route('register') }}">
                @csrf

                {{-- Nama --}}
                <div style="margin-bottom:16px;">
                    <label style="font-size:.85rem; font-weight:600; color:#333; display:block; margin-bottom:6px;">Nama</label>
                    <input type="text" name="name" value="{{ old('name') }}" placeholder="Nama lengkap"
                        style="width:100%; padding:12px 16px; border:1px solid #ddd; border-radius:8px; font-family:'Mulish',sans-serif; font-size:.95rem; outline:none; box-sizing:border-box;"
                        onfocus="this.style.borderColor='#942A59'" onblur="this.style.borderColor='#ddd'">
                </div>

                {{-- Email / No HP --}}
                <div style="margin-bottom:16px;">
                    <label style="font-size:.85rem; font-weight:600; color:#333; display:block; margin-bottom:6px;">Email atau Nomor Telepon</label>
                    <input type="text" name="email" value="{{ old('email') }}" placeholder="Email atau nomor telepon"
                        style="width:100%; padding:12px 16px; border:1px solid #ddd; border-radius:8px; font-family:'Mulish',sans-serif; font-size:.95rem; outline:none; box-sizing:border-box;"
                        onfocus="this.style.borderColor='#942A59'" onblur="this.style.borderColor='#ddd'">
                </div>

                {{-- Kata Sandi --}}
                <div style="margin-bottom:24px; position:relative;">
                    <label style="font-size:.85rem; font-weight:600; color:#333; display:block; margin-bottom:6px;">Kata Sandi</label>
                    <input type="password" name="password" id="password" placeholder="Minimal 8 karakter"
                        style="width:100%; padding:12px 44px 12px 16px; border:1px solid #ddd; border-radius:8px; font-family:'Mulish',sans-serif; font-size:.95rem; outline:none; box-sizing:border-box;"
                        onfocus="this.style.borderColor='#942A59'" onblur="this.style.borderColor='#ddd'">
                    <button type="button" onclick="togglePassword()"
                        style="position:absolute; right:14px; bottom:12px; background:none; border:none; cursor:pointer; color:#747474;">
                        <span class="material-symbols-outlined" id="eye-icon" style="font-size:1.2rem;">visibility_off</span>
                    </button>
                    <input type="hidden" name="password_confirmation" id="password_confirmation">
                </div>

                {{-- Tombol Buat Akun --}}
                <button type="submit" id="submit-btn"
                    style="width:100%; background:#2e7d32; color:white; padding:13px; border:none; border-radius:8px; font-family:'Mulish',sans-serif; font-weight:700; font-size:1rem; cursor:pointer; margin-bottom:16px;">
                    Buat Akun
                </button>

                {{-- Tombol Google --}}
                <a href="#"
                    style="display:flex; align-items:center; justify-content:center; gap:10px; width:100%; padding:12px; border:1px solid #ddd; border-radius:8px; text-decoration:none; color:#333; font-weight:600; font-size:.95rem; background:white; box-sizing:border-box; margin-bottom:16px;">
                    <img src="https://www.google.com/favicon.ico" style="width:18px; height:18px;">
                    Masuk dengan Google
                </a>

                {{-- Link Login --}}
                <p style="text-align:center; font-size:.875rem; color:#747474; margin:0;">
                    Sudah memiliki akun?
                    <a href="{{ route('login') }}" style="color:#942A59; font-weight:700; text-decoration:none;">Login</a>
                </p>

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

// Sync password confirmation (karena field tersembunyi)
document.getElementById('password').addEventListener('input', function() {
    document.getElementById('password_confirmation').value = this.value;
});
</script>
@endpush

@endsection
