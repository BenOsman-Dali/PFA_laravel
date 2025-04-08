<?php

use Illuminate\Support\Facades\Route;
use App\Models\NvtCong;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/test-nvtcong', function () {
    $record = NvtCong::where('IDT_MATAG', '38370')->first();

    if ($record) {
        return response()->json($record); // 👈 Show nicely in JSON instead of dd()
    } else {
        return response()->json(['message' => 'No record found for IDT_MATAG 38370'], 404);
    }
});
