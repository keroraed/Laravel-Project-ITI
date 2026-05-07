<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Domain\Application\Models\Application;
use App\Domain\Comment\Models\Comment;
use App\Domain\Job\Models\Job;
use App\Domain\User\Models\User;
use App\Http\Controllers\Controller;
use App\Support\Http\ApiResponse;
use Illuminate\Http\JsonResponse;

class AdminStatsController extends Controller
{
    use ApiResponse;

    public function __invoke(): JsonResponse
    {
        return $this->success([
            'users_count' => User::query()->count(),
            'jobs_count' => Job::query()->count(),
            'applications_count' => Application::query()->count(),
            'comments_count' => Comment::query()->count(),
        ], 'Platform stats retrieved.');
    }
}
