<?php

namespace App\Crm\Database\Factories;

use App\Crm\Models\CrmCompany;
use App\Crm\Models\CrmEntity as Entity;
use Illuminate\Database\Eloquent\Factories\Factory;

class CompanyFactory extends Factory
{
    protected $model = CrmCompany::class;

    public function definition(): array
    {
        return [
            'entity_id' => Entity::factory(),
            'inn' => function (array $attributes) {
                /** @var Entity $entity */
                $entity = Entity::query()->find($attributes['entity_id']);
                return $entity->inn;
            },
            'ogrn' => function (array $attributes) {
                /** @var Entity $entity */
                $entity = Entity::query()->find($attributes['entity_id']);
                return $entity->ogrn;
            },
        ];
    }
}
