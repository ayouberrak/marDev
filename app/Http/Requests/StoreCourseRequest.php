<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCourseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'code' => 'required|string|max:20|unique:courses',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'credits' => 'required|integer|min:1|max:20',
            'hours_per_week' => 'required|integer|min:1|max:40',
            'teacher_id' => 'required|exists:teachers,id',
            'semester' => 'required|string|max:255',
            'max_students' => 'required|integer|min:1|max:200',
        ];
    }

    public function messages(): array
    {
        return [
            'code.required' => 'Le code du cours est obligatoire.',
            'code.unique' => 'Ce code de cours existe déjà.',
            'name.required' => 'Le nom du cours est obligatoire.',
            'credits.required' => 'Le nombre de crédits est obligatoire.',
            'hours_per_week.required' => 'Le nombre d\'heures par semaine est obligatoire.',
            'teacher_id.required' => 'Le professeur est obligatoire.',
            'semester.required' => 'Le semestre est obligatoire.',
            'max_students.required' => 'Le nombre maximum d\'étudiants est obligatoire.',
        ];
    }
}