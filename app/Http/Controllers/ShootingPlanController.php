<?php

namespace App\Http\Controllers;

use App\Models\ShootingPlan;
use Illuminate\View\View;

class ShootingPlanController extends Controller
{
    public function __invoke(): View
    {
        $plans = ShootingPlan::query()
            ->with('photographer:id,name')
            ->where('is_active', true)
            ->orderBy('base_price_yen')
            ->get();

        return view('plans.index', [
            'plans' => $plans,
        ]);
    }
}
