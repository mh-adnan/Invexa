<?php

namespace Database\Seeders;

use App\Models\Inventory\Product;
use App\Models\Purchase\PurchaseOrder;
use App\Models\Purchase\PurchaseOrderItem;
use Illuminate\Database\Seeder;

class PurchaseOrderSeeder extends Seeder
{
    public function run(): void
    {
        if (PurchaseOrder::count() > 0) {
            return;
        }

        PurchaseOrder::factory()
            ->count(10)
            ->state(function (array $attributes) {
                return [
                    'warehouse_id' => \App\Models\Inventory\Warehouse::inRandomOrder()->first()->id,
                    'supplier_id' => \App\Models\Purchase\Supplier::inRandomOrder()->first()->id,
                ];
            })
            ->create()
            ->each(function ($order) {
                // Add 3-5 random items to each order
                $products = Product::inRandomOrder()->take(rand(3, 5))->get();

                foreach ($products as $product) {
                    PurchaseOrderItem::factory()->create([
                        'purchase_order_id' => $order->id,
                        'product_id' => $product->id,
                        'unit_price' => $product->cost_price,
                    ]);
                }

                // Update order totals
                $subtotal = $order->items()->sum('total');
                $order->update([
                    'subtotal' => $subtotal,
                    'total' => $subtotal, // Simplified for seed
                ]);
            });
    }
}
