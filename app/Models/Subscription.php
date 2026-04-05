<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subscription extends Model
{
    protected $guarded = [];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the plan that owns the subscription.
     */
    public function plan()
    {
        return $this->belongsTo(Plan::class);
    }

    /**
     * Get the plan price that owns the subscription.
     */
    public function planPrice()
    {
        return $this->belongsTo(PlanPrices::class);
    }

    /**
     * Check if the subscription is in a trial period.
     */
    public function isTrialing(): bool
    {
        return $this->status === 'trialing';
    }

    /**
     * Check if the subscription is active.
     */
    public function isActive()
    {
        return $this->status === 'active';
    }

    /**
     * Check if the subscription is past due.
     */
    public function isPastDue()
    {
        return $this->status === 'past_due';
    }

    /**
     * Check if the subscription is canceled.
     */
    public function isCanceled()
    {
        return $this->status === 'canceled';
    }

    /**
     * Get the subscription status.
     */
    public function hasAccess(): bool
    {
        return in_array($this->status, ['trialing', 'active', 'past_due']);
    }

    protected $casts = [
        'trial_ends_at'          => 'datetime',
        'current_period_ends_at' => 'datetime',
        'grace_period_ends_at'   => 'datetime',
        'canceled_at'            => 'datetime',
    ];
}
