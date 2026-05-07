<?php

namespace App\Domain\Auth\Services;

use App\Domain\User\Models\User;
use App\Domain\User\Repositories\Contracts\UserRepositoryInterface;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthService
{
    public function __construct(private readonly UserRepositoryInterface $users) {}

    /**
     * Register a candidate and create the default candidate profile.
     *
     * @param  array<string, mixed>  $data
     * @return array{user: User, token: string}
     */
    public function registerCandidate(array $data): array
    {
        $user = $this->users->create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'],
            'role' => 'candidate',
        ]);

        $user->assignRole('candidate');
        $user->candidateProfile()->create([
            'headline' => $data['headline'] ?? null,
            'phone' => $data['phone'] ?? null,
        ]);

        return ['user' => $user->load('candidateProfile'), 'token' => $user->createToken('candidate-token')->plainTextToken];
    }

    /**
     * Register an employer and create the default employer profile.
     *
     * @param  array<string, mixed>  $data
     * @return array{user: User, token: string}
     */
    public function registerEmployer(array $data): array
    {
        $user = $this->users->create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'],
            'role' => 'employer',
        ]);

        $user->assignRole('employer');
        $user->employerProfile()->create([
            'company_name' => $data['company_name'],
            'website' => $data['website'] ?? null,
            'industry' => $data['industry'] ?? null,
            'location' => $data['location'] ?? null,
        ]);

        return ['user' => $user->load('employerProfile'), 'token' => $user->createToken('employer-token')->plainTextToken];
    }

    /**
     * Attempt login and issue a Sanctum token.
     *
     * @param  array<string, mixed>  $credentials
     * @return array{user: User, token: string}
     */
    public function login(array $credentials): array
    {
        $user = $this->users->findByEmail($credentials['email']);

        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            throw ValidationException::withMessages(['email' => ['The provided credentials are invalid.']]);
        }

        return ['user' => $user->load(['candidateProfile', 'employerProfile']), 'token' => $user->createToken('api-token')->plainTextToken];
    }

    public function logout(User $user): void
    {
        $user->currentAccessToken()?->delete();
    }

    /** @return array{user: User, token: string} */
    public function refresh(User $user): array
    {
        $user->currentAccessToken()?->delete();

        return ['user' => $user, 'token' => $user->createToken('api-token')->plainTextToken];
    }
}
