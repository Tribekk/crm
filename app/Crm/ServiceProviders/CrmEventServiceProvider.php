<?php

namespace App\Crm\ServiceProviders;

use App\Crm\Models\CrmCompany;
use App\Crm\Models\CrmDeal;
use App\Crm\Models\CrmEntity;
use App\Crm\Modules\Base\Observers\CrmEntityObserver;
use App\Crm\Modules\Company\Observers\CompanyObserver;
use App\Crm\Modules\Deal\Events\CompanyCreated;
use App\Crm\Modules\Deal\Events\CompanyUpdated;
use App\Crm\Modules\Deal\Events\DealCreated;
use App\Crm\Modules\Deal\Events\DealUpdated;
use App\Crm\Modules\Deal\Listeners\LogEvent;
use App\Crm\Modules\Deal\Observers\DealObserver;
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
        CompanyCreated::class => [
            LogEvent::class,
        ],
        CompanyUpdated::class => [
            LogEvent::class,
        ],
    ];

    public function boot(): void
    {
        CrmDeal::observe(DealObserver::class);
        CrmCompany::observe(CompanyObserver::class);
        CrmEntity::observe(CrmEntityObserver::class);
    }
}
