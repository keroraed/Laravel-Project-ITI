<?php

namespace App\Http\Controllers\Api\V1\Candidate;

use App\Domain\User\Services\UserService;
use App\Http\Controllers\Controller;
use App\Http\Resources\User\CandidateResource;
use App\Support\Http\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    use ApiResponse;

    public function show(Request $request): JsonResponse
    {
        return $this->success(CandidateResource::make($request->user()->load('candidateProfile')), 'Candidate profile retrieved.');
    }

    public function update(Request $request, UserService $users): JsonResponse
    {
        $data = $request->validate([
            'headline' => ['nullable', 'string', 'max:255'],
            'bio' => ['nullable', 'string'],
            'phone' => ['nullable', 'string', 'max:50'],
            'linkedin_url' => ['nullable', 'url'],
            'portfolio_url' => ['nullable', 'url'],
            'experience_years' => ['nullable', 'integer', 'min:0', 'max:60'],
        ]);

        return $this->success(CandidateResource::make($users->updateCandidateProfile($request->user(), $data)), 'Candidate profile updated.');
    }

    public function resume(Request $request, UserService $users): JsonResponse
    {
        $request->validate(['resume' => ['required', 'file', 'mimes:pdf,doc,docx', 'max:5120']]);

        return $this->success(CandidateResource::make($users->uploadResume($request->user(), $request->file('resume'))), 'Resume uploaded.');
    }
}
