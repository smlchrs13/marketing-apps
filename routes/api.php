<?php

use Illuminate\Support\Facades\DB;

Route::get('/master-data', function () {
    return response()->json([
        'lembaga' => DB::table('master_lembaga')->get(),
        'kelas'   => DB::table('master_kelas')->get(),
        'tahun'   => DB::table('master_tahun_ajaran')->get(),
        'jenis'   => DB::table('master_jenis_ajuan')->get(),
    ]);
});