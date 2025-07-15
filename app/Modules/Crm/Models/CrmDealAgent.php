<?php

namespace App\Modules\Crm\Models;

use App\Models\Agent;
use App\Models\Entity\Entity;
use App\Models\Traits\Taskable;
use App\Modules\Crm\Enums\DealAgentPaymentStatus;
use App\Modules\Crm\Modules\Base\Contracts\EventableInterface;
use App\Modules\Crm\Modules\Base\Traits\Commentable;
use App\Modules\Crm\Modules\Base\Traits\Eventable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property string                  $id
 * @property string                  $deal_id               ИД сделки
 * @property string                  $agent_id              ИД агента
 * @property ?string                 $entity_id             ИД организации
 * @property ?float                  $commission            Комиссионное вознаграждение
 * @property ?DealAgentPaymentStatus $payment_status        Статус оплаты
 *
 * @property-read CrmDeal            $deal
 * @property-read Agent              $agent
 */
class CrmDealAgent extends Model implements EventableInterface
{
    use HasFactory, HasUuids;
    use Eventable;
    use Commentable;
    use Taskable;

    protected $guarded = ['id'];

    protected $casts = [
        'commission' => 'float',
        'payment_status' => DealAgentPaymentStatus::class,
    ];

    public function deal(): BelongsTo
    {
        return $this->belongsTo(CrmDeal::class, 'deal_id');
    }

    public function agent(): BelongsTo
    {
        return $this->belongsTo(Agent::class, 'agent_id');
    }

    public function entity(): BelongsTo
    {
        return $this->belongsTo(Entity::class, 'entity_id');
    }
}
