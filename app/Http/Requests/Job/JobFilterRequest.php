<?php

namespace App\Http\Requests\Job;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class JobFilterRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'category' => ['nullable', 'string'],
            'technology' => ['nullable', 'string'],
            'location' => ['nullable', 'string'],
            'work_type' => ['nullable', Rule::in(['remote', 'onsite', 'hybrid'])],
            'experience_level' => ['nullable', Rule::in(['junior', 'mid', 'senior', 'lead'])],
            'salary_min' => ['nullable', 'integer', 'min:0'],
            'status' => ['nullable', Rule::in(['pending', 'approved', 'rejected', 'closed'])],
            'q' => ['nullable', 'string', 'max:255'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
        ];
    }
}
