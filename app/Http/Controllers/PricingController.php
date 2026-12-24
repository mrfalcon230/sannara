<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

final class PricingController extends Controller
{
    public function __invoke(Request $request): View
    {
        return view('pricing', [
            'plans' => config('sannara.plans'),
            'current' => $request->user()?->currentPlan() ?? 'free',
        ]);
    }
}
