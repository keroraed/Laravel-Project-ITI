<?php

use App\Http\Controllers\Api\V1\Admin\AdminCommentController;
use App\Http\Controllers\Api\V1\Admin\AdminJobController;
use App\Http\Controllers\Api\V1\Admin\AdminStatsController;
use App\Http\Controllers\Api\V1\Admin\AdminUserController;
use App\Http\Controllers\Api\V1\Auth\AuthController;
use App\Http\Controllers\Api\V1\Auth\CandidateAuthController;
use App\Http\Controllers\Api\V1\Auth\EmployerAuthController;
use App\Http\Controllers\Api\V1\Candidate\ApplicationController as CandidateApplicationController;
use App\Http\Controllers\Api\V1\Candidate\ProfileController as CandidateProfileController;
use App\Http\Controllers\Api\V1\Employer\AnalyticsController;
use App\Http\Controllers\Api\V1\Employer\ApplicationController as EmployerApplicationController;
use App\Http\Controllers\Api\V1\Employer\JobController as EmployerJobController;
use App\Http\Controllers\Api\V1\Employer\ProfileController as EmployerProfileController;
use App\Http\Controllers\Api\V1\Shared\CommentController;
use App\Http\Controllers\Api\V1\Shared\JobController as SharedJobController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->middleware(['api.version:v1'])->group(function () {
    Route::prefix('auth')->middleware('throttle:10,1')->group(function () {
        Route::post('register/candidate', [CandidateAuthController::class, 'register']);
        Route::post('register/employer', [EmployerAuthController::class, 'register']);
        Route::post('login', [AuthController::class, 'login']);

        Route::middleware('auth:sanctum')->group(function () {
            Route::post('logout', [AuthController::class, 'logout']);
            Route::post('refresh', [AuthController::class, 'refresh']);
            Route::get('me', [AuthController::class, 'me']);
        });
    });

    Route::get('jobs/search', [SharedJobController::class, 'search']);
    Route::get('jobs', [SharedJobController::class, 'index']);
    Route::get('jobs/{slug}', [SharedJobController::class, 'show']);
    Route::get('categories', [SharedJobController::class, 'categories']);
    Route::get('technologies', [SharedJobController::class, 'technologies']);

    Route::middleware(['auth:sanctum', 'role:candidate'])->prefix('candidate')->group(function () {
        Route::get('profile', [CandidateProfileController::class, 'show']);
        Route::put('profile', [CandidateProfileController::class, 'update']);
        Route::post('profile/resume', [CandidateProfileController::class, 'resume']);
        Route::get('applications', [CandidateApplicationController::class, 'index']);
        Route::post('applications/{job}', [CandidateApplicationController::class, 'apply']);
        Route::delete('applications/{application}', [CandidateApplicationController::class, 'withdraw']);
        Route::get('notifications', [CandidateApplicationController::class, 'notifications']);
    });

    Route::middleware(['auth:sanctum', 'role:employer'])->prefix('employer')->group(function () {
        Route::get('profile', [EmployerProfileController::class, 'show']);
        Route::put('profile', [EmployerProfileController::class, 'update']);
        Route::post('profile/logo', [EmployerProfileController::class, 'logo']);
        Route::get('jobs', [EmployerJobController::class, 'index']);
        Route::post('jobs', [EmployerJobController::class, 'store']);
        Route::get('jobs/{job}', [EmployerJobController::class, 'show']);
        Route::put('jobs/{job}', [EmployerJobController::class, 'update']);
        Route::delete('jobs/{job}', [EmployerJobController::class, 'destroy']);
        Route::get('jobs/{job}/applications', [EmployerApplicationController::class, 'forJob']);
        Route::put('applications/{application}', [EmployerApplicationController::class, 'update']);
        Route::get('analytics', [AnalyticsController::class, 'index']);
        Route::get('analytics/{job}', [AnalyticsController::class, 'show']);
        Route::post('payments/{application}', [EmployerApplicationController::class, 'pay']);
    });

    Route::middleware(['auth:sanctum', 'role:admin'])->prefix('admin')->group(function () {
        Route::get('jobs', [AdminJobController::class, 'index']);
        Route::put('jobs/{job}/approve', [AdminJobController::class, 'approve']);
        Route::put('jobs/{job}/reject', [AdminJobController::class, 'reject']);
        Route::get('users', [AdminUserController::class, 'index']);
        Route::delete('users/{user}', [AdminUserController::class, 'destroy']);
        Route::get('comments', [AdminCommentController::class, 'index']);
        Route::delete('comments/{comment}', [AdminCommentController::class, 'destroy']);
        Route::get('stats', AdminStatsController::class);
    });

    Route::middleware('auth:sanctum')->group(function () {
        Route::get('jobs/{id}/comments', [CommentController::class, 'index'])->whereNumber('id');
        Route::post('jobs/{id}/comments', [CommentController::class, 'store'])->whereNumber('id');
        Route::delete('comments/{comment}', [CommentController::class, 'destroy']);
    });
});
