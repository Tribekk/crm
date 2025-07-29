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
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Collection;

/**
 * @property string                $id                     ИД подразделения
 * @property string                $title                  Наименование подразделения
 * @property ?string               $leader_user_id         ИД руководителя подразделения
 *
 * @property-read Collection<User> $users                  Сотрудники подразделения
 * @property-read User             $leader                 Руководитель
 */
class Department extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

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
