<?php

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Class ToggleWidgetRequest
 *
 * @property-read string $widget
 *
 * @package App\Http\Requests\User
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class ToggleWidgetRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'widget' => ['required', 'string'],
        ];
    }
}
