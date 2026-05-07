<?php

namespace App\Domain\Job\Repositories\Contracts;

use App\Domain\Job\Models\Job;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface JobRepositoryInterface
{
    /** @return LengthAwarePaginator<Job> */
    public function paginateApproved(array $filters = [], int $perPage = 15): LengthAwarePaginator;

    public function findBySlug(string $slug): ?Job;

    public function find(int $id): ?Job;

    /** @return LengthAwarePaginator<Job> */
    public function paginateForEmployer(int $employerId, int $perPage = 15): LengthAwarePaginator;

    /** @return LengthAwarePaginator<Job> */
    public function paginateAll(array $filters = [], int $perPage = 15): LengthAwarePaginator;

    public function create(array $data, array $technologyIds = []): Job;

    public function update(Job $job, array $data, array $technologyIds = []): Job;

    public function delete(Job $job): bool;

    /** @return Collection<int, Job> */
    public function searchApprovedIds(array $ids, array $filters = []): Collection;

    /** @return Collection<int, Job> */
    public function searchApprovedByText(string $query, array $filters = []): Collection;
}
