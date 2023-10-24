<?php

namespace App\Models\JSONStructures\Bid;

use App\Models\JSONStructures\AbstractStructure;

/**
 * @property int  $multibank_group                - Номер мультибанк группы. Заполняется из bids.multibank_group. Дублируется здесь, тк после передачи заявок в
 *           банк, значение в bids.multibank_group затирается
 * @property bool $additional_documents_requested - Банк запросил доп. документы (динамический список документов)
 */
class Misc extends AbstractStructure
{
}
