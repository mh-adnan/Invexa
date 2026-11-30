<?php

namespace App\Jobs\Inventory;

use App\Enums\UserType;
use App\Models\Inventory\Batch;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class CheckExpiringBatchesJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct(protected int $daysThreshold = 30) {}

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        // Find batches expiring within threshold
        $expiringBatches = Batch::where('status', 'active')
            ->whereNotNull('expiry_date')
            ->where('expiry_date', '<=', now()->addDays($this->daysThreshold))
            ->where('expiry_date', '>', now()) // Not already expired
            ->with('product') // Eager load product for message context
            ->get();

        if ($expiringBatches->isEmpty()) {
            return;
        }

        $count = $expiringBatches->count();
        $message = "Found {$count} batches expiring within {$this->daysThreshold} days.";

        $admins = User::whereIn('user_type', [UserType::SUPER_ADMIN, UserType::ADMIN])->get();

        foreach ($admins as $admin) {
            // Check for duplicate notification today
            $alreadyNotified = Notification::where('user_id', $admin->id)
                ->where('type', 'expiry_alert')
                ->where('title', 'Expiring Batches Alert')
                ->whereDate('created_at', today())
                ->exists();

            if ($alreadyNotified) {
                continue;
            }

            Notification::create([
                'user_id' => $admin->id,
                'type' => 'expiry_alert',
                'title' => 'Expiring Batches Alert',
                'description' => $message,
                'data' => [
                    'batch_ids' => $expiringBatches->pluck('id')->toArray(),
                    'count' => $count,
                ],
                'action_url' => route('admin.inventory.reports.expiry', ['days' => $this->daysThreshold]),
            ]);
        }
    }
}
