<?php

namespace App\Modules\Crm\Models;

use App\Modules\Crm\Database\Factories\StateFactory;
use App\Modules\Crm\Enums\BoardType;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * @property string        $id
 * @property string        $name        Статус
 * @property string        $board_id    ИД воронки
 * @property string        $title       Наименование
 * @property string        $color       Цвет
 * @property integer       $priority    Приоритет
 *
 * @property-read CrmBoard $board
 */
class CrmState extends Model
{
    use HasFactory, HasUuids;
    const NEW_STATE = 'NEW_BID';

    protected static function newFactory(): Factory
    {
        return StateFactory::new();
    }

    /**
     * @return HasOne
     */
    public function board(): HasOne
    {
        return $this->hasOne(CrmBoard::class, 'id', 'board_id');
    }

    public static function getDefault(): CrmState
    {
        return CrmState::where('name', self::NEW_STATE)->first();
    }

    public static function findByName(string $name): CrmState
    {
        return CrmState::where('name', $name)->first();
    }
}
