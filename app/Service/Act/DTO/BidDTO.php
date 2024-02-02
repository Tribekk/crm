<?php

namespace App\Service\Act\DTO;

use App\Models\Base\Traits\ArrayableDTO;
use Illuminate\Contracts\Support\Arrayable;

class BidDTO implements Arrayable
{
    use ArrayableDTO;

    /** @var string Номер заявки */
    public string $number_request;

    /** @var int Тип заявки */
    public int $bg_type;

    /** @var string Дата выдачи */
    public string $release_date;

    /** @var string Полное наименование клиента */
    public string $principal_full_name;

    /** @var string ИНН клиента */
    public string $principal_inn;

    /** @var float Сумма заявки */
    public float $exec_sum;

    /** @var float Комиссия по заявке, руб. */
    public float $final_commission;

    /** @var float КВ по заявке, руб. */
    public float $final_reward;

    /** @var float КВ агента, % */
    public float $final_reward_percent;

    /** @var string Наименование банка */
    public string $bank;

    /** @var float Комиссия банка, руб. */
    public float $bank_commission;

    /** @var float Комиссия, % */
    public float $tariff_value;
}
