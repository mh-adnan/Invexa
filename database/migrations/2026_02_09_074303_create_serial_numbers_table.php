<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('serial_numbers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->foreignId('batch_id')->nullable()->constrained('batches')->nullOnDelete();
            $table->foreignId('warehouse_id')->constrained('warehouses')->cascadeOnDelete();
            $table->string('serial_number', 100);
            $table->enum('status', ['in_stock', 'reserved', 'sold', 'returned', 'damaged', 'lost'])->default('in_stock');
            $table->unsignedBigInteger('sold_to_customer_id')->nullable();
            $table->string('reference_type')->nullable();
            $table->unsignedBigInteger('reference_id')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->unique(['product_id', 'serial_number']);
            $table->index(['product_id', 'warehouse_id', 'status']);
            $table->index('serial_number');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('serial_numbers');
    }
};
