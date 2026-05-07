<?php

namespace App\Http\Controllers\Api\V1\Shared;

use App\Domain\Job\Repositories\JobCatalogRepository;
use App\Domain\Job\Services\JobSearchService;
use App\Domain\Job\Services\JobService;
use App\Http\Controllers\Controller;
use App\Http\Requests\Job\JobFilterRequest;
use App\Http\Resources\Job\JobCollection;
use App\Http\Resources\Job\JobResource;
use App\Support\Http\ApiResponse;
use Illuminate\Http\JsonResponse;

class JobController extends Controller
{
    use ApiResponse;

    public function index(JobFilterRequest $request, JobService $jobs): JsonResponse
    {
        $paginator = $jobs->listApproved($request->validated(), (int) $request->integer('per_page', 15));

        return $this->success(JobCollection::make($paginator), 'Jobs retrieved.', meta: [
            'pagination' => [
                'current_page' => $paginator->currentPage(),
                'last_page' => $paginator->lastPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
            ],
        ]);
    }

    public function show(string $slug, JobService $jobs): JsonResponse
    {
        $job = $jobs->detail($slug);
        abort_if(! $job, 404, 'Job not found.');

        return $this->success(JobResource::make($job), 'Job retrieved.');
    }

    public function search(JobFilterRequest $request, JobSearchService $search): JsonResponse
    {
        $validated = $request->validated();
        $results = $search->search($validated['q'] ?? '', $validated);

        return $this->success(JobResource::collection($results), 'Search results retrieved.');
    }

    public function categories(JobCatalogRepository $catalog): JsonResponse
    {
        return $this->success($catalog->categories(), 'Categories retrieved.');
    }

    public function technologies(JobCatalogRepository $catalog): JsonResponse
    {
        return $this->success($catalog->technologies(), 'Technologies retrieved.');
    }
}
