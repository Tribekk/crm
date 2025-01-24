<?php

namespace Database\Factories;

use App\Enums\UserTypeEnum;
use App\Helpers\FormatterHelper;
use App\Helpers\Helper;
use App\Models\Department;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $fio = $this->faker->name();
        $partials = FormatterHelper::getFioClient($fio);

        $domains = ['mail.ru', 'yandex.ru', 'google.com', 'yofin.ru', 'yorobot.ru'];
        $email = mb_strtolower(Str::match('/[\w_]+/', Str::transliterate($partials['lastName'] . '_' . $partials['firstName']))) . '@' . $domains[array_rand($domains)];

        return [
            'email' => $email,
            'password' => '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', // password
            'remember_token' => Str::random(10),
            'first_name' => $partials['firstName'],
            'last_name' => $partials['lastName'],
            'middle_name' => $partials['middleName'],
            'fio' => $fio,
            'phone' => $this->faker->phoneNumber(),
            'department_id' => Department::factory(),
        ];
    }

    public function employee(): static
    {
        return $this->state(fn(array $attributes) => [
            'type' => UserTypeEnum::TYPE_EMPLOYEE,
            'department_id' => Department::factory(),
        ]);
    }
}
