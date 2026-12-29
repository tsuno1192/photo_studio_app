<?php

namespace App\Http\Controllers\Studio;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreShootingPlanRequest;
use App\Http\Requests\UpdateShootingPlanRequest;
use App\Models\ShootingPlan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ShootingPlanController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', ShootingPlan::class);

        $plans = ShootingPlan::query()
            ->where('photographer_id', $request->user()->id)
            ->latest()
            ->paginate(15);

        return view('studio.plans.index', [
            'plans' => $plans,
        ]);
    }

    public function create(): View
    {
        Gate::authorize('create', ShootingPlan::class);

        return view('studio.plans.create');
    }

    public function store(StoreShootingPlanRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $plan = ShootingPlan::query()->create([
            'photographer_id' => $request->user()->id,
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'duration_minutes' => $validated['duration_minutes'],
            'buffer_minutes' => $validated['buffer_minutes'],
            'base_price_yen' => $validated['base_price_yen'],
            'tax_rate' => $validated['tax_rate'],
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('studio.plans.index')
            ->with('status', "撮影プラン「{$plan->title}」を作成しました。");
    }

    public function edit(ShootingPlan $plan): View
    {
        Gate::authorize('update', $plan);

        return view('studio.plans.edit', [
            'plan' => $plan,
        ]);
    }

    public function update(UpdateShootingPlanRequest $request, ShootingPlan $plan): RedirectResponse
    {
        $validated = $request->validated();

        $plan->update([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'duration_minutes' => $validated['duration_minutes'],
            'buffer_minutes' => $validated['buffer_minutes'],
            'base_price_yen' => $validated['base_price_yen'],
            'tax_rate' => $validated['tax_rate'],
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('studio.plans.index')
            ->with('status', "撮影プラン「{$plan->title}」を更新しました。");
    }

    public function toggleActive(ShootingPlan $plan): RedirectResponse
    {
        Gate::authorize('update', $plan);

        $plan->update([
            'is_active' => ! $plan->is_active,
        ]);

        $label = $plan->is_active ? '公開中' : '非公開';

        return back()->with('status', "プランを「{$label}」に切り替えました。");
    }
}
