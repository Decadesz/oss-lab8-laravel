<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/kiem-tra-db', function () {
    $db = \Illuminate\Support\Facades\DB::connection();

    return response()->json([
        'database' => $db->selectOne('SELECT DATABASE() AS ten')->ten,
        'so_migration' => $db->table('migrations')->count(),
    ]);
});