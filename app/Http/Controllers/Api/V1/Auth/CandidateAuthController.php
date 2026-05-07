<?php

namespace App\Http\Controllers\Api\V1\Auth;

use App\Domain\Auth\Services\AuthService;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterCandidateRequest;
use App\Http\Resources\User\CandidateResource;
use App\Support\Http\ApiResponse;
use Illuminate\Http\JsonResponse;

class CandidateAuthController extends Controller
{
    use ApiResponse;

    public function register(RegisterCandidateRequest $request, AuthService $auth): JsonResponse
    {
        $result = $auth->registerCandidate($request->validated());

        return $this->success([
            'user' => CandidateResource::make($result['user'])->resolve(),
            'token' => $result['token'],
        ], 'Candidate registered.', 201);
    }
}
