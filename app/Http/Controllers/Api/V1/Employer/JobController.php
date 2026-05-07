<?php

namespace App\Http\Controllers\Api\V1\Employer;

use App\Domain\Job\DTOs\JobDTO;
use App\Domain\Job\Models\Job;
use App\Domain\Job\Services\JobService;
use App\Http\Controllers\Controller;
use App\Http\Requests\Job\CreateJobRequest;
use App\Http\Requests\Job\UpdateJobRequest;
use App\Http\Resources\Job\JobResource;
use App\Support\Http\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class JobController extends Controller
{
    use ApiResponse;

    public function index(Request $request, JobService $jobs): JsonResponse
    {
        return $this->success(JobResource::collection($jobs->employerJobs($request->user()->id)), 'Employer jobs retrieved.');
    }

    public function store(CreateJobRequest $request, JobService $jobs): JsonResponse
    {
        $job = $jobs->create(JobDTO::fromArray($request->validated(), $request->user()->id));

        return $this->success(JobResource::make($job), 'Job created.', 201);
    }

    public function show(Job $job): JsonResponse
    {
        $this->authorize('view', $job);

        return $this->success(JobResource::make($job->load(['category', 'technologies'])), 'Job retrieved.');
    }

    public function update(UpdateJobRequest $request, Job $job, JobService $jobs): JsonResponse
    {
        $this->authorize('update', $job);

        return $this->success(JobResource::make($jobs->update($job, JobDTO::fromArray($request->validated(), $request->user()->id))), 'Job updated.');
    }

    public function destroy(Job $job, JobService $jobs): JsonResponse
    {
        $this->authorize('delete', $job);
        $jobs->delete($job);

        return $this->success(null, 'Job deleted.');
    }
}
