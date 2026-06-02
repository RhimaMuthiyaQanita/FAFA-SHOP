@extends('layouts.app')

@section('title', 'Informasi — Fafa Shop')

@section('content')

{{-- HERO SECTION dengan background foto --}}
<div style="position:relative; min-height:600px; overflow:hidden;">

    {{-- Background Image --}}
    <img src="{{ asset('images/hero.png') }}" alt="Fafa Shop"
        style="position:absolute; inset:0; width:100%; height:100%; object-fit:cover;">

    {{-- Overlay gelap --}}
    <div style="position:absolute; inset:0; background:rgba(0,0,0,0.45);"></div>

    {{-- Konten di atas foto --}}
    <div style="position:relative; z-index:1; padding:80px 120px; max-width:900px;">

        <h1 style="font-family:'Coda Caption',sans-serif; font-weight:800; font-size:3rem; color:white; margin:0 0 32px; letter-spacing:2px;">
            FAFA SHOP
        </h1>

        <p style="font-size:1.05rem; color:white; line-height:1.8; margin:0 0 20px;">
            FAFA SHOP merupakan destinasi pilihan untuk fashion wanita dan buket bunga berkualitas. Kami menyediakan beragam koleksi dress, atasan, dan busana wanita yang dirancang mengikuti tren, nyaman digunakan, serta tetap terjangkau. Setiap produk dipilih dengan cermat untuk mendukung penampilan yang percaya diri, baik untuk aktivitas sehari-hari maupun acara spesial.
        </p>

        <p style="font-size:1.05rem; color:white; line-height:1.8; margin:0 0 20px;">
            Selain fashion, FAFA SHOP juga menghadirkan buket bunga dengan desain menarik dan penuh makna, cocok untuk berbagai momen seperti wisuda, ulang tahun, anniversary, dan hadiah untuk orang terdekat.
        </p>

        <p style="font-size:1.05rem; color:white; line-height:1.8; margin:0 0 48px;">
            Kami berkomitmen memberikan pengalaman belanja yang mudah, didukung dengan pengiriman yang cepat dan pelayanan yang responsif, sehingga setiap pelanggan mendapatkan layanan terbaik.
        </p>

        <a href="{{ route('home') }}"
            style="display:inline-block; background:white; color:#181818; padding:14px 60px; border-radius:30px; font-weight:700; font-size:1rem; text-decoration:none; text-align:center;">
            Mulai Belanja
        </a>

    </div>
</div>

@endsection
