<?php

namespace App\Enums;

/**
 * @method static AgentActTagsEnum UPLOAD_ACT() - Акт загружен вручную
 * @method static AgentActTagsEnum UPLOAD_PAYMENT_INVOICE() - Счет-фактура загружена вручную
 * @method static AgentActTagsEnum UPLOAD_INVOICE() - Счет загружен вручную
 * @method static AgentActTagsEnum CHANGE_SUM() - КВ изменена вручную
 * @method static AgentActTagsEnum CHANGE_BID_COUNT() - Кол-во заявок изменено в ручную
 * @method static AgentActTagsEnum CHANGE_BID_SUM() - Сумма заявок изменено в ручную
 */
class AgentActTagsEnum extends AbstractEnum
{
    public const UPLOAD_PAYMENT_INVOICE = 'UPLOAD_PAYMENT_INVOICE';
    public const UPLOAD_INVOICE = 'UPLOAD_INVOICE';
    public const CHANGE_SUM = 'CHANGE_SUM';
    public const CHANGE_BID_COUNT = 'CHANGE_BID_COUNT';
    public const CHANGE_BID_SUM = 'CHANGE_BID_SUM';
    public const UPLOAD_ACT = 'UPLOAD_ACT';
    
    /**
     * @var array
     */
    protected static array $texts = [
        self::UPLOAD_ACT => 'Акт загружен вручную'
    ];
}
