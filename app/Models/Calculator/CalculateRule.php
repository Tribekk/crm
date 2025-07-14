<?php

namespace App\Models\Calculator;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CalculateRule extends Model
{
    // use HasFactory;

    protected $table = 'calculate_rules';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = [
        'id', 'calculate_customer_id', 'calculate_bank_id', 'is_block',
        'sum_min', 'sum_max', 'period_min', 'pariod_max',
        'product_types', 'product_purposes', 'rate',
    ];

    protected $casts = [
        'is_block' => 'boolean',
        'product_types' => 'array',
        'product_purposes' => 'array',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(CalculateCustomer::class, 'calculate_customer_id');
    }

    public function bank(): BelongsTo
    {
        return $this->belongsTo(CalculateBank::class, 'calculate_bank_id');
    }

}
