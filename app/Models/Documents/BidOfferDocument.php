<?php

namespace App\Models\Documents;

use App\Models\Bids\Bid;
use App\Models\Bids\BidOffer;
use App\Models\Casts\Document\CastDocumentConditions;
use App\Models\Casts\Document\CastDocumentPackageType;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOneThrough;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Collection;

/**
 * @property string                        $id                                    ID
 * @property string                        $document_package_id                   ID документа из пакета
 * @property string                        $bid_offer_id                          ID предложения заявки
 * @property string                        $comment
 * @property string                        $title
 * @property string|null                   $description
 * @property bool                          $is_required
 * @property Carbon                        $created_at
 * @property Carbon                        $updated_at
 *
 * @property-read Collection<DocumentFile> $files                                 Файлы документа
 * @property-read Bid                      $bid                                   Заявка
 * @property-read BidOffer                 $bidOffer                              Предложение
 * @property-read DocumentPackage          $documentPackage                       Документ-шаблон из пакета документов
 */
class BidOfferDocument extends Model
{
    use HasUuids;

    /** @var string[] */
    protected $fillable = [
        'document_package_id',
        'bid_offer_id',
        'comment',
        'title',
        'description',
        'is_required',
    ];

    protected $casts = [
        'conditions_read' => CastDocumentConditions::class,
        'conditions_write' => CastDocumentConditions::class,
        'conditions_sign' => CastDocumentConditions::class,
    ];

    /**
     * @return HasOneThrough
     */
    public function bid(): HasOneThrough
    {
        return $this->hasOneThrough(
            Bid::class,
            BidOffer::class,
            'id',
            'id',
            'bid_offer_id',
            'bid_id'
        );
    }

    /**
     * @return BelongsTo
     */
    public function bidOffer(): BelongsTo
    {
        return $this->belongsTo(BidOffer::class);
    }

    /**
     * @return BelongsTo
     */
    public function documentPackage(): BelongsTo
    {
        return $this->belongsTo(DocumentPackage::class);
    }

    /**
     * @return MorphMany
     */
    public function files(): MorphMany
    {
        return $this->morphMany(DocumentFile::class, 'fileable');
    }
}
