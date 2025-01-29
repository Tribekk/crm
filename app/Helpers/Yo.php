<?php

namespace App\Helpers;

use App\Models\User;
use Illuminate\Contracts\Container\BindingResolutionException;

class Yo
{
    public static function user(): User
    {
        /** @var User $user */
        $user = auth()->user();

        return $user;
    }

    /**
     * @template T
     *
     * @param class-string<T> $abstract
     * @param array           $parameters
     *
     * @return T
     * @throws BindingResolutionException
     */
    public static function make(string $abstract, array $parameters = [])
    {
        return app()->make($abstract, $parameters);
    }
}
