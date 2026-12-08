@php($labels = config('projects.status_labels'))

<a class="work-row" href="{{ route('projects.show', $project['slug']) }}" data-reveal>
    <span class="work-row__num">{{ sprintf('%02d', $index + 1) }}</span>
    <span class="work-row__title">{{ $project['title'] }}</span>
    <span class="work-row__meta">
        <span class="status status--{{ $project['status'] }}">{{ $labels[$project['status']] ?? $project['status'] }}</span>
        <span>{{ $project['category'] }}</span>
        <span class="work-row__arrow" aria-hidden="true">&#8599;</span>
    </span>
    <span class="work-row__sub">{{ $project['summary'] }}</span>
</a>
