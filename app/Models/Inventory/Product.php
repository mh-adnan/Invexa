<?php

namespace App\Models\Inventory;

use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Product extends BaseModel
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'name',
        'slug',
        'sku',
        'barcode',
        'description',
        'notes',
        'category_id',
        'unit_id',
        'tax_id',
        'cost_price',
        'selling_price',
        'is_tax_inclusive',
        'min_stock_level',
        'reorder_level',
        'track_batch',
        'track_serial',
        'track_expiry',
        'status',
    ];


    protected function casts(): array
    {
        return [
            'cost_price' => 'decimal:2',
            'selling_price' => 'decimal:2',
            'is_tax_inclusive' => 'boolean',
            'min_stock_level' => 'integer',
            'reorder_level' => 'integer',
            'track_batch' => 'boolean',
            'track_serial' => 'boolean',
            'track_expiry' => 'boolean',
            'status' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Product $product) {
            if (empty($product->slug)) {
                $product->slug = Str::slug($product->name);
            }
            if (empty($product->sku)) {
                $product->sku = self::generateSku();
            }
        });
    }

    public static function generateSku(): string
    {
        $prefix = 'PRD';
        $number = str_pad(static::withTrashed()->count() + 1, 6, '0', STR_PAD_LEFT);

        return $prefix.'-'.$number;
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(UnitOfMeasurement::class, 'unit_id');
    }

    public function tax(): BelongsTo
    {
        return $this->belongsTo(TaxConfig::class, 'tax_id');
    }

    public function stocks(): HasMany
    {
        return $this->hasMany(Stock::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order');
    }

    public function primary_image(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(ProductImage::class)->ofMany([
            'is_primary' => 'max',
            'id' => 'max',
        ], function ($query) {
            $query->where('is_primary', true);
        });
    }

    public function getPrimaryImageAttribute(): ?ProductImage
    {
        return $this->primary_image;
    }

    public function scopeActive($query)
    {
        return $query->where('status', true);
    }

    public function scopeLowStock($query)
    {
        // This will be implemented with Stock model in Phase 2
        return $query;
    }
}
