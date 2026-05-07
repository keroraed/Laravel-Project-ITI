<?php

namespace App\Domain\User\Repositories\Contracts;

use App\Domain\User\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface UserRepositoryInterface
{
    public function create(array $data): User;

    public function find(int $id): ?User;

    public function findByEmail(string $email): ?User;

    /** @return LengthAwarePaginator<User> */
    public function paginate(array $filters = [], int $perPage = 15): LengthAwarePaginator;

    public function delete(User $user): bool;
}
