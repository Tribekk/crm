<?php

namespace Modules\DocumentGenerator\CrmDeal;

use App\Crm\Models\CrmDeal;
use App\Enums\ExtensionEnum;
use App\Models\DocumentGenerator;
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
