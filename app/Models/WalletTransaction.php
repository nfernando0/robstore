<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $wallet_id
 * @property int|null $order_id
 * @property string $type
 * @property float $amount
 * @property string|null $description
 * @property Carbon|null $created_at
 */
#[Fillable([
    'wallet_id',
    'order_id',
    'type',
    'amount',
    'description',
])]
class WalletTransaction extends Model
{
    use HasFactory;

    /**
     * Disable updated_at timestamp.
     */
    public const UPDATED_AT = null;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'created_at' => 'datetime',
        ];
    }

    /**
     * The wallet associated with this transaction.
     */
    public function wallet(): BelongsTo
    {
        return $this->belongsTo(Wallet::class);
    }

    /**
     * The related order, if any.
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}

