<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;

/**
 * Class DocumentEnum
 *
 * @property string                             $id
 * @property string                             $object
 * @property string                             $type
 * @property string                             $title
 * @property int                                $priority
 * @property Carbon                             $created_at
 * @property Carbon                             $updated_at
 *
 * @property-read Collection<DocumentGenerator> $generators
 * @property-read Collection                    $objects
 *
 * @package App\Models
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class Document extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'documents';

    protected $guarded = ['id'];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * @return HasMany
     */
    public function generators(): HasMany
    {
        return $this->hasMany(DocumentGenerator::class, 'document_id', 'id');
    }

    public function objects(): HasMany
    {
        $object = new $this->object();
        return $this->hasMany($object::class, 'document_id', 'id');
    }
}
