<?php

namespace Modules\DocumentGenerator\CrmDeal;

use App\Models\DocumentGenerator;
use App\Modules\Crm\Models\CrmDeal;
use Modules\DocumentGenerator\BaseDocxGenerator;

class CrmDealDocxGenerator extends BaseDocxGenerator
{
    public function __construct(
        protected DocumentGenerator $template,
        protected CrmDeal           $deal
    )
    {
        parent::__construct($template);
        $this->fieldMapper = new FieldMapper($deal);
    }
}
