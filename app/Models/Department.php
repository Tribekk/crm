<?php

namespace App\Models;

use Database\Factories\DepartmentFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;

/**
 * @property string                $id                     ИД подразделения
 * @property string                $title                  Наименование подразделения
 * @property ?string               $leader_user_id         ИД руководителя подразделения
 * @property boolean               $is_managers            Признак: отдел менеджеров
 * @property boolean               $is_analysts            Признак: аналитический отдел
 *
 * @property-read Collection<User> $users                  Сотрудники подразделения
 * @property-read User             $leader                 Руководитель
 * @property-read Collection<User> $curators               Кураторы подразделения
 */
class Department extends Model
{
    use HasFactory, HasUuids;

    protected static function newFactory(): Factory
    {
        return DepartmentFactory::new();
    }

    /**
     * Сотрудники подразделения
     * @return HasMany
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function curators(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'department_curators');
    }

    /**
     * Руководитель подразделения
     *
     * @return BelongsTo
     */
    public function leader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'leader_user_id');
    }
}
