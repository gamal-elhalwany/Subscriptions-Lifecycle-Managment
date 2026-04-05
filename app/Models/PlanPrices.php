<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PlanPrices extends Model
{
    protected $table = 'plan_prices';

    protected $fillable = [
        'plan_id',
        'price',
        'currency',
        'billing_cycle',
    ];

    /**
     * Get the plan that owns the price.
     */
    public function plan()
    {
        return $this->belongsTo(Plan::class);
    }

    /**
     * Check if the price is for a monthly billing cycle.
     */
    public function isMonthly()
    {
        return $this->billing_cycle === 'monthly';
    }

    /**
     * Check if the price is for a yearly billing cycle.
     */
    public function isYearly()
    {
        return $this->billing_cycle === 'yearly';
    }

    protected $casts = [
        'amount' => 'decimal:2',
    ];
}
