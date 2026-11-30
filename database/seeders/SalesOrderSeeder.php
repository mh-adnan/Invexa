<?php

namespace Database\Seeders;

use App\Models\Inventory\Product;
use App\Models\Sales\SalesOrder;
use App\Models\Sales\SalesOrderItem;
use Illuminate\Database\Seeder;

class SalesOrderSeeder extends Seeder
{
    public function run(): void
    {
        if (SalesOrder::count() > 0) {
            return;
        }

        SalesOrder::factory()
            ->count(10)
            ->state(function (array $attributes) {
                return [
                    'warehouse_id' => \App\Models\Inventory\Warehouse::inRandomOrder()->first()->id,
                    'customer_id' => \App\Models\Sales\Customer::inRandomOrder()->first()->id,
                ];
            })
            ->create()
            ->each(function ($order) {
                // Add 3-5 random items to each order
                $products = Product::inRandomOrder()->take(rand(3, 5))->get();

                foreach ($products as $product) {
                    SalesOrderItem::factory()->create([
                        'sales_order_id' => $order->id,
                        'product_id' => $product->id,
                        'unit_price' => $product->selling_price,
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
