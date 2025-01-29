<?php

namespace App\Modules\Tasks\Http\Requests;

use App\Modules\Tasks\Models\Task;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

/**
 * @property-read ?string $message
 */
abstract class TaskActionRequest extends FormRequest
{
    private ?Task $task = null;

    public function authorize(): bool
    {
        return Auth::user()->can($this->getActionName(), $this->getTask());
    }

    abstract protected function getActionName(): string;

    public function getTask(): Task
    {
        if (is_null($this->task)) {
            $this->task = Task::query()->findOrFail($this->route('task'));
        }

        return $this->task;
    }

    public function rules(): array
    {
        return [
            'message' => ['required', 'string'],
        ];
    }

    public function getUserId(): string
    {
        return Auth::user()->id;
    }
}
