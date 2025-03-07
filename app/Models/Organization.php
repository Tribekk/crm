<?php

namespace App\Models;

use App\Models\Entity\Entity;
use App\Modules\Crm\Models\CrmEntity;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Class Organization
 *
 * @property string      $id
 * @property string      $entity_id
 * @property string      $inn
 * @property string      $ogrn
 * @property string      $title
 * @property int         $vat
 * @property array       $profile_types
 * @property Carbon      $created_at
 * @property Carbon      $updated_at
 *
 * @property-read Entity $entity
 *
 * @package App\Models
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class Organization extends Model
{
    use HasFactory, HasUuids;

    protected $guarded = ['id'];

    protected $casts = [
        'created_at' => 'datetime',
        'vat' => 'int',
        'profile_types' => 'array',
    ];

    public function entity(): BelongsTo
    {
        return $this->belongsTo(CrmEntity::class);
    }
}
