<?php

namespace App\Service\Bid\Dto;

use Carbon\Carbon;

class ExtendedDto
{
    /**
     * Объект закупки
     *
     * @var null|string
     */
    public ?string $object = null;
    /**
     * Регион оказания услуг/выполнение работ в контракте
     *
     * @var null|string
     */
    public ?string $contract_location = null;
    /**
     * Начальная цена контракта
     *
     * @var float
     */
    public float $start_price = 0.00;
    /**
     * Предложенная цена контракта
     *
     * @var float
     */
    public float $final_price = 0.00;
    /**
     * Дата публикации закупки
     *
     * @var null|\Carbon\Carbon
     */
    public Carbon|null $purchase_date_publish = null;
    /**
     * Номер контракта по закупке
     *
     * @var null|string
     */
    public ?string $contract_reg_num = null;
    /**
     * Способ определения поставщика
     *
     * @var null|string
     */
    public ?string $provider_ident_type = null;
    /**
     * Дата проведения аукциона в электронной форме
     *
     * @var null|\Carbon\Carbon
     */
    public Carbon|null $auction_date = null;
    /**
     * Дата окончания срока подачи заявок на участие в электронном аукционе
     *
     * @var null|\Carbon\Carbon
     */
    public Carbon|null $submission_end_date = null;
}
