@extends('layouts.app')

@php($labels = config('projects.status_labels'))

@section('title', $project['title'] . ' — ' . $site['name'])
@section('description', $project['summary'])

@section('content')
    <header class="wrap page-head">
        <a class="mono muted link-plain back-link" href="{{ route('projects.index') }}">&larr; Semua proyek</a>
        <p class="eyebrow eyebrow--accent">{{ $project['category'] }}</p>
        <h1 class="display display--project">{{ $project['title'] }}</h1>
        <p class="lead page-head__lead">{{ $project['summary'] }}</p>
    </header>

    <section class="section section--tight">
        <div class="wrap detail-grid">
            <div class="detail-meta" data-reveal>
                <dl>
                    <div>
                        <dt>Status</dt>
                        <dd>
                            <span class="status status--{{ $project['status'] }}">{{ $labels[$project['status']] ?? $project['status'] }}</span>
                        </dd>
                    </div>

                    @if ($project['role'])
                        <div>
                            <dt>Peran</dt>
                            <dd>{{ $project['role'] }}</dd>
                        </div>
                    @endif

                    @if ($project['year'])
                        <div>
                            <dt>Tahun</dt>
                            <dd>{{ $project['year'] }}</dd>
                        </div>
                    @endif

                    @if ($project['technologies'])
                        <div>
                            <dt>Teknologi</dt>
                            <dd>{{ implode(', ', $project['technologies']) }}</dd>
                        </div>
                    @endif

                    @if ($project['repository'] || $project['demo'])
                        <div>
                            <dt>Tautan</dt>
                            <dd>
                                @if ($project['repository'])
                                    <a href="{{ $project['repository'] }}" target="_blank" rel="noopener noreferrer">Repositori</a>
                                @endif
                                @if ($project['demo'])
                                    <a href="{{ $project['demo'] }}" target="_blank" rel="noopener noreferrer">Demo</a>
                                @endif
                            </dd>
                        </div>
                    @endif
                </dl>
            </div>

            <div class="detail-body">
                @if ($project['problem'])
                    <section data-reveal>
                        <h2>Latar</h2>
                        <p>{{ $project['problem'] }}</p>
                    </section>
                @endif

                @if ($project['approach'])
                    <section data-reveal>
                        <h2>Pendekatan</h2>
                        <p>{{ $project['approach'] }}</p>
                    </section>
                @endif

                @if ($project['contributions'])
                    <section data-reveal>
                        <h2>Yang saya kerjakan</h2>
                        <ol>
                            @foreach ($project['contributions'] as $item)
                                <li>{{ $item }}</li>
                            @endforeach
                        </ol>
                    </section>
                @endif

                @if ($project['outcome'])
                    <section data-reveal>
                        <h2>Hasil</h2>
                        <p>{{ $project['outcome'] }}</p>
                    </section>
                @endif

                @if ($project['limitations'])
                    <section class="callout" data-reveal>
                        <h2>Keterbatasan</h2>
                        <p>{{ $project['limitations'] }}</p>
                    </section>
                @endif
            </div>
        </div>
    </section>
@endsection
