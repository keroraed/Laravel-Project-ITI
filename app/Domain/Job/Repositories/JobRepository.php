<?php

namespace App\Domain\Job\Repositories;

use App\Domain\Job\Enums\JobStatus;
use App\Domain\Job\Filters\JobFilter;
use App\Domain\Job\Models\Job;
use App\Domain\Job\Repositories\Contracts\JobRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class JobRepository implements JobRepositoryInterface
{
    public function __construct(private readonly JobFilter $filter) {}

    public function paginateApproved(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = Job::query()->with(['category', 'technologies', 'employer.employerProfile'])->approved()->latest();

        return $this->filter->apply($query, $filters)->paginate($perPage);
    }

    public function findBySlug(string $slug): ?Job
    {
        return Job::query()->with(['category', 'technologies', 'employer.employerProfile'])->where('slug', $slug)->first();
    }

    public function find(int $id): ?Job
    {
        return Job::query()->with(['category', 'technologies', 'employer.employerProfile'])->find($id);
    }

    public function paginateForEmployer(int $employerId, int $perPage = 15): LengthAwarePaginator
    {
        return Job::query()->with(['category', 'technologies'])->byEmployer($employerId)->latest()->paginate($perPage);
    }

    public function paginateAll(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = Job::query()->with(['category', 'technologies', 'employer'])->latest();

        return $this->filter->apply($query, $filters)->paginate($perPage);
    }

    public function create(array $data, array $technologyIds = []): Job
    {
        $job = Job::query()->create($data);
        $job->technologies()->sync($technologyIds);

        return $job->load(['category', 'technologies', 'employer.employerProfile']);
    }

    public function update(Job $job, array $data, array $technologyIds = []): Job
    {
        $job->update($data);

        if ($technologyIds !== []) {
            $job->technologies()->sync($technologyIds);
        }

        return $job->refresh()->load(['category', 'technologies', 'employer.employerProfile']);
    }

    public function delete(Job $job): bool
    {
        return (bool) $job->delete();
    }

    public function searchApprovedIds(array $ids, array $filters = []): Collection
    {
        $query = Job::query()->with(['category', 'technologies', 'employer.employerProfile'])
            ->whereIn('id', $ids)
            ->where('status', JobStatus::Approved);

        return $this->filter->apply($query, $filters)->get()->sortBy(fn (Job $job) => array_search($job->id, $ids, true))->values();
    }

    public function searchApprovedByText(string $query, array $filters = []): Collection
    {
        $query = trim($query);

        $builder = Job::query()->with(['category', 'technologies', 'employer.employerProfile'])
            ->where('status', JobStatus::Approved)
            ->when($query !== '', function (Builder $builder) use ($query): void {
                $builder->where(function (Builder $search) use ($query): void {
                    $search->where('title', 'like', "%{$query}%")
                        ->orWhere('description', 'like', "%{$query}%")
                        ->orWhere('location', 'like', "%{$query}%")
                        ->orWhereHas('category', function (Builder $category) use ($query): void {
                            $category->where('name', 'like', "%{$query}%")
                                ->orWhere('slug', 'like', "%{$query}%");
                        })
                        ->orWhereHas('technologies', function (Builder $technology) use ($query): void {
                            $technology->where('name', 'like', "%{$query}%")
                                ->orWhere('slug', 'like', "%{$query}%");
                        });
                });
            })
            ->latest()
            ->limit(100);

        return $this->filter->apply($builder, $filters)->get()->values();
    }
}
