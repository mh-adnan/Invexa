<?php

namespace App\Models\Purchase;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Supplier extends Model
{
    use HasFactory;

    public const STATUS_ACTIVE = 'active';

    public const STATUS_INACTIVE = 'inactive';

    protected $fillable = [
        'name',
        'image',
        'code',
        'email',
        'phone',
        'address',
        'city',
        'country',
        'tax_number',
        'contact_person',
        'contact_phone',
        'contact_email',
        'payment_terms',
        'credit_limit',
        'current_balance',
        'notes',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'payment_terms' => 'integer',
            'credit_limit' => 'decimal:2',
            'current_balance' => 'decimal:2',
        ];
    }

    // Relationships

    public function purchaseOrders(): HasMany
    {
        return $this->hasMany(PurchaseOrder::class);
    }

    // Scopes

    public function scopeActive($query)
    {
        return $query->where('status', self::STATUS_ACTIVE);
    }

    public function scopeSearch($query, ?string $search)
    {
        if (! $search) {
            return $query;
        }

        return $query->where(function ($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
                ->orWhere('code', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")
                ->orWhere('contact_person', 'like', "%{$search}%");
        });
    }

    // Methods

    public static function generateCode(): string
    {
        $prefix = 'SUP';
        $lastSupplier = static::latest('id')->first();
        $nextNumber = $lastSupplier ? $lastSupplier->id + 1 : 1;

        return sprintf('%s-%05d', $prefix, $nextNumber);
    }

    public function getTotalOrdersAttribute(): int
    {
        return $this->purchaseOrders()->count();
    }

    public function getTotalOrderValueAttribute(): float
    {
        return $this->purchaseOrders()->sum('total');
    }
}
