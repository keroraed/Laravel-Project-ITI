<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Domain\Job\Models\Job;
use App\Domain\Job\Services\JobService;
use App\Http\Controllers\Controller;
use App\Http\Requests\Job\JobFilterRequest;
use App\Http\Resources\Job\JobResource;
use App\Support\Http\ApiResponse;
use Illuminate\Http\JsonResponse;

class AdminJobController extends Controller
{
    use ApiResponse;

    public function index(JobFilterRequest $request, JobService $jobs): JsonResponse
    {
        return $this->success(JobResource::collection($jobs->adminJobs($request->validated())), 'Admin jobs retrieved.');
    }

    public function approve(Job $job, JobService $jobs): JsonResponse
    {
        return $this->success(JobResource::make($jobs->approve($job)), 'Job approved.');
    }

    public function reject(Job $job, JobService $jobs): JsonResponse
    {
        return $this->success(JobResource::make($jobs->reject($job)), 'Job rejected.');
    }
}
