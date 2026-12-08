@extends('layouts.app')

@section('title', 'Kontak — ' . $site['name'])
@section('description', 'Cara menghubungi ' . $site['name'] . '.')

@section('content')
    <header class="wrap page-head">
        <p class="eyebrow eyebrow--accent">Kontak</p>
        <h1 class="display display--sm">Mari berdiskusi.</h1>
        <p class="lead page-head__lead">
            @if ($site['email'])
                Saya membalas paling cepat lewat email. Untuk pekerjaan yang sedang berjalan, repositori GitHub memberi gambaran lebih lengkap.
            @else
                Untuk pekerjaan yang sedang berjalan, repositori GitHub memberi gambaran lebih lengkap.
            @endif
        </p>
    </header>

    <section class="section section--tight">
        <div class="wrap contact-grid">
            <div>
                <div class="contact-list">
                    @if ($site['email'])
                        <div class="contact-item" data-reveal>
                            <div>
                                <span class="contact-item__label">Email</span>
                                <span class="contact-item__value">{{ $site['email'] }}</span>
                            </div>
                            <button class="copy-btn" type="button" data-copy="{{ $site['email'] }}">Salin</button>
                        </div>
                    @endif

                    <a class="contact-item" href="{{ $site['github'] }}" target="_blank" rel="noopener noreferrer" data-reveal>
                        <div>
                            <span class="contact-item__label">GitHub</span>
                            <span class="contact-item__value">{{ preg_replace('#^https?://#', '', $site['github']) }}</span>
                        </div>
                        <span class="work-row__arrow" aria-hidden="true">&#8599;</span>
                    </a>

                    <a class="contact-item" href="{{ $site['instagram'] }}" target="_blank" rel="noopener noreferrer" data-reveal>
                        <div>
                            <span class="contact-item__label">Instagram</span>
                            <span class="contact-item__value">@rendi_w15</span>
                        </div>
                        <span class="work-row__arrow" aria-hidden="true">&#8599;</span>
                    </a>

                    <a class="contact-item" href="{{ $site['tiktok'] }}" target="_blank" rel="noopener noreferrer" data-reveal>
                        <div>
                            <span class="contact-item__label">TikTok</span>
                            <span class="contact-item__value">@rendixv</span>
                        </div>
                        <span class="work-row__arrow" aria-hidden="true">&#8599;</span>
                    </a>

                    @if ($site['linkedin'])
                        <a class="contact-item" href="{{ $site['linkedin'] }}" target="_blank" rel="noopener noreferrer" data-reveal>
                            <div>
                                <span class="contact-item__label">LinkedIn</span>
                                <span class="contact-item__value">{{ preg_replace('#^https?://#', '', $site['linkedin']) }}</span>
                            </div>
                            <span class="work-row__arrow" aria-hidden="true">&#8599;</span>
                        </a>
                    @endif

                    <div class="contact-item" data-reveal>
                        <div>
                            <span class="contact-item__label">Lokasi</span>
                            <span class="contact-item__value">{{ $site['location'] }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <div>
                <p class="eyebrow">Yang bisa saya bantu</p>
                <ol class="principles principles--spaced">
                    <li data-reveal>Pembuatan halaman dan aplikasi web dengan Laravel.</li>
                    <li data-reveal>Prototipe alur kerja AI agent untuk pekerjaan yang berulang.</li>
                    <li data-reveal>Video motion untuk materi pembelajaran atau presentasi.</li>
                </ol>
            </div>
        </div>
    </section>
@endsection
