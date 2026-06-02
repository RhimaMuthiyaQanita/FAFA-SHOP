@extends('layouts.app')

@section('title', 'Pengaturan Akun — Fafa Shop')

@section('content')

<div style="max-width:1440px; margin:0 auto; padding:40px 120px;">
    <div style="display:flex; gap:32px;">

        {{-- SIDEBAR --}}
        <div style="width:220px; flex-shrink:0;">
            <p style="font-weight:700; font-size:1rem; color:#181818; margin:0 0 16px;">Pengaturan Akun</p>
            <div style="display:flex; flex-direction:column; gap:4px;">
                <a href="{{ route('profile.edit') }}"
                    style="color:#942A59; font-weight:700; font-size:.9rem; text-decoration:none; padding:8px 0;">
                    Profil Anda
                </a>
                <div style="height:1px; background:#eee; margin:8px 0;"></div>
                <p style="font-weight:700; font-size:1rem; color:#181818; margin:0 0 8px;">Lainnya</p>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        style="background:none; border:none; cursor:pointer; color:#942A59; font-size:.9rem; font-family:'Mulish',sans-serif; display:flex; align-items:center; gap:8px; padding:8px 0;">
                        <span class="material-symbols-outlined" style="font-size:1.1rem;">logout</span>
                        Logout
                    </button>
                </form>
            </div>
        </div>

        {{-- CONTENT --}}
        <div style="flex:1;">

            @if(session('status') === 'profile-updated')
            <div style="background:#d4edda; color:#155724; padding:12px 20px; border-radius:6px; margin-bottom:20px; font-size:.875rem;">
                Profil berhasil diperbarui!
            </div>
            @endif

            @if(session('status') === 'password-updated')
            <div style="background:#d4edda; color:#155724; padding:12px 20px; border-radius:6px; margin-bottom:20px; font-size:.875rem;">
                Kata sandi berhasil diperbarui!
            </div>
            @endif

            {{-- Edit Profil --}}
            <div style="background:white; border:1px solid #eee; border-radius:8px; padding:32px; margin-bottom:24px;">
                <h2 style="font-weight:800; font-size:1.2rem; color:#942A59; margin:0 0 24px;">Edit Profil Anda</h2>

                <form method="POST" action="{{ route('profile.update') }}">
                    @csrf
                    @method('PATCH')

                    <div style="display:flex; gap:24px; align-items:start;">
                        <div style="flex:1; display:flex; flex-direction:column; gap:16px;">

                            <div>
                                <label style="font-size:.85rem; color:#555; display:block; margin-bottom:6px;">Nama</label>
                                <input type="text" name="name" value="{{ old('name', $user->name) }}"
                                    style="width:100%; padding:10px 14px; border:1px solid #ddd; border-radius:6px; font-family:'Mulish',sans-serif; font-size:.875rem; outline:none;">
                                @error('name')
                                <p style="color:red; font-size:.8rem; margin:4px 0 0;">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label style="font-size:.85rem; color:#555; display:block; margin-bottom:6px;">Email / Nomor Handphone</label>
                                <input type="text" name="email" value="{{ old('email', $user->email) }}"
                                    style="width:100%; padding:10px 14px; border:1px solid #ddd; border-radius:6px; font-family:'Mulish',sans-serif; font-size:.875rem; outline:none;">
                                @error('email')
                                <p style="color:red; font-size:.8rem; margin:4px 0 0;">{{ $message }}</p>
                                @enderror
                            </div>

                        </div>

                        {{-- Avatar --}}
                        <div style="width:100px; flex-shrink:0; text-align:center;">
                            <div style="width:100px; height:100px; border-radius:8px; background:#F5F1EA; display:flex; align-items:center; justify-content:center; margin-bottom:8px; overflow:hidden; position:relative;">
                                @if($user->avatar)
                                <img src="{{ asset('storage/' . $user->avatar) }}" style="width:100%; height:100%; object-fit:cover;">
                                @else
                                <span style="font-size:2.5rem; font-weight:800; color:#942A59;">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                                @endif
                                <button type="button"
                                    style="position:absolute; top:4px; right:4px; background:white; border:none; border-radius:50%; width:24px; height:24px; cursor:pointer; display:flex; align-items:center; justify-content:center; box-shadow:0 2px 4px rgba(0,0,0,.15);">
                                    <span class="material-symbols-outlined" style="font-size:.9rem; color:#942A59;">edit</span>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div style="margin-top:24px; display:flex; justify-content:flex-end; gap:12px;">
                        <a href="{{ route('home') }}"
                            style="padding:10px 24px; border:1px solid #ddd; border-radius:6px; font-size:.875rem; color:#333; text-decoration:none;">
                            Batal
                        </a>
                        <button type="submit"
                            style="background:#942A59; color:white; border:none; padding:10px 32px; border-radius:6px; font-weight:700; font-size:.875rem; cursor:pointer; font-family:'Mulish',sans-serif;">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>

            {{-- Ganti Kata Sandi --}}
            <div style="background:white; border:1px solid #eee; border-radius:8px; padding:32px;">
                <h2 style="font-weight:800; font-size:1.2rem; color:#181818; margin:0 0 24px;">Ganti Kata Sandi</h2>

                <form method="POST" action="{{ route('profile.password') }}">
                    @csrf
                    @method('PATCH')

                    <div style="display:flex; flex-direction:column; gap:16px;">
                        <div>
                            <label style="font-size:.85rem; color:#555; display:block; margin-bottom:6px;">Kata Sandi saat ini</label>
                            <input type="password" name="current_password" placeholder="••••••••"
                                style="width:100%; padding:10px 14px; border:1px solid #ddd; border-radius:6px; font-family:'Mulish',sans-serif; font-size:.875rem; outline:none;">
                            @error('current_password')
                            <p style="color:red; font-size:.8rem; margin:4px 0 0;">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label style="font-size:.85rem; color:#555; display:block; margin-bottom:6px;">Kata Sandi baru</label>
                            <input type="password" name="password" placeholder="••••••••"
                                style="width:100%; padding:10px 14px; border:1px solid #ddd; border-radius:6px; font-family:'Mulish',sans-serif; font-size:.875rem; outline:none;">
                            @error('password')
                            <p style="color:red; font-size:.8rem; margin:4px 0 0;">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label style="font-size:.85rem; color:#555; display:block; margin-bottom:6px;">Konfirmasi Kata Sandi baru</label>
                            <input type="password" name="password_confirmation" placeholder="••••••••"
                                style="width:100%; padding:10px 14px; border:1px solid #ddd; border-radius:6px; font-family:'Mulish',sans-serif; font-size:.875rem; outline:none;">
                        </div>
                    </div>

                    <div style="margin-top:24px; display:flex; justify-content:flex-end; gap:12px;">
                        <button type="submit"
                            style="background:#942A59; color:white; border:none; padding:10px 32px; border-radius:6px; font-weight:700; font-size:.875rem; cursor:pointer; font-family:'Mulish',sans-serif;">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>

@endsection
