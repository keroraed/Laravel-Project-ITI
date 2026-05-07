<?php

namespace App\Domain\Job\Services;

use App\Domain\Job\DTOs\JobDTO;
use App\Domain\Job\Enums\JobStatus;
use App\Domain\Job\Models\Job;
use App\Domain\Job\Repositories\Contracts\JobRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class JobService
{
    public function __construct(private readonly JobRepositoryInterface $jobs) {}

    /** @return LengthAwarePaginator<Job> */
    public function listApproved(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return $this->jobs->paginateApproved($filters, $perPage);
    }

    public function detail(string $slug): ?Job
    {
        $job = $this->jobs->findBySlug($slug);
        $job?->increment('views_count');

        return $job;
    }

    /** @return LengthAwarePaginator<Job> */
    public function employerJobs(int $employerId, int $perPage = 15): LengthAwarePaginator
    {
        return $this->jobs->paginateForEmployer($employerId, $perPage);
    }

    /** @return LengthAwarePaginator<Job> */
    public function adminJobs(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return $this->jobs->paginateAll($filters, $perPage);
    }

    public function create(JobDTO $dto): Job
    {
        return $this->jobs->create($dto->toModelArray(), $dto->technologyIds);
    }

    public function update(Job $job, JobDTO $dto): Job
    {
        return $this->jobs->update($job, $dto->toModelArray(), $dto->technologyIds);
    }

    public function delete(Job $job): bool
    {
        return $this->jobs->delete($job);
    }

    public function approve(Job $job): Job
    {
        return $this->jobs->update($job, ['status' => JobStatus::Approved], []);
    }

    public function reject(Job $job): Job
    {
        return $this->jobs->update($job, ['status' => JobStatus::Rejected], []);
    }
}
