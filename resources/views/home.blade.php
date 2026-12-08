@extends('layouts.app')

@section('title', $site['name'] . ' — ' . $site['role'])
@section('description', $site['tagline'])

@section('content')
    <section class="hero">
        <div class="wrap hero__grid">
            <div>
                <div class="hero__meta">
                    <p class="eyebrow eyebrow--accent">{{ $site['role_short'] }}</p>
                    <p class="eyebrow">{{ $site['campus_short'] }} &middot; {{ $site['location'] }}</p>
                </div>

                <h1 class="display">{{ $site['name'] }}</h1>

                <p class="lead">{{ $site['intro'] }}</p>

                <div class="hero__actions">
                    <a class="btn" href="{{ route('projects.index') }}">
                        Lihat proyek <span class="btn__arrow" aria-hidden="true">&#8594;</span>
                    </a>
                    <a class="btn btn--ghost" href="{{ route('about') }}">Tentang saya</a>
                </div>
            </div>

            <div class="hero__portrait">
                <img class="portrait"
                     src="{{ asset('images/portrait.jpg') }}"
                     srcset="{{ asset('images/portrait.webp') }}"
                     width="880" height="1100"
                     alt="Foto {{ $site['name'] }}"
                     fetchpriority="high">
                <div class="portrait__caption">
                    <span class="mono muted">Arsip pribadi</span>
                    <span class="mono muted">{{ $site['location'] }}</span>
                </div>
            </div>
        </div>
    </section>

    <section class="section" aria-labelledby="focus-title">
        <div class="wrap">
            <div class="section-head" data-reveal>
                <h2 class="h2" id="focus-title">Yang saya kerjakan</h2>
                <p class="eyebrow">Tiga bidang, satu benang merah: membuat sesuatu yang dipakai</p>
            </div>

            <div class="focus-list">
                @foreach ($site['focus'] as $item)
                    <article class="focus-item" data-reveal>
                        <span class="focus-item__num">{{ sprintf('%02d', $loop->iteration) }}</span>
                        <h3 class="h3">{{ $item['title'] }}</h3>
                        <p>{{ $item['body'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section section--tight" aria-labelledby="work-title">
        <div class="wrap">
            <div class="section-head">
                <h2 class="h2" id="work-title">Karya pilihan</h2>
                <a class="btn btn--ghost" href="{{ route('projects.index') }}">
                    Semua proyek <span class="btn__arrow" aria-hidden="true">&#8594;</span>
                </a>
            </div>

            <div class="work">
                @foreach (collect(config('projects.items'))->where('featured', true)->values() as $project)
                    @include('partials.work-row', ['project' => $project, 'index' => $loop->index])
                @endforeach
            </div>
        </div>
    </section>

    <section class="strip">
        <div class="wrap strip__grid">
            <div>
                <p class="eyebrow">Sedang dikerjakan</p>
                <h2 class="h2">Vektor kerja bulan ini</h2>
            </div>

            <ol data-reveal>
                @foreach ($site['now'] as $item)
                    <li><span>{{ sprintf('%02d', $loop->iteration) }}</span><span>{{ $item }}</span></li>
                @endforeach
            </ol>
        </div>
    </section>

    <section class="section section--tight">
        <div class="wrap section-head section-head--bare" data-reveal>
            <div>
                <h2 class="h2">Punya pertanyaan atau tawaran kerja sama?</h2>
                <p class="body-text note">Saya terbuka untuk proyek web, prototipe alur AI agent, dan produksi media pembelajaran.</p>
            </div>
            <a class="btn" href="{{ route('contact') }}">
                Hubungi saya <span class="btn__arrow" aria-hidden="true">&#8594;</span>
            </a>
        </div>
    </section>
@endsection
