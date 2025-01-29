<?php

declare(strict_types=1);

namespace App\Source\Kontur;

use App\Models\Base\Anonymous;

/**
 * Class KonturData
 *
 * Данные из Контура
 *
 * @property object|array|null $req
 * @property object|array|null $egrDetails
 * @property object|array|null $analytics
 * @property object|array|null $licences
 * @property object|array|null $buh
 * @property object|array|null $contacts
 * @property object|array|null $companyAffiliates
 * @property object|array|null $sites
 * @property object|array|null $experience
 * @property object|array|null $excerpt
 * @property object|array|null $fnsBlockedBankAccounts
 * @property object|array|null $stat
 *
 * @package App\Source\Kontur
 */
class KonturData extends Anonymous
{
    /**
     * Преобразовать данные во внутренний формат
     *
     * @return array
     */
    public function toEntityFullFormat(): array
    {
        $data = [];
        $data['full_name'] = $this->getFullName();
        $data['short_name'] = $this->getShortName();
        if (isset($this->req)) {
            $data['inn'] = $this->req->inn;
            if ($this->req->type === 'IP') {
                $data['ogrn'] = $this->req->ogrn;

            } else {
                $data['ogrn'] = $this->req->ogrn;
                $data['headFio'] = empty($this->req->data->heads) ? '' : $this->req->data->heads[0]->fio;

            }

            $data['kpp'] = $this->req->data->kpp ?? null;
            if (isset($this->req->data->opf)) {
                $data['legal_form'] = (string)($this->req->data->opf ?? null);

            } else {
                $legal_name_short = mb_substr($this->req->data->legalName->short, 0, 4);
                if ($legal_name_short === 'ОООИ') {
                    $data['legal_form'] = 'Общероссийская общественная организация инвалидов';

                }

                // костыль для ВОО т.к. контур не возвращает opf для "Всероссийская общественная организация "
                $legal_name = strstr($this->req->data->legalName->full, '"', true);
                if ($legal_name === 'Всероссийская общественная организация ') {
                    $data['legal_form'] = 'Всероссийская общественная организация';

                }

            }

        }

        return $data;

    }

    /**
     * Получение сокращение наименования
     *
     * @return string
     */
    public function getFullName(): string
    {
        if (isset($this->req->data->legalName->full)) {
            return $this->req->data->legalName->full;
        }
        if (isset($this->req->data->fio)) {
            return $this->req->data->fio;
        }
        return '';

    }

    /**
     * Получение сокращение наименования
     *
     * @return string
     */
    public function getShortName(): string
    {
        if (isset($this->req->data->legalName->short)) {
            return $this->req->data->legalName->short;
        }

        if (isset($this->req->data->legalName->readable)) {
            return $this->req->data->legalName->readable;
        }

        if (isset($this->req->data->fio)) {
            return $this->req->data->fio;
        }

        return '';

    }

    /**
     * Преобразовать данные в массив
     *
     * @return array
     */
    public function toArray(): array
    {
        return json_decode(json_encode(parent::toArray()), true);
    }
}
