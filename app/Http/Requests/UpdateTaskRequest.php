<?php

namespace App\Http\Requests;

use App\Enums\TaskPriority;
use App\Enums\TaskStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateTaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Authorization is mostly handled by TaskPolicy, but we can do a sanity check to ensure the user is logged in
        return true; 
    }

    public function rules(): array
    {
        return [
            'title' => ['sometimes', 'required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'priority' => ['sometimes', 'required', Rule::in(array_column(TaskPriority::cases(), 'value'))],
            'status' => ['sometimes', 'required', Rule::in(array_column(TaskStatus::cases(), 'value'))],
            'due_date' => ['nullable', 'date'], // sometimes due date could be moved back
            'assigned_to' => ['sometimes', 'required', 'exists:users,id'],
        ];
    }
}
