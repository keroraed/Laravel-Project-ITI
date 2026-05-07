<?php

namespace App\Http\Controllers\Api\V1\Auth;

use App\Domain\Auth\Services\AuthService;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Resources\User\CandidateResource;
use App\Http\Resources\User\EmployerResource;
use App\Support\Http\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    use ApiResponse;

    public function login(LoginRequest $request, AuthService $auth): JsonResponse
    {
        $result = $auth->login($request->validated());

        return $this->success([
            'user' => $this->resourceFor($result['user']),
            'token' => $result['token'],
        ], 'Logged in.');
    }

    public function logout(Request $request, AuthService $auth): JsonResponse
    {
        $auth->logout($request->user());

        return $this->success(null, 'Logged out.');
    }

    public function refresh(Request $request, AuthService $auth): JsonResponse
    {
        $result = $auth->refresh($request->user());

        return $this->success(['token' => $result['token']], 'Token refreshed.');
    }

    public function me(Request $request): JsonResponse
    {
        return $this->success($this->resourceFor($request->user()->load(['candidateProfile', 'employerProfile'])), 'Authenticated user.');
    }

    private function resourceFor($user): array
    {
        return $user->role === 'employer'
            ? EmployerResource::make($user)->resolve()
            : CandidateResource::make($user)->resolve();
    }
}
