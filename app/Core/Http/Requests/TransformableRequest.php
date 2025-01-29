<?php

namespace App\Core\Http\Requests;

use ClassTransformer\Hydrator;
use Illuminate\Foundation\Http\FormRequest;

abstract class TransformableRequest extends FormRequest
{
    public function transform(): mixed
    {
        return (new Hydrator())->create($this->getTransformerClass(), $this->all());
    }

    public abstract function getTransformerClass(): string;
}
