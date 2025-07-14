<?php

namespace App\Models\Calculator;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Relations\HasMany;

class CalculateBank extends Model
{
    // use HasFactory;

    protected $table = 'calculate_banks';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = ['id', 'inn', 'ogrn', 'full_name', 'short_name', 'rate'];

    public function rules(): HasMany
    {
        return $this->hasMany(CalculateRule::class);
    }

}
