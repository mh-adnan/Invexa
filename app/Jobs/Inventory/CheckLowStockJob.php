<?php

namespace App\Jobs\Inventory;

use App\Enums\UserType;
use App\Models\Inventory\Product;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class CheckLowStockJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        // Find products where total stock across all warehouses is <= min_stock_level
        $lowStockProducts = Product::select('products.*')
            ->join('stocks', 'products.id', '=', 'stocks.product_id')
            ->groupBy('products.id')
            ->havingRaw('SUM(stocks.quantity) <= MAX(products.min_stock_level)')
            ->get();

        if ($lowStockProducts->isEmpty()) {
            return;
        }

        $count = $lowStockProducts->count();
        $message = "Found {$count} products with low stock levels.";

        // Find admins to notify
        $admins = User::whereIn('user_type', [UserType::SUPER_ADMIN, UserType::ADMIN])->get();

        foreach ($admins as $admin) {
            // Check if we already notified today to avoid spam (optional: check Notification where created_at > midnight)
            $alreadyNotified = Notification::where('user_id', $admin->id)
                ->where('type', 'inventory_alert')
                ->where('title', 'Low Stock Alert')
                ->whereDate('created_at', today())
                ->exists();

            if ($alreadyNotified) {
                continue;
            }

            Notification::create([
                'user_id' => $admin->id,
                'type' => 'inventory_alert',
                'title' => 'Low Stock Alert',
                'description' => $message,
                'data' => [
                    'product_ids' => $lowStockProducts->pluck('id')->toArray(),
                    'count' => $count,
                ],
                'action_url' => route('admin.inventory.reports.low-stock'),
            ]);
        }
    }
}
