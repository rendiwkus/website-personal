<?php

use Illuminate\Support\Facades\Route;

$projects = fn () => config('projects.items');

Route::view('/', 'home')->name('home');
Route::view('/tentang', 'about')->name('about');
Route::view('/kontak', 'contact')->name('contact');

Route::get('/proyek', fn () => view('projects.index', ['projects' => $projects()]))->name('projects.index');

Route::get('/proyek/{slug}', function (string $slug) use ($projects) {
    $project = collect($projects())->firstWhere('slug', $slug);

    abort_unless($project, 404);

    return view('projects.show', ['project' => $project]);
})->name('projects.show');

Route::get('/sitemap.xml', function () use ($projects) {
    $urls = collect([route('home'), route('about'), route('projects.index'), route('contact')])
        ->merge(collect($projects())->map(fn ($project) => route('projects.show', $project['slug'])));

    return response()
        ->view('sitemap', ['urls' => $urls])
        ->header('Content-Type', 'application/xml');
})->name('sitemap');
