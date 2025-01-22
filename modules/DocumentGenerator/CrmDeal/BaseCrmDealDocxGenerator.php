<?php

namespace Modules\DocumentGenerator\CrmDeal;

use App\Crm\Models\CrmDeal;
use App\Models\DocumentGenerator;
use Modules\DocumentGenerator\BaseDocxGenerator;

class BaseCrmDealDocxGenerator extends BaseDocxGenerator
{
    public function __construct(
        protected DocumentGenerator $template,
        private CrmDeal             $deal
    )
    {
        parent::__construct($template);
        $this->fieldMapper = new FieldMapper($deal);
    }
}
