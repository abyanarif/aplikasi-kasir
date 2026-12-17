<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockMovement extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'user_id',
        'type',
        'quantity',
        'reference',
        'notes'
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class)->withTrashed(); // Since products can be soft deleted
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
