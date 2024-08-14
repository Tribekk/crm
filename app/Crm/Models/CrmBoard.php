<?php

namespace App\Crm\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Crm\Database\Factories\BoardFactory;
use App\Crm\Enums\BoardType;

/**
 * @property string $id
 * @property string $title Наименование воронки
 * @property BoardType $type Тип воронки
 *
 * @property-read Collection<CrmDeal>
 */
class CrmBoard extends Model
{
    use HasFactory, HasUuids;

    protected $casts = [
        'type' => BoardType::class,
    ];

    public function deals(): HasMany
    {
        return $this->hasMany(CrmDeal::class, 'board_id');
    }

    protected static function newFactory(): Factory
    {
        return BoardFactory::new();
    }
}
