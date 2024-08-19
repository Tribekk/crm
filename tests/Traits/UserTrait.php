<?php

declare(strict_types=1);

namespace Tests\Traits;

use App\Models\User;
use Database\Factories\UserFactory;
use Tests\TestCase;

/**
 * @mixin TestCase
 */
trait UserTrait
{
    protected function getUserId(): string
    {
        return $this->app['auth']->user()->id;
    }

    protected function getUser(): User
    {
        return $this->app['auth']->user();
    }

    protected function actingAsEmployee(): static
    {
        $factory = new UserFactory();
        $this->actingAs($factory->employee()->create());
        return $this;
    }
}
