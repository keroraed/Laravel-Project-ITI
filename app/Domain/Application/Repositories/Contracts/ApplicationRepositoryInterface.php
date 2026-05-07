<?php

namespace App\Domain\Application\Repositories\Contracts;

use App\Domain\Application\Models\Application;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface ApplicationRepositoryInterface
{
    /** @return LengthAwarePaginator<Application> */
    public function paginateForCandidate(int $candidateId, int $perPage = 15): LengthAwarePaginator;

    /** @return LengthAwarePaginator<Application> */
    public function paginateForJob(int $jobId, int $perPage = 15): LengthAwarePaginator;

    public function find(int $id): ?Application;

    public function create(array $data): Application;

    public function update(Application $application, array $data): Application;

    public function delete(Application $application): bool;
}
