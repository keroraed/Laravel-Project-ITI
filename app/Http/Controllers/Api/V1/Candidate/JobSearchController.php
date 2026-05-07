<?php

namespace App\Http\Controllers\Api\V1\Candidate;

use App\Domain\Job\Services\JobSearchService;
use App\Http\Controllers\Controller;
use App\Http\Requests\Job\JobFilterRequest;
use App\Http\Resources\Job\JobResource;
use App\Support\Http\ApiResponse;
use Illuminate\Http\JsonResponse;

class JobSearchController extends Controller
{
    use ApiResponse;

    public function __invoke(JobFilterRequest $request, JobSearchService $search): JsonResponse
    {
        $validated = $request->validated();

        return $this->success(JobResource::collection($search->search($validated['q'] ?? '', $validated)), 'Search results retrieved.');
    }
}
