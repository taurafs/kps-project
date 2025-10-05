<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AccountCodeController;

Route::get('/account-code-recommender/{step?}', function ($step = 1) {
    return view('dashboard.account-code-recommender', [
        'step' => (int) $step
    ]);
})->name('account-code-recommender.show');

Route::view('/dashboard/ledger', 'dashboard.ledger')->name('ledger');

Route::view('/dashboard/posting', 'dashboard.posting')->name('posting');
Route::view('/dashboard/trial-balance', 'dashboard.trial-balance')->name('trial-balance');
Route::view('/dashboard/finance-report', 'dashboard.finance-report')->name('finance-report');
