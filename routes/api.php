<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Nuwave\Lighthouse\Support\Http\Controllers\GraphQLController;

Route::match(['POST', 'OPTIONS'], '/graphql', function (Request $request) {
    // ✅ Manually set CORS headers
    $headers = [
        'Access-Control-Allow-Origin' => 'http://172.20.200.11',
        'Access-Control-Allow-Methods' => 'POST, OPTIONS',
        'Access-Control-Allow-Headers' => 'Content-Type, Authorization, X-Requested-With',
    ];

    // 🛑 Preflight request (OPTIONS) → return 204 with headers
    if ($request->getMethod() === 'OPTIONS') {
        return response('', 204)->withHeaders($headers);
    }

    // ✅ Forward to GraphQL controller with headers
    return app(GraphQLController::class)->__invoke($request)->withHeaders($headers);
});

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
