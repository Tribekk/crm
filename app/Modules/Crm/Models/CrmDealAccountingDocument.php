<?php

namespace App\Modules\Crm\Models;

use App\Models\Document;
use App\Models\DocumentGenerator;
use App\Models\User;
use App\Modules\Crm\Modules\Base\Contracts\EventableInterface;
use App\Modules\Crm\Modules\Base\Traits\Eventable;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property string                      $id
 * @property int                         $number
 * @property Carbon                      $date
 * @property string                      $crm_deal_id
 * @property string                      $document_id
 * @property string|null                 $document_generator_id
 * @property string                      $path
 * @property string                      $title
 * @property string|null                 $creator_user_id
 * @property Carbon                      $created_at
 * @property Carbon                      $updated_at
 *
 * @property-read CrmDeal                $deal
 * @property-read Document               $document
 * @property-read DocumentGenerator|null $documentGenerator
 * @property-read User|null              $creator
 */
class CrmDealAccountingDocument extends Model implements EventableInterface
{
    use Eventable;
    use HasUuids;

    protected $table = 'crm_deal_accounting_documents';

    protected $guarded = ['id'];

    protected $casts = [
        'date' => 'datetime:Y-m-d',
    ];

    public function deal(): BelongsTo
    {
        return $this->belongsTo(CrmDeal::class, 'crm_deal_id');
    }

    public function document(): BelongsTo
    {
        return $this->belongsTo(Document::class, 'document_id');
    }

    public function documentGenerator(): BelongsTo
    {
        return $this->belongsTo(DocumentGenerator::class, 'document_generator_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'creator_user_id');
    }
}
