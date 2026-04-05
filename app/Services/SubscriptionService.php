<?php

namespace App\Services;

use App\Models\Plan;
use App\Models\Subscription;
use App\Models\User;
use Carbon\Carbon;

class SubscriptionService
{
    /**
     * user can subscribe to a specific plan
     * if the plan has trial, subscription will start with trialing status and trial_ends_at will be set
     * if the plan doesn't have trial, subscription will start with active status and current_period_ends_at will be set based on the billing cycle of the plan price
     */
    public function subscribe(User $user, Plan $plan, int $planPriceId): Subscription
    {
        // if the user has an active subscription, we need to cancel it before creating a new one
        $this->cancelExistingSubscription($user);

        // create new subscription based on whether the plan has trial or not
        if ($plan->hasTrial()) {
            return $this->createTrialingSubscription($user, $plan, $planPriceId);
        }

        return $this->createActiveSubscription($user, $plan, $planPriceId);
    }

    /**
     * create a new subscription with trialing status and set trial_ends_at based on the trial_days of the plan
     */
    private function createTrialingSubscription(User $user, Plan $plan, int $planPriceId): Subscription
    {
        return Subscription::create([
            'user_id'                => $user->id,
            'plan_id'                => $plan->id,
            'plan_price_id'          => $planPriceId,
            'status'                 => 'trialing',
            'trial_ends_at'          => Carbon::now()->addDays($plan->trial_days),
            'current_period_ends_at' => null,
            'grace_period_ends_at'   => null,
            'canceled_at'            => null,
        ]);
    }

    /**
     * Create a new subscription with active status and set current_period_ends_at based on the billing cycle of the plan price
     */
    private function createActiveSubscription(User $user, Plan $plan, int $planPriceId): Subscription
    {
        // determine the period end date based on the billing cycle of the plan price
        $planPrice = $plan->prices()->findOrFail($planPriceId);
        $periodEnd = $planPrice->isMonthly()
            ? Carbon::now()->addMonth()
            : Carbon::now()->addYear();

        return Subscription::create([
            'user_id'                => $user->id,
            'plan_id'                => $plan->id,
            'plan_price_id'          => $planPriceId,
            'status'                 => 'active',
            'trial_ends_at'          => null,
            'current_period_ends_at' => $periodEnd,
            'grace_period_ends_at'   => null,
            'canceled_at'            => null,
        ]);
    }

    /**
     * when a payment fails for a subscription, we need to update its status to past_due and set the grace_period_ends_at to 3 days from now, during this grace period the user can still access the service and make a payment to reactivate the subscription
     */
    public function handleFailedPayment(Subscription $subscription): void
    {
        $subscription->update([
            'status'               => 'past_due',
            'grace_period_ends_at' => Carbon::now()->addDays(3),
        ]);
    }

    /**
     * when a payment is successful for a subscription in past_due status, we need to update its status to active and set the current_period_ends_at based on the billing cycle of the plan price
     */
    public function recordSuccessfulPayment(Subscription $subscription): void
    {
        $planPrice = $subscription->planPrice;

        $periodEnd = $planPrice->isMonthly()
            ? Carbon::now()->addMonth()
            : Carbon::now()->addYear();

        $subscription->update([
            'status'                 => 'active',
            'grace_period_ends_at'   => null,
            'current_period_ends_at' => $periodEnd,
        ]);
    }

    /**
     * cancel the subscription by setting its status to canceled and recording the cancellation time
     */
    public function cancel(Subscription $subscription): void
    {
        $subscription->update([
            'status'      => 'canceled',
            'canceled_at' => Carbon::now(),
        ]);
    }

    /**
     * cancel any existing active, trialing, or past_due subscription for the user before creating a new one. This ensures that a user can only have one active subscription at a time.
     */
    private function cancelExistingSubscription(User $user): void
    {
        Subscription::where('user_id', $user->id)
            ->whereIn('status', ['trialing', 'active', 'past_due'])
            ->update([
                'status'      => 'canceled',
                'canceled_at' => Carbon::now(),
            ]);
    }
}