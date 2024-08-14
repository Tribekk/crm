<?php

namespace App\Crm\Models;

use App\Crm\Modules\Base\Contracts\HistoryRecordInterface;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property string $id
 * @property string $user_id
 * @property string $message
 * @property string $commentable_id
 * @property string $commentable_type
 * @property Carbon $created_at
 *
 * @property-read User $user
 */
class CrmComment extends Model implements HistoryRecordInterface
{
    use HasFactory, HasUuids;

    public $timestamps = false;

    protected $guarded = ['id'];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
