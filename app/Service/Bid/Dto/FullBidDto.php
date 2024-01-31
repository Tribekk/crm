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
     * @var PrincipalDto
     */
    public PrincipalDto $principal;
    /**
     * Директор
     *
     * @var null|DirectorDto
     */
    public ?DirectorDto $director = null;
    /**
     * Директор
     *
     * @var null|SignerDto
     */
    public ?SignerDto $signer = null;
    /**
     * Учредители физ лица
     *
     * @var PersonShareholderDto[]
     */
    public array $personsShareholders = [];
    /**
     * Учредители юр лица
     *
     * @var CompanyShareholderDto[]
     */
    public array $companiesShareholders = [];
    /**
     * Бенефициары
     *
     * @var BeneficiaryDto[]
     */
    public array $beneficiaries = [];
    /**
     * Лицензии принципала
     *
     * @var LicenseDto[]
     */
    public array $licences = [];
    /**
     * Балансы
     *
     * @var BalanceDto[]
     */
    public array $balances = [];
}
