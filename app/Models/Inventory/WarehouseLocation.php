<?php

namespace App\Models\Inventory;

use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class WarehouseLocation extends BaseModel
{
    use SoftDeletes;

    protected $fillable = [
        'warehouse_id',
        'name',
        'zone',
        'rack',
        'bin',
        'description',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'status' => 'boolean',
        ];
    }

    public function warehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class);
    }

    public function scopeActive($query)
    {
        return $query->where('status', true);
    }

    public function getFullLocationAttribute(): string
    {
        $parts = array_filter([$this->zone, $this->rack, $this->bin]);

        return implode('-', $parts) ?: $this->name;
    }
}
