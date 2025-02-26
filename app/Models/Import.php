<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 *
 * @property string $id
 * @property string $source     Ресурс
 * @property string $value      Импортированное значение
 */
class Import extends Model
{
    use HasUuids;

    protected $table = 'imports';

    /**
     * @var string[]
     */
    protected $guarded = ['id', 'created_at'];
}
