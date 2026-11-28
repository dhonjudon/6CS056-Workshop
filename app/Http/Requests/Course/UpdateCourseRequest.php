<?php

namespace App\Http\Requests\Course;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCourseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $presence = $this->isMethod('patch') ? ['sometimes', 'required'] : ['required'];

        return [
            'name' => [...$presence, 'string', 'max:255'],
            'description' => 'nullable|string',
            'duration' => [...$presence, 'integer', 'min:1'],
            'fee' => [...$presence, 'numeric', 'min:0'],
            'difficulty' => [...$presence, 'in:Easy,Medium,Hard'],
            'is_active' => 'boolean',
        ];
    }
}
