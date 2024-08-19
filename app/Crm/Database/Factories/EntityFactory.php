<?php

namespace App\Crm\Database\Factories;

use App\Crm\Models\CrmEntity;
use Illuminate\Database\Eloquent\Factories\Factory;

class EntityFactory extends Factory
{
    protected $model = CrmEntity::class;

    public function definition(): array
    {
        return [
            'inn' => rand(1000000000, 9999999999),
            'ogrn' => rand(1000000000000, 9999999999999),
            'full_name' => $this->faker->company(),
        ];
    }
}
