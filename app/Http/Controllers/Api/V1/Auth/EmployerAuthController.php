<?php

namespace App\Http\Controllers\Api\V1\Auth;

use App\Domain\Auth\Services\AuthService;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterEmployerRequest;
use App\Http\Resources\User\EmployerResource;
use App\Support\Http\ApiResponse;
use Illuminate\Http\JsonResponse;

class EmployerAuthController extends Controller
{
    use ApiResponse;

    public function register(RegisterEmployerRequest $request, AuthService $auth): JsonResponse
    {
        $result = $auth->registerEmployer($request->validated());

        return $this->success([
            'user' => EmployerResource::make($result['user'])->resolve(),
            'token' => $result['token'],
        ], 'Employer registered.', 201);
    }
}
