<?php

namespace App\Models\Bids;

use App\Models\Casts\CastJsonArray;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * @property string $bank_slug
 * @property int    $contract_type
 * @property int    $bg_type
 * @property string $bidding_law
 * @property string $legal_form
 * @property array  $fields
 * @property array  $documents
 * @property array  $balance_periods @see \App\Enums\BalancePeriodsEnum
 */
class AnketaFieldsSchema extends Model
{
    use HasFactory;

    /**
     * @var string[]
     */
    protected $casts = [
        'fields' => 'array',
        'documents' => CastJsonArray::class,
        'balance_periods' => 'array',
    ];
}
