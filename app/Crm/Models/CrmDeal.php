<?php

namespace App\Crm\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Crm\Database\Factories\DealFactory;

/**
 * @property string $id
 * @property string $company_id Идентификатор компании
 * @property string $board_id Воронка
 * @property string $responsible_user_id Ответственный
 * @property string $title Наименование сделки
 * @property float $sum Бюджет
 * @property string $state Статус в воронке
 *
 * @property-read CrmCompany $company
 * @property-read CrmBoard $board
 * @property-read User $responsibleUser
 */
class CrmDeal extends Model
{
    use HasFactory, HasUuids;

    protected $guarded = ['id'];

    public function responsibleUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'responsible_user_id');
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(CrmCompany::class, 'company_id');
    }

    public function board(): BelongsTo
    {
        return $this->belongsTo(CrmBoard::class, 'board_id');
    }

    protected static function newFactory(): Factory
    {
        return DealFactory::new();
    }
}
