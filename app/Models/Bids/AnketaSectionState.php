<?php

namespace App\Models\Bids;

use Carbon\Carbon;
use App\Enums\AnketaSectionsEnum;
use App\Enums\AnketaSectionStatesEnum;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Casts\AnketaSectionState\CastAnketaSection;
use App\Models\Casts\AnketaSectionState\CastAnketaSectionState;

/**
 * @property int                     $id
 * @property int                     $sectionable_id       Идентификатор модели, к которой относится раздел
 * @property string                  $sectionable_type     Тип модели, к которой относится раздел
 * @property AnketaSectionsEnum      $section_id           Идентификатор раздела анкеты
 * @property AnketaSectionStatesEnum $state                Статус раздела
 * @property int                     $sub_state            Суб-статус раздела
 * @property array                   $comments             Комментарии к разделу
 * @property Carbon                  $created_at
 */
class AnketaSectionState extends Model
{
    use HasFactory;

    /**
     * @var string[]
     */
    protected $guarded = [
        'id',
    ];

    /**
     * @var string[]
     */
    protected $casts = [
        'comments' => 'array',
        'section_id' => CastAnketaSection::class,
        'state' => CastAnketaSectionState::class,
    ];

    /**
     * @return \Illuminate\Database\Eloquent\Relations\MorphTo
     */
    public function sectionable(): MorphTo
    {
        return $this->morphTo();
    }

}
