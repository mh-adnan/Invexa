<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sales_order_serials', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sales_order_item_id')->constrained('sales_order_items')->cascadeOnDelete();
            $table->foreignId('serial_number_id')->constrained('serial_numbers')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['sales_order_item_id', 'serial_number_id'], 'sales_serials_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sales_order_serials');
    }
};
