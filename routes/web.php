<?php

use Illuminate\Support\Facades\Route;

Route::get('/account-code-recommender/{step?}', function ($step = 1) {
    return view('account-code-recommender', compact('step'));
});

Route::get('/ledger', function () {
    return view('ledger'); 
});


Route::get('/posting', function () {
    return view('posting');   // ini nama file di resources/views/posting.blade.php
});

Route::get('/trial-balance', function () {
    return view('trial-balance');  // ini nama file di resources/views/trial-balance.blade.php
});
