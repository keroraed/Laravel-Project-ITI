<?php

namespace App\Domain\Application\Repositories;

use App\Domain\Application\Models\Application;
use App\Domain\Application\Repositories\Contracts\ApplicationRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ApplicationRepository implements ApplicationRepositoryInterface
{
    public function paginateForCandidate(int $candidateId, int $perPage = 15): LengthAwarePaginator
    {
        return Application::query()->with(['job.category', 'job.technologies'])->where('candidate_id', $candidateId)->latest()->paginate($perPage);
    }

    public function paginateForJob(int $jobId, int $perPage = 15): LengthAwarePaginator
    {
        return Application::query()->with(['candidate.candidateProfile'])->where('job_id', $jobId)->latest()->paginate($perPage);
    }

    public function find(int $id): ?Application
    {
        return Application::query()->with(['job.employer', 'candidate'])->find($id);
    }

    public function create(array $data): Application
    {
        return Application::query()->create($data)->load(['job.employer', 'candidate']);
    }

    public function update(Application $application, array $data): Application
    {
        $application->update($data);

        return $application->refresh()->load(['job.employer', 'candidate']);
    }

    public function delete(Application $application): bool
    {
        return (bool) $application->delete();
    }
}
