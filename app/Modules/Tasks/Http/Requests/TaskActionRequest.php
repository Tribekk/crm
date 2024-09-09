<?php

namespace App\Modules\Tasks\Http\Requests;

use App\Helpers\Yo;
use App\Models\User;
use App\Modules\Tasks\Models\Task;
use Illuminate\Foundation\Http\FormRequest;

/**
 * @property-read ?string $message
 */
abstract class TaskActionRequest extends FormRequest
{
    private ?Task $task = null;

    public function authorize(): bool
    {
        return Yo::user()->can($this->getActionName(), $this->getTask());
    }

    public function rules(): array
    {
        return [
            'message' => ['required', 'string'],
        ];
    }

    public function getTask(): Task
    {
        if (is_null($this->task)) {
            $this->task = Task::query()->findOrFail($this->route('task'));
        }

        return $this->task;
    }

    public function getUserId(): string
    {
        return Yo::user()->id;
    }

    abstract protected function getActionName(): string;
}
