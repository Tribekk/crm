<?php

namespace Database\Factories;

use App\Enums\UserTypeEnum;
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
        $partials = Helper::getFioClient($fio);

        $domains = ['mail.ru', 'yandex.ru', 'google.com', 'yofin.ru', 'yorobot.ru'];
        $email = mb_strtolower(Str::match('/[\w_]+/', Str::transliterate($partials['lastName'] . '_' . $partials['firstName']))) . '@' . $domains[array_rand($domains)];

        return [
            'email' => $email,
            'email_verified_at' => now(),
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

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn(array $attributes) => [
            'email_verified_at' => null,
        ]);
    }

    public function employee(): static
    {
        return $this->state(fn(array $attributes) => [
            'type' => UserTypeEnum::TYPE_EMPLOYEE,
            'department_id' => Department::factory(),
        ]);
    }
}
