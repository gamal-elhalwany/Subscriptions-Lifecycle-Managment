<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Plan;
use Illuminate\Http\Request;

class PlanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $plans = Plan::with('prices')->where('is_active', true)->get();

        return response()->json([
            'status' => 'success',
            'data'   => $plans,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'                         => 'required|string|max:255',
            'description'                  => 'nullable|string',
            'trial_days'                   => 'integer|min:0',
            'is_active'                    => 'boolean',
            'prices'                       => 'required|array|min:1',
            'prices.*.amount'              => 'required|numeric|min:0',
            'prices.*.currency'            => 'required|string|size:3',
            'prices.*.billing_cycle'       => 'required|in:monthly,yearly',
        ]);

        $plan = Plan::create([
            'name'        => $validated['name'],
            'description' => $validated['description'] ?? null,
            'trial_days'  => $validated['trial_days'] ?? 0,
            'is_active'   => $validated['is_active'] ?? true,
        ]);

        $plan->prices()->createMany($validated['prices']);

        return response()->json([
            'status'  => 'success',
            'message' => 'Plan created successfully',
            'data'    => $plan->load('prices'),
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Plan $plan)
    {
        return response()->json([
            'status' => 'success',
            'data'   => $plan->load('prices'),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Plan $plan)
    {
        $validated = $request->validate([
            'name'        => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'trial_days'  => 'sometimes|integer|min:0',
            'is_active'   => 'sometimes|boolean',
        ]);

        $plan->update($validated);

        return response()->json([
            'status'  => 'success',
            'message' => 'Plan updated successfully',
            'data'    => $plan->load('prices'),
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Plan $plan)
    {
        $plan->delete();

        return response()->json([
            'status'  => 'success',
            'message' => 'Plan deleted successfully',
        ]);
    }
}
