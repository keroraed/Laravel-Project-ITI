<?php

namespace App\Http\Controllers\Api\V1\Employer;

use App\Domain\Job\Models\Job;
use App\Http\Controllers\Controller;
use App\Support\Http\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AnalyticsController extends Controller
{
    use ApiResponse;

    public function index(Request $request): JsonResponse
    {
        $jobs = $request->user()->jobs()->withCount('applications')->get();

        return $this->success([
            'jobs_count' => $jobs->count(),
            'applications_count' => $jobs->sum('applications_count'),
            'views_count' => $jobs->sum('views_count'),
        ], 'Analytics retrieved.');
    }

    public function show(Job $job): JsonResponse
    {
        $this->authorize('view', $job);

        return $this->success([
            'job_id' => $job->id,
            'applications_count' => $job->applications()->count(),
            'views_count' => $job->views_count,
        ], 'Job analytics retrieved.');
    }
}
