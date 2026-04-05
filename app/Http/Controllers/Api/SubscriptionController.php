<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Plan;
use App\Models\Subscription;
use App\Services\SubscriptionService;
use Illuminate\Http\Request;

// all comments are by Eng/Gamal Elhalwany.
class SubscriptionController extends Controller
{
    public function __construct(protected SubscriptionService $subscriptionService) 
    {
        //
    }

    /**
     * Get the current subscription for a user.
     */
    public function index(Request $request)
    {
        $subscription = Subscription::with(['plan', 'planPrices'])->where('user_id', $request->user()->id)
            ->latest()->first();

        return response()->json([
            'status' => 'success',
            'data'   => $subscription,
        ]);
    }

    /**
     * Create a new subscription for the user.
     */
    public function subscribe(Request $request)
    {
        $validated = $request->validate([
            'plan_id'       => 'required|exists:plans,id',
            'plan_price_id' => 'required|exists:plan_prices,id',
        ]);

        $plan = Plan::findOrFail($validated['plan_id']);

        $subscription = $this->subscriptionService->subscribe(
            user: $request->user(),
            plan: $plan,
            planPriceId: $validated['plan_price_id']
        );

        return response()->json([
            'status'  => 'success',
            'message' => 'Subscribed successfully',
            'data'    => $subscription,
        ], 201);
    }

    /**
     * Cancel the specified subscription.
     */
    public function cancel(Request $request)
    {
        $subscription = Subscription::where('user_id', $request->user()->id)
            ->whereIn('status', ['trialing', 'active', 'past_due'])
            ->firstOrFail();

        $this->subscriptionService->cancel($subscription);

        return response()->json([
            'status'  => 'success',
            'message' => 'Subscription canceled successfully',
        ]);
    }

    /**
     * Handle a successful payment for the subscription.
     */
    public function recordPayment(Request $request)
    {
        $subscription = Subscription::where('user_id', $request->user()->id)
            ->where('status', 'past_due')->firstOrFail();

        $this->subscriptionService->recordSuccessfulPayment($subscription);

        return response()->json([
            'status'  => 'success',
            'message' => 'Payment recorded successfully',
            'data'    => $subscription->fresh(),
        ]);
    }

    /**
     * Handle a failed payment for the subscription.
     */
    public function failPayment(Request $request)
    {
        $subscription = Subscription::where('user_id', $request->user()->id)
            ->where('status', 'active')->firstOrFail();

        $this->subscriptionService->handleFailedPayment($subscription);

        return response()->json([
            'status'  => 'success',
            'message' => 'Payment failed, grace period started',
            'data'    => $subscription->fresh(),
        ]);
    }
}
