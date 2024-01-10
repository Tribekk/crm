<?php

namespace App\Models\Documents;

use App\Models\Bids\Bid;
use App\Models\Casts\Document\CastDocumentConditions;
use App\Models\Casts\Document\CastDocumentPackageType;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Collection;

/**
 * @property string                        $id                                    ID
 * @property string                        $document_package_id                   ID документа из пакета
 * @property string                        $bid_id                                ID заявки
 * @property string                        $comment
 * @property Carbon                        $created_at
 * @property Carbon                        $updated_at
 *
 * @property-read String|null              $template                              Шаблон документа
 * @property-read Collection|null          $conditions_read                       Правила для разрешения видеть документ
 * @property-read Collection|null          $conditions_write                      Правила для разрешения изменять документ
 * @property-read Collection|null          $conditions_sign                       Правила для разрешения подписывать документ
 * @property boolean|null                  $can_upload                            Можно ли загружать документ
 * @property boolean|null                  $can_delete                            Можно ли удалять документ
 * @property boolean|null                  $can_generate                          Можно ли генерировать документ
 *
 * @property-read Collection<DocumentFile> $files                                 Файлы документа
 * @property-read Bid                      $bid                                   Заявка
 * @property-read DocumentPackage          $documentPackage                       Документ-шаблон из пакета документов
 */
class BidDocument extends Model
{
    use HasUuids;

    /** @var string[] */
    protected $fillable = [
        'document_package_id',
        'bid_id',
        'comment',
    ];

    protected $casts = [
        'conditions_read' => CastDocumentConditions::class,
        'conditions_write' => CastDocumentConditions::class,
        'conditions_sign' => CastDocumentConditions::class,
    ];

    /**
     * @return BelongsTo
     */
    public function bid(): BelongsTo
    {
        return $this->belongsTo(Bid::class);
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
