<?php

declare(strict_types=1);

namespace App\Service\Entity;

use App\Models\Entity\Entity;
use App\Source\Kontur\KonturSource;
use Illuminate\Support\Facades\Log;
use App\Service\Entity\DTO\CreateEntity;

class EntityService
{
    /**
     *  Метод для получения базовой информации о клиенте
     *
     * @param string $inn
     *
     * @return null|array
     */
    public function getShortInfoByEntity(string $inn): ?array
    {
        try {
            $company = KonturSource::getReq($inn);

            if ($company === null) {
                return null;
            }

            $data = collect(
                [
                    'inn' => $company->inn,
                    'kpp' => $company->kpp,
                    'status' => $company->status,
                    'fullName' => $company->fullName,
                    'shortName' => $company->shortName,
                    'ogrn' => $company->ogrn,
                    'headFio' => $company->individual->fio,
                    'regionCode' => $company->regionCode,
                ]
            )
                ->filter()
                ->toArray();

            return $data;
        } catch (\Throwable $exception) {
            Log::error('Контур:' . $exception->getMessage() . PHP_EOL, ['error' => $exception]);
            return null;
        }
    }

    /**
     * Создать Клиента
     *
     * @param \App\Service\Entity\DTO\CreateEntity $data
     *
     * @return \App\Models\Entity
     */
    public function create(CreateEntity $data): Entity
    {
        $entity = new Entity();
        $entity->inn = $data->inn ?? null;
        $entity->kpp = $data->kpp ?? null;
        $entity->ogrn = $data->ogrn ?? null;
        $entity->full_name = $data->fullName ?? null;
        $entity->contact_phone = $data->phone ?? null;
        $entity->short_name = $data->shortName ?? null;
        $entity->type = $data->type;
        $entity->region_code = isset($data->regionCode) ? (int)$data->regionCode : null;
        $entity->save();
        return $entity;
    }

}
