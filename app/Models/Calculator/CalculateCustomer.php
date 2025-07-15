<?php

namespace App\Models\Calculator;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class CalculateCustomer extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'calculate_customers';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = ['id', 'inn', 'ogrn', 'full_name', 'short_name'];

    public function rules(): HasMany
    {
        return $this->hasMany(CalculateRule::class);
    }

}
