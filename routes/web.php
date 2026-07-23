<?php

use Illuminate\Support\Facades\Route;

Route::get('/beranda', function () {
    return view('layouts.app');
});

Route::get('/about', function () {
    return view('layouts.tentang');
});

Route::get('/kegiatan', function () {
    return view('kegiatan');
});
