<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Новость
 *
 * @property string $id
 * @property string $key
 * @property object $data
 *
 * @package App\Models
 */
class ProjectConfig extends Model
{
    use HasFactory;

    protected $casts = [
        'data' => 'object',
    ];

    /** @var string[] */
    protected $guarded = ['id'];

    /**
     * Автор
     *
     * @return BelongsTo
     */
    public function author()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
