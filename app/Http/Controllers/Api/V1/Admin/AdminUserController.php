<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Domain\User\Models\User;
use App\Domain\User\Services\UserService;
use App\Http\Controllers\Controller;
use App\Support\Http\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AdminUserController extends Controller
{
    use ApiResponse;

    public function index(Request $request, UserService $users): JsonResponse
    {
        return $this->success($users->paginate($request->only('role')), 'Users retrieved.');
    }

    public function destroy(User $user, UserService $users): JsonResponse
    {
        $users->delete($user);

        return $this->success(null, 'User deleted.');
    }
}
