<?php

namespace App\Domain\User\Services;

use App\Domain\User\Models\User;
use App\Domain\User\Repositories\Contracts\UserRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\UploadedFile;

class UserService
{
    public function __construct(private readonly UserRepositoryInterface $users) {}

    /** @param array<string, mixed> $data */
    public function updateCandidateProfile(User $user, array $data): User
    {
        $user->candidateProfile()->updateOrCreate(['user_id' => $user->id], $data);

        return $user->refresh()->load('candidateProfile');
    }

    public function uploadResume(User $user, UploadedFile $file): User
    {
        $profile = $user->candidateProfile()->firstOrCreate(['user_id' => $user->id]);
        $media = $profile->addMedia($file)->toMediaCollection('resume', 'public');
        $profile->update(['resume_path' => $media->getPathRelativeToRoot()]);

        return $user->refresh()->load('candidateProfile');
    }

    /** @param array<string, mixed> $data */
    public function updateEmployerProfile(User $user, array $data): User
    {
        $user->employerProfile()->updateOrCreate(['user_id' => $user->id], $data);

        return $user->refresh()->load('employerProfile');
    }

    public function uploadLogo(User $user, UploadedFile $file): User
    {
        $profile = $user->employerProfile()->firstOrCreate(['user_id' => $user->id], ['company_name' => $user->name]);
        $media = $profile->addMedia($file)->toMediaCollection('logo', 'public');
        $profile->update(['company_logo' => $media->getPathRelativeToRoot()]);

        return $user->refresh()->load('employerProfile');
    }

    /** @return LengthAwarePaginator<User> */
    public function paginate(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return $this->users->paginate($filters, $perPage);
    }

    public function delete(User $user): bool
    {
        return $this->users->delete($user);
    }
}
