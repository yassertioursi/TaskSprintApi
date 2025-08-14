<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateTaskRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // Allow all authenticated users to create tasks
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'start_timestamp' => 'required|date|after_or_equal:now',
            'end_timestamp' => 'required|date|after:start_timestamp',
            'status' => 'required|string|in:todo, in_progress, done',
            'project_id' => 'required|integer|exists:projects,id',
        ];
    }

    /**
     * Get custom error messages for validation rules.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'The task title is required.',
            'start_timestamp.after_or_equal' => 'The start time must be in the future or now.',
            'end_timestamp.after' => 'The end time must be after the start time.',
            'project_id.exists' => 'The selected project does not exist.',
        ];
    }
}
