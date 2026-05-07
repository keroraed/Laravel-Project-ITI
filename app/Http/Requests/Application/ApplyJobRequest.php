<?php

namespace App\Http\Requests\Application;

use Illuminate\Foundation\Http\FormRequest;

class ApplyJobRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'resume' => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:5120'],
            'resume_path' => ['nullable', 'string'],
            'cover_letter' => ['nullable', 'string'],
            'contact_email' => ['required', 'email'],
            'contact_phone' => ['nullable', 'string', 'max:50'],
        ];
    }
}
