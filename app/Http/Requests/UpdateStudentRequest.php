<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateStudentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('students')->ignore($this->student->id),
            ],
            'phone' => 'nullable|string|max:20',
            'birth_date' => 'nullable|date',
            'field_of_study' => 'required|string|max:255',
            'year_of_study' => 'required|integer|min:1|max:10',
            'address' => 'nullable|string',
            'status' => 'required|in:active,inactive,graduated',
        ];
    }
}