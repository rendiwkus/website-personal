@extends('layouts.app')

@section('title', 'Proyek — ' . $site['name'])
@section('description', 'Daftar proyek ' . $site['name'] . ': peran, hasil, dan batasannya.')

@section('content')
    <header class="wrap page-head">
        <p class="eyebrow eyebrow--accent">Proyek</p>
        <h1 class="display display--sm">Yang sudah dikerjakan, apa adanya.</h1>
        <p class="lead page-head__lead">Setiap entri menyebutkan peran, hasil, dan batasannya. Kalau tautan repo belum ada, berarti proyeknya belum dipublikasikan.</p>
    </header>

    <section class="section section--tight">
        <div class="wrap">
            <div class="work">
                @foreach ($projects as $project)
                    @include('partials.work-row', ['project' => $project, 'index' => $loop->index])
                @endforeach
            </div>

            <p class="small muted note" data-reveal>Daftar ini bertambah hanya saat pekerjaan berikutnya benar-benar selesai atau sudah bisa ditunjukkan.</p>
        </div>
    </section>
@endsection
