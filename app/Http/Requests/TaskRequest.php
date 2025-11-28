<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TaskRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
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
            'description' => 'nullable|string',
            'priority' => 'required|in:' . implode(',', array_keys(config('custom.task.priority'))),
            'deadline' => 'nullable|date',
            'status' => 'required|in:' . implode(',', array_keys(config('custom.task.status'))),
            'assigned_to' => 'nullable|exists:users,id',
            'documents.*' => 'nullable|file|max:10240'
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array
     */
    public function messages(): array
    {
        return [
            'title.required' => 'The task title is required.',
            'priority.required' => 'Please select a priority level.',
            'priority.in' => 'The selected priority is invalid.',
            'status.required' => 'Please select a status.',
            'status.in' => 'The selected status is invalid.',
            'assigned_to.exists' => 'The selected user does not exist.',
            'documents.*.file' => 'Each document must be a valid file.',
            'documents.*.max' => 'Each document must not exceed 10MB.',
        ];
    }
}
