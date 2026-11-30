<?php

namespace App\Models\Sales;

use App\Models\Inventory\SerialNumber;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SalesOrderSerial extends Model
{
    use HasFactory;

    protected $fillable = [
        'sales_order_item_id',
        'serial_number_id',
    ];

    // Relationships

    public function salesOrderItem(): BelongsTo
    {
        return $this->belongsTo(SalesOrderItem::class);
    }

    public function serialNumber(): BelongsTo
    {
        return $this->belongsTo(SerialNumber::class);
    }
}
