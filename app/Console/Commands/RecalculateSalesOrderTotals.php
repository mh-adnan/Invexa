<?php

namespace App\Console\Commands;

use App\Models\Sales\SalesOrder;
use App\Models\Sales\SalesOrderItem;
use Illuminate\Console\Command;

class RecalculateSalesOrderTotals extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sales:recalculate-totals';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Recalculate totals for all sales orders and items';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting recalculation...');

        // 1. Recalculate each item total
        $items = SalesOrderItem::all();
        $bar = $this->output->createProgressBar(count($items));
        $bar->start();

        foreach ($items as $item) {
            $item->calculateTotals();
            // Use quiet save to avoid triggering other events if any
            $item->saveQuietly();
            $bar->advance();
        }
        $bar->finish();
        $this->newLine();
        $this->info('Item totals recalculated.');

        // 2. Recalculate order totals
        $orders = SalesOrder::all();
        $bar = $this->output->createProgressBar(count($orders));
        $bar->start();

        foreach ($orders as $order) {
            // Reload items to ensure we have the updated values from step 1
            $order->load(['items']);
            $order->calculateTotals();
            $order->saveQuietly();
            $bar->advance();
        }

        $bar->finish();
        $this->newLine();
        $this->info('Order totals recalculated successfully.');
    }
}
