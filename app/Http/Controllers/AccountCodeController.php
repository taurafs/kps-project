<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AccountCodeController extends Controller
{
    public function show($step = 1)
    {
        // Validasi step (hanya boleh 1–3)
        $step = in_array($step, [1, 2, 3]) ? $step : 1;

        // Kirim step ke view
        return view('dashboard.account-code-recommender', compact('step'));
    }
}
