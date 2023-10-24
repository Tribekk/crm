<?php

namespace App\Models\Bids;

use App\Models\Casts\CastJsonArray;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * @property int   $id
 * @property int   $bid_id
 * @property array $fields
 */
class AnketaFieldsCache extends Model
{
    use HasFactory;

    protected $casts = [
        'fields' => CastJsonArray::class,
    ];

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function bid(): BelongsTo
    {
        return $this->belongsTo(Bid::class);
    }
}
