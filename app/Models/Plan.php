<?php

namespace App\Models;

use App\Models\PlanPrices;
use App\Models\Subscription;
use Illuminate\Database\Eloquent\Model;

class Plan extends Model
{
    protected $guarded = [];

    /**
     * Get the prices for the plan.
     */
    public function prices()
    {
        return $this->hasMany(PlanPrices::class);
    }

    /**
     * Get the subscriptions for the plan.
     */
    public function subscriptions()
    {
        return $this->hasMany(Subscription::class);
    }

    /**
     * Check if the plan has a trial period.
     */
    public function hasTrial()
    {
        return $this->trial_days > 0;
    }

    protected $casts = [
        'is_active' => 'boolean',
        'trial_days' => 'integer',
    ];
}
