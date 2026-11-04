<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $product_id
 * @property string $roblox_username
 * @property int|null $account_age_days
 * @property int $robux_balance
 * @property bool $has_premium
 * @property bool $has_email_access
 * @property string|null $credentials_encrypted
 * @property string|null $limited_items_note
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable([
    'product_id',
    'roblox_username',
    'account_age_days',
    'robux_balance',
    'has_premium',
    'has_email_access',
    'credentials_encrypted',
    'limited_items_note',
])]
#[Hidden(['credentials_encrypted'])]
class AccountDetail extends Model
{
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'credentials_encrypted' => 'encrypted',
            'has_premium' => 'boolean',
            'has_email_access' => 'boolean',
            'account_age_days' => 'integer',
            'robux_balance' => 'integer',
        ];
    }

    /**
     * The product this account detail belongs to.
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}

