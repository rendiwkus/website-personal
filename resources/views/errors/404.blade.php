@extends('layouts.app')

@section('title', 'Halaman tidak ditemukan — ' . $site['name'])

@section('content')
    <header class="wrap page-head">
        <p class="eyebrow eyebrow--accent">404</p>
        <h1 class="display display--sm">Halaman ini tidak ada.</h1>
        <p class="lead page-head__lead">Alamatnya mungkin salah ketik, atau halamannya sudah dipindahkan.</p>
        <div class="hero__actions">
            <a class="btn" href="{{ route('home') }}">Kembali ke beranda <span class="btn__arrow" aria-hidden="true">&#8594;</span></a>
            <a class="btn btn--ghost" href="{{ route('projects.index') }}">Lihat proyek</a>
        </div>
    </header>
@endsection
