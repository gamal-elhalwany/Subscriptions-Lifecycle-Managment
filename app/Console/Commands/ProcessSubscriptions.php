<?php

namespace App\Console\Commands;

use App\Models\Subscription;
use Carbon\Carbon;
use Illuminate\Console\Command;

class ProcessSubscriptions extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature   = 'subscriptions:process';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Process expired trials and grace periods';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->processExpiredTrials();
        $this->processExpiredGracePeriods();
    }

    /**
     * The final trials and the payment wasn't made for them. This caused a past due date, and we're giving them a 3-day grace period. If they don't make the payment within those 3 days, we will cancel their subscription.
     */
    private function processExpiredTrials(): void
    {
        $expiredTrials = Subscription::where('status', 'trialing')
            ->where('trial_ends_at', '<=', Carbon::now())
            ->get();

        foreach ($expiredTrials as $subscription) {
            $subscription->update([
                'status'               => 'past_due',
                'grace_period_ends_at' => Carbon::now()->addDays(3),
            ]);

            $this->info("Trial expired → past_due: Subscription #{$subscription->id}");
        }
    }

    /**
     * the grace period has expired and the user didn't make the payment, so we need to cancel their subscription by setting its status to canceled and recording the cancellation time
     */
    private function processExpiredGracePeriods(): void
    {
        $expiredGrace = Subscription::where('status', 'past_due')
            ->where('grace_period_ends_at', '<=', Carbon::now())
            ->get();

        foreach ($expiredGrace as $subscription) {
            $subscription->update([
                'status'      => 'canceled',
                'canceled_at' => Carbon::now(),
            ]);

            $this->info("Grace period expired → canceled: Subscription #{$subscription->id}");
        }
    }
}