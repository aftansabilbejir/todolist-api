<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTodoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title'           => 'sometimes|string|max:255',
            'priority'        => 'sometimes|in:penting,normal,rendah',
            'done'            => 'sometimes|boolean',
            'scheduled_date'  => 'nullable|date',
            'deadline'        => 'nullable|date|after:scheduled_date',
            'category_ids'    => 'nullable|array',
            'category_ids.*'  => 'exists:categories,id',
        ];
    }
}