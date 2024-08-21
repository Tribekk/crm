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
 */
class TaskType extends Model
{
    use HasFactory, HasUuids;

    protected $guarded = ['id'];

    public $timestamps = false;

    protected static function newFactory(): Factory
    {
        return TaskTypeFactory::new();
    }
}
