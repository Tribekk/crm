<?php

namespace App\Models\Documents;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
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
 * @property-read Collection<DocumentFile> $files                                 Файлы документа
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

    /**
     * @return MorphMany
     */
    public function files(): MorphMany
    {
        return $this->morphMany(DocumentFile::class, 'fileable');
    }
}
