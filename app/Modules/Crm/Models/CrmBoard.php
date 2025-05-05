<?php

namespace App\Modules\Crm\Models;

use App\Modules\Crm\Database\Factories\BoardFactory;
use App\Modules\Crm\Enums\ActiveClientState;
use App\Modules\Crm\Enums\BoardType;
use App\Modules\Crm\Enums\InactiveClientState;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property string    $id
 * @property string    $title      Наименование воронки
 * @property BoardType $type       Тип воронки
 * @property integer   $priority   Приоритет
 * @property integer   $amo_crm_id ИД воронки в АМО СРМ
 *
 * @property-read Collection<CrmDeal>
 */
class CrmBoard extends Model
{
    use HasFactory, HasUuids;

    protected $casts = [
        'type' => BoardType::class,
    ];

    protected static function newFactory(): Factory
    {
        return BoardFactory::new();
    }

    public function deals(): HasMany
    {
        return $this->hasMany(CrmDeal::class, 'board_id');
    }

    public function getStatusesEnum(): string
    {
        return $this->type === BoardType::ACTIVE_CLIENTS
            ? ActiveClientState::class
            : InactiveClientState::class;
    }

    public static function getDefault(): CrmBoard
    {
        return CrmBoard::where('type', BoardType::ACTIVE_CLIENTS)->first();
    }
}
