<?php

namespace App\Http\Controllers\Api\V1\Candidate;

use App\Domain\Application\DTOs\ApplicationDTO;
use App\Domain\Application\Models\Application;
use App\Domain\Application\Services\ApplicationService;
use App\Domain\Job\Models\Job;
use App\Http\Controllers\Controller;
use App\Http\Requests\Application\ApplyJobRequest;
use App\Http\Resources\Application\ApplicationResource;
use App\Support\Http\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ApplicationController extends Controller
{
    use ApiResponse;

    public function index(Request $request, ApplicationService $applications): JsonResponse
    {
        $paginator = $applications->candidateApplications($request->user()->id);

        return $this->success(ApplicationResource::collection($paginator), 'Applications retrieved.');
    }

    public function apply(ApplyJobRequest $request, Job $job, ApplicationService $applications): JsonResponse
    {
        $this->authorize('apply', [Application::class, $job]);

        $data = $request->validated();
        if ($request->hasFile('resume')) {
            $data['resume_path'] = $request->file('resume')->store('resumes', 'public');
        }

        $application = $applications->apply(ApplicationDTO::fromArray($data, $job->id, $request->user()->id));

        return $this->success(ApplicationResource::make($application), 'Application submitted.', 201);
    }

    public function withdraw(Application $application, ApplicationService $applications): JsonResponse
    {
        $this->authorize('withdraw', $application);

        return $this->success(ApplicationResource::make($applications->withdraw($application)), 'Application withdrawn.');
    }

    public function notifications(Request $request): JsonResponse
    {
        return $this->success($request->user()->notifications()->latest()->paginate(), 'Notifications retrieved.');
    }
}
