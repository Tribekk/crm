<?php

namespace Modules\DocumentGenerator;

use App\Crm\Models\CrmDeal;
use App\Models\DocumentGenerator;

class CrmDealInvoiceDocxGenerator extends BaseDocxGenerator
{
    public function __construct(
        protected DocumentGenerator $template,
        private CrmDeal             $deal
    )
    {
        parent::__construct($template);
    }
}
