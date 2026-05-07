<?php

namespace App\Http\Controllers\Api\V1\Employer;

use App\Domain\User\Services\UserService;
use App\Http\Controllers\Controller;
use App\Http\Resources\User\EmployerResource;
use App\Support\Http\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    use ApiResponse;

    public function show(Request $request): JsonResponse
    {
        return $this->success(EmployerResource::make($request->user()->load('employerProfile')), 'Employer profile retrieved.');
    }

    public function update(Request $request, UserService $users): JsonResponse
    {
        $data = $request->validate([
            'company_name' => ['required', 'string', 'max:255'],
            'company_description' => ['nullable', 'string'],
            'website' => ['nullable', 'url'],
            'industry' => ['nullable', 'string', 'max:255'],
            'company_size' => ['nullable', 'string', 'max:255'],
            'location' => ['nullable', 'string', 'max:255'],
        ]);

        return $this->success(EmployerResource::make($users->updateEmployerProfile($request->user(), $data)), 'Employer profile updated.');
    }

    public function logo(Request $request, UserService $users): JsonResponse
    {
        $request->validate(['logo' => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:2048']]);

        return $this->success(EmployerResource::make($users->uploadLogo($request->user(), $request->file('logo'))), 'Logo uploaded.');
    }
}
