<?php

namespace App\Enums;

use MyCLabs\Enum\Enum;

/**
 * Class AgentActStatusEnum
 *
 * @method static AgentActStatusEnum STATUS_NOT_SIGNED() Акт не подписан
 * @method static AgentActStatusEnum STATUS_SIGNED_ONLY_AGENT() Акт подписан агентом
 * @method static AgentActStatusEnum STATUS_SIGNED_ONLY_BANK() Акт подписан банком
 * @method static AgentActStatusEnum STATUS_SIGNED_EVERYONE() Акт подписан агентом и банком
 *
 * @method static AgentActStatusEnum from($value)
 *
 * @package App\Enums
 */
class AgentActStatusEnum extends Enum
{
    /** @var int STATUS_NOT_SIGNED Акт не подписан */
    private const STATUS_NOT_SIGNED = 0;
    
    /** @var int STATUS_SIGNED_ONLY_AGENT Акт подписан агентом */
    private const STATUS_SIGNED_ONLY_AGENT = 1;
    
    /** @var int STATUS_SIGNED_ONLY_BANK Акт подписан банком */
    private const STATUS_SIGNED_ONLY_BANK = 2;
    
    /** @var int STATUS_SIGNED_EVERYONE Акт подписан агентом и банком */
    private const STATUS_SIGNED_EVERYONE = 3;
}
