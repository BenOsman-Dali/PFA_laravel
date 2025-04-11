<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:api');

Route::get('test-oracle', function () {
    $data = DB::connection('oracle')
        ->table('GRH_OCT.MVTPAIE')  // 👈 correct table name
        ->limit(10)                 // limit 10 results
        ->get();

    dd($data); // dump everything to check
});
