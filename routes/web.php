<?php

use Illuminate\Support\Facades\Route;
use App\Models\NvtCong;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/test-nvtcong', function () {
    $record = NvtCong::first();
    dd($record); // Dump and Die: shows you all columns inside the Oracle table
});
