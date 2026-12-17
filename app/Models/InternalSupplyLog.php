<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InternalSupplyLog extends Model
{
    use HasFactory;

    // The table associated with the model.
    protected $table = 'internal_supply_logs';

    // We only need created_at, not updated_at
    const UPDATED_AT = null;

    protected $fillable = [
        'product_id',
        'user_id',
        'quantity',
        'notes',
        'created_at',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
