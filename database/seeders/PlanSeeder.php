<?php

namespace Database\Seeders;

use App\Models\Plan;
use Illuminate\Database\Seeder;

class PlanSeeder extends Seeder
{
    public function run(): void
    {
        // first plan: Basic - no trial
        $basic = Plan::create([
            'name'        => 'Basic',
            'description' => 'Perfect for individuals',
            'trial_days'  => 0,
            'is_active'   => true,
        ]);

        $basic->prices()->createMany([
            ['amount' => 29.00,  'currency' => 'AED', 'billing_cycle' => 'monthly'],
            ['amount' => 299.00, 'currency' => 'AED', 'billing_cycle' => 'yearly'],
            ['amount' => 9.00,   'currency' => 'USD', 'billing_cycle' => 'monthly'],
            ['amount' => 99.00,  'currency' => 'USD', 'billing_cycle' => 'yearly'],
            ['amount' => 150.00, 'currency' => 'EGP', 'billing_cycle' => 'monthly'],
            ['amount' => 999.00, 'currency' => 'EGP', 'billing_cycle' => 'yearly'],
        ]);

        // second plan: Pro - with a 14-day trial
        $pro = Plan::create([
            'name'        => 'Pro',
            'description' => 'Perfect for teams',
            'trial_days'  => 14,
            'is_active'   => true,
        ]);

        $pro->prices()->createMany([
            ['amount' => 99.00,   'currency' => 'AED', 'billing_cycle' => 'monthly'],
            ['amount' => 999.00,  'currency' => 'AED', 'billing_cycle' => 'yearly'],
            ['amount' => 29.00,   'currency' => 'USD', 'billing_cycle' => 'monthly'],
            ['amount' => 299.00,  'currency' => 'USD', 'billing_cycle' => 'yearly'],
            ['amount' => 499.00,  'currency' => 'EGP', 'billing_cycle' => 'monthly'],
            ['amount' => 4999.00, 'currency' => 'EGP', 'billing_cycle' => 'yearly'],
        ]);

        // third plan: Enterprise - with a 30-day trial
        $enterprise = Plan::create([
            'name'        => 'Enterprise',
            'description' => 'Perfect for large businesses',
            'trial_days'  => 30,
            'is_active'   => true,
        ]);

        $enterprise->prices()->createMany([
            ['amount' => 299.00,  'currency' => 'AED', 'billing_cycle' => 'monthly'],
            ['amount' => 2999.00, 'currency' => 'AED', 'billing_cycle' => 'yearly'],
            ['amount' => 79.00,   'currency' => 'USD', 'billing_cycle' => 'monthly'],
            ['amount' => 799.00,  'currency' => 'USD', 'billing_cycle' => 'yearly'],
            ['amount' => 999.00,  'currency' => 'EGP', 'billing_cycle' => 'monthly'],
            ['amount' => 9999.00, 'currency' => 'EGP', 'billing_cycle' => 'yearly'],
        ]);
    }
}