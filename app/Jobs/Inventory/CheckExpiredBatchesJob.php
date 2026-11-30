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

class CheckExpiredBatchesJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        // Find active batches that have now expired
        $expiredBatches = Batch::where('status', 'active')
            ->whereNotNull('expiry_date')
            ->where('expiry_date', '<', now())
            ->get();

        if ($expiredBatches->isEmpty()) {
            return;
        }

        // Mark as expired
        Batch::whereIn('id', $expiredBatches->pluck('id'))->update(['status' => 'expired']);

        $count = $expiredBatches->count();
        $message = "{$count} batches have expired and been marked as expired.";

        $admins = User::whereIn('user_type', [UserType::SUPER_ADMIN, UserType::ADMIN])->get();

        foreach ($admins as $admin) {
            Notification::create([
                'user_id' => $admin->id,
                'type' => 'expired_alert',
                'title' => 'Batches Expired',
                'description' => $message,
                'data' => [
                    'batch_ids' => $expiredBatches->pluck('id')->toArray(),
                    'count' => $count,
                ],
                'action_url' => route('admin.inventory.reports.expiry', ['days' => 0]), // Days 0 will show expired? Or separate logic.
            ]);
        }
    }
}
