<?php

namespace App\Modules\Crm\ServiceProviders;

use App\Modules\Crm\Models\CrmCompany;
use App\Modules\Crm\Models\CrmDeal;
use App\Modules\Crm\Models\CrmDealBid;
use App\Modules\Crm\Models\CrmDealBidStatus;
use App\Modules\Crm\Models\CrmDealCommission;
use App\Modules\Crm\Models\CrmEntity;
use App\Modules\Crm\Modules\Base\Observers\CrmEntityObserver;
use App\Modules\Crm\Modules\Bid\Events\BidCreated;
use App\Modules\Crm\Modules\Bid\Events\BidStatusCreated;
use App\Modules\Crm\Modules\Bid\Observers\BidObserver;
use App\Modules\Crm\Modules\Bid\Observers\BidStatusObserver;
use App\Modules\Crm\Modules\Company\Observers\CompanyObserver;
use App\Modules\Crm\Modules\Deal\Events\CompanyCreated;
use App\Modules\Crm\Modules\Deal\Events\CompanyUpdated;
use App\Modules\Crm\Modules\Deal\Events\DealCommissionUpdated;
use App\Modules\Crm\Modules\Deal\Events\DealCreated;
use App\Modules\Crm\Modules\Deal\Events\DealUpdated;
use App\Modules\Crm\Modules\Deal\Listeners\LogEvent;
use App\Modules\Crm\Modules\Deal\Observers\DealCommissionObserver;
use App\Modules\Crm\Modules\Deal\Observers\DealObserver;
use Illuminate\Foundation\Support\Providers\EventServiceProvider;

class CrmEventServiceProvider extends EventServiceProvider
{

    protected $listen = [
        DealCreated::class => [
            LogEvent::class,
        ],
        DealUpdated::class => [
            LogEvent::class,
        ],
        DealCommissionUpdated::class => [
            LogEvent::class,
        ],
        CompanyCreated::class => [
            LogEvent::class,
        ],
        CompanyUpdated::class => [
            LogEvent::class,
        ],
        BidCreated::class => [
            LogEvent::class,
        ],
        BidStatusCreated::class => [
            LogEvent::class,
        ],
    ];

    public function boot(): void
    {
        CrmDeal::observe(DealObserver::class);
        CrmDealCommission::observe(DealCommissionObserver::class);
        CrmCompany::observe(CompanyObserver::class);
        CrmEntity::observe(CrmEntityObserver::class);
        CrmDealBid::observe(BidObserver::class);
        CrmDealBidStatus::observe(BidStatusObserver::class);
    }
}
