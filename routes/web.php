<?php

use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('index');
});
Route::get('/home', function () {
    return view('index');
});
Route::get('/berita1', function () {
    return view('berita1');
});
Route::get('/berita2', function () {
    return view('berita2');
});
Route::get('/berita3', function () {
    return view('berita3');
});
Route::get('/sejarah', function () {
    return view('sejarah');
});
Route::get('/faq', function () {
    return view('faq');
});

Route::get('/sekilas', fn() => view('sekilas'));
Route::get('/struktur', fn() => view('suo'));
Route::get('/visi-misi', fn() => view('aka'));
