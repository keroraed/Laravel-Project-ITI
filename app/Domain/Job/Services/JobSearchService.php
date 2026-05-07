<?php

namespace App\Domain\Job\Services;

use App\Domain\Job\Models\Job;
use App\Domain\Job\Repositories\Contracts\JobRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Throwable;

class JobSearchService
{
    public function __construct(private readonly JobRepositoryInterface $jobs) {}

    /** @return Collection<int, Job> */
    public function search(string $query, array $filters = []): Collection
    {
        try {
            $ids = Job::search($query)->take(100)->get()->pluck('id')->all();

            return $this->jobs->searchApprovedIds($ids, $filters);
        } catch (Throwable) {
            return $this->jobs->searchApprovedByText($query, $filters);
        }
    }
}
