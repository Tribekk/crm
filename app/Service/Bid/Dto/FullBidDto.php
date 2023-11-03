<?php

namespace App\Service\Bid\Dto;

/**
 * Полный объект для заполнения заявки
 */
class FullBidDto
{
    /**
     * Принципал
     *
     * @var \App\Service\Bid\DTO\PrincipalDto
     */
    public PrincipalDto $principal;
    /**
     * Директор
     *
     * @var null|\App\Service\Bid\DTO\DirectorDto
     */
    public ?DirectorDto $director = null;
    /**
     * Директор
     *
     * @var null|\App\Service\Bid\DTO\SignerDto
     */
    public ?SignerDto $signer = null;
    /**
     * Учредители физ лица
     *
     * @var \App\Service\Bid\DTO\PersonShareholderDto[]
     */
    public array $personsShareholders = [];
    /**
     * Учредители юр лица
     *
     * @var \App\Service\Bid\DTO\CompanyShareholderDto[]
     */
    public array $companiesShareholders = [];
    /**
     * Бенефициары
     *
     * @var \App\Service\Bid\DTO\BeneficiaryDto[]
     */
    public array $beneficiaries = [];
    /**
     * Лицензии принципала
     *
     * @var \App\Service\Bid\DTO\LicenseDto[]
     */
    public array $licences = [];
    /**
     * Балансы
     *
     * @var \App\Service\Bid\DTO\BalanceDto[]
     */
    public array $balances = [];
}
