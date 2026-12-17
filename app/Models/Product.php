<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'category_id',
        'name',
        'barcode',
        'buying_price',
        'selling_price',
        'stock',
        'min_stock_threshold',
        'is_internal_supply',
        'is_service'
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function bundleItems(): HasMany
    {
        return $this->hasMany(BundleItem::class, 'parent_bundle_product_id');
    }

    // A helper to verify if this product is a bundle (has sub-items linked)
    public function isBundle(): bool
    {
        return $this->bundleItems()->exists();
    }

    // Helper to check if stock is below threshold
    public function isLowStock(): bool
    {
        if ($this->is_service) {
            return false;
        }
        return $this->stock < $this->min_stock_threshold;
    }
}
