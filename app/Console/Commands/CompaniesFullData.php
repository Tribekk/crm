<?php

namespace App\Console\Commands;

use App\Jobs\EntityFullData\CrmCompanyFullData;
use App\Modules\Crm\Models\CrmCompany;
use Illuminate\Console\Command;

class CompaniesFullData extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'companies-full-data';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $companies = CrmCompany::get();
        /** @var CrmCompany $company */
        foreach ($companies as $company) {
            if (!$company->entity->founders->isEmpty()) {
                continue;
            }
            CrmCompanyFullData::dispatch($company->entity);
        }
    }
}
