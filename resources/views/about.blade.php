@extends('layouts.app')

@section('title', 'Tentang — ' . $site['name'])
@section('description', 'Latar pendidikan, keahlian, pencapaian, dan prinsip kerja ' . $site['name'] . '.')

@section('content')
    <header class="wrap page-head">
        <p class="eyebrow eyebrow--accent">Tentang</p>
        <h1 class="display display--sm">Menulis kode dan merancang cara mengajarkannya.</h1>
        <p class="lead page-head__lead">Halaman ini memuat jalur pendidikan, keahlian, pencapaian, dan cara saya bekerja.</p>
    </header>

    <section class="section section--tight">
        <div class="wrap about-grid">
            <div class="about-portrait">
                <img class="portrait"
                     src="{{ asset('images/portrait.jpg') }}"
                     srcset="{{ asset('images/portrait.webp') }}"
                     width="880" height="1100"
                     alt="Foto {{ $site['name'] }}">
                <div class="portrait__caption">
                    <span class="mono muted">{{ $site['campus'] }}</span>
                </div>
            </div>

            <div class="about-body body-text" data-reveal>
                <p>{{ $site['intro'] }}</p>
                <p>Saya mulai dari web: Laravel di sisi server, Blade dan CSS di sisi tampilan. Cara kerjanya sederhana — bangun halaman yang benar-benar dipakai, bukan yang paling banyak fiturnya. Halaman ini sendiri tidak memakai kerangka CSS atau proses build: satu berkas gaya, satu berkas skrip kecil, sisanya HTML.</p>
                <p>Ketertarikan berikutnya adalah otomasi. Pekerjaan yang berulang saya pecah menjadi peran-peran kecil, lalu saya sambungkan ke agent yang bekerja dengan instruksi sempit dan satu titik koordinasi. Model bahasa dijalankan di server sendiri, sehingga biaya dan data tetap di tangan saya.</p>
                <p>Karena latar pendidikan, saya juga mengerjakan media ajar: video motion yang ditulis sebagai kode, dengan satu berkas timeline yang mengatur durasi, teks, dan narasi. Revisi terjadi di berkas itu, bukan di aplikasi editor.</p>
                <p>{{ $site['beyond'] }}</p>
            </div>
        </div>
    </section>

    <section class="section section--tight" aria-labelledby="edu-title">
        <div class="wrap">
            <div class="section-head">
                <h2 class="h2" id="edu-title">Pendidikan</h2>
            </div>

            @foreach ($site['education'] as $item)
                <div class="entry" data-reveal>
                    <h3 class="h3 entry__title">{{ $item['title'] }}</h3>
                    <p class="entry__org">{{ $item['org'] }}</p>
                    <p class="entry__note">{{ $item['note'] }}</p>
                </div>
            @endforeach
        </div>
    </section>

    <section class="section section--tight" aria-labelledby="honor-title">
        <div class="wrap">
            <div class="section-head">
                <h2 class="h2" id="honor-title">Pencapaian</h2>
            </div>

            @foreach ($site['honors'] as $item)
                <div class="entry entry--accent" data-reveal>
                    <h3 class="h3 entry__title">{{ $item['title'] }}</h3>
                    <p class="entry__note">{{ $item['note'] }}</p>
                </div>
            @endforeach
        </div>
    </section>

    <section class="section section--tight" aria-labelledby="skill-title">
        <div class="wrap">
            <div class="section-head">
                <h2 class="h2" id="skill-title">Keahlian</h2>
                <p class="eyebrow">Dikelompokkan menurut pemakaian, bukan menurut tingkat kemahiran</p>
            </div>

            <dl class="skill-list">
                @foreach ($site['skills'] as $group)
                    <div class="skill-list__row" data-reveal>
                        <dt>{{ $group['label'] }}</dt>
                        <dd>{{ implode(', ', $group['items']) }}</dd>
                    </div>
                @endforeach
            </dl>
        </div>
    </section>

    <section class="section section--tight" aria-labelledby="principle-title">
        <div class="wrap">
            <div class="section-head">
                <h2 class="h2" id="principle-title">Prinsip kerja</h2>
            </div>

            <ol class="principles">
                @foreach ($site['principles'] as $item)
                    <li data-reveal>{{ $item }}</li>
                @endforeach
            </ol>
        </div>
    </section>
@endsection
