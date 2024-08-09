<?php

namespace Database\Factories;

use App\Models\Entity\Entity;
use Illuminate\Database\Eloquent\Factories\Factory;

class EntityFactory extends Factory
{
    protected $model = Entity::class;

    public function definition(): array
    {
        return [
            'inn' => rand(1000000000, 9999999999),
            'ogrn' => rand(1000000000000, 9999999999999),
            'full_name' => $this->faker->company(),
        ];
    }
}
