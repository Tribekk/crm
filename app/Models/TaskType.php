<?php

namespace App\Models;

use Database\Factories\TaskTypeFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property string $id
 * @property string $title
 * @property int|null $amo_crm_id
 */
class TaskType extends Model
{
    use HasFactory, HasUuids;

    public $timestamps = false;
    protected $guarded = ['id'];

    protected static function newFactory(): Factory
    {
        return TaskTypeFactory::new();
    }
}
