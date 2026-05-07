<?php

namespace App\Http\Requests\Job;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CreateJobRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'category_id' => ['required', 'exists:job_categories,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'responsibilities' => ['nullable', 'string'],
            'requirements' => ['nullable', 'string'],
            'benefits' => ['nullable', 'string'],
            'salary_min' => ['nullable', 'integer', 'min:0'],
            'salary_max' => ['nullable', 'integer', 'gte:salary_min'],
            'salary_currency' => ['nullable', 'string', 'size:3'],
            'location' => ['required', 'string', 'max:255'],
            'work_type' => ['required', Rule::in(['remote', 'onsite', 'hybrid'])],
            'experience_level' => ['required', Rule::in(['junior', 'mid', 'senior', 'lead'])],
            'application_deadline' => ['nullable', 'date', 'after:today'],
            'technology_ids' => ['array'],
            'technology_ids.*' => ['integer', 'exists:technologies,id'],
        ];
    }
}
