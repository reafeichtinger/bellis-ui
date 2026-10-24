<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

Route::middleware('web')->prefix(config('bellis.route_prefix'))->get('/bellis/toogle-sidebar', function (Request $request) {
    if ($request->collapsed) {
        session(['bellis-sidebar-collapsed' => $request->collapsed]);
    }
})->name('bellis.toogle-sidebar');

Route::middleware('web')->prefix(config('bellis.route_prefix'))->get('/bellis/spotlight', function (Request $request) {
    return app()->make(config('bellis.components.spotlight.class'))->search($request);
})->name('bellis.spotlight');

Route::middleware(['web', 'auth'])->prefix(config('bellis.route_prefix'))->post('/bellis/upload', function (Request $request) {
    $disk = $request->disk ?? 'public';
    $folder = $request->folder ?? 'editor';

    /** @var Storage $storage */
    $storage = Storage::disk($disk);
    $file = $storage->put($folder, $request->file('file'), 'public');
    $url = $storage->url($file);

    return ['location' => $url];
})->name('bellis.upload');
