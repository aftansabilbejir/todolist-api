<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTodoRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title'          => 'required|string|max:255',
            'priority'       => 'in:penting,normal,rendah',
            'done'           => 'boolean',
            'scheduled_date' => 'nullable|date',
            'deadline'       => 'nullable|date|after:scheduled_date',
            'category_ids'   => 'nullable|array',
            'category_ids.*' => 'exists:categories,id',
        ];
    }
}
