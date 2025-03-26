<?php

namespace Database\Factories;

use App\Models\Contact;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Model;

class ContactFactory extends Factory
{
    protected $model = Contact::class;

    public function definition(): array
    {
        return [
            'fio' => $this->faker->lastName . ' ' . $this->faker->firstName,
            'phone' => $this->faker->phoneNumber,
            'email' => $this->faker->email,
        ];
    }

    public function custom(Model $model): static
    {
        return $this->state(fn(array $attributes) => [
            'contactable_id' => $model->getAttribute('id'),
            'contactable_type' => get_class($model),
        ]);
    }
}
