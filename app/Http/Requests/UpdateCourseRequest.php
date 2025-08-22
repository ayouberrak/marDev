<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCourseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'code' => [
                'required',
                'string',
                'max:20',
                Rule::unique('courses')->ignore($this->course->id),
            ],
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'credits' => 'required|integer|min:1|max:20',
            'hours_per_week' => 'required|integer|min:1|max:40',
            'teacher_id' => 'required|exists:teachers,id',
            'semester' => 'required|string|max:255',
            'max_students' => 'required|integer|min:1|max:200',
            'status' => 'required|in:active,inactive',
        ];
    }
}