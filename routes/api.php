<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:api');
Route::get('test-oracle', function () {
    $param = DB::connection('oracle')->table('users')->get();
    dd($param);
});

Route::post('/upload-certificat', function (Request $request) {
    if ($request->hasFile('file')) {
        $file = $request->file('file');
        $fileName = time().'_'.$file->getClientOriginalName();
        $file->move(public_path('certificats'), $fileName);
        return response()->json(['path' => 'certificats/' . $fileName]);
    }
    return response()->json(['error' => 'No file uploaded'], 400);
});
