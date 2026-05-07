<?php

namespace App\Domain\Job\Repositories;

use App\Domain\Job\Models\JobCategory;
use App\Domain\Job\Models\JobTechnology;
use Illuminate\Database\Eloquent\Collection;

class JobCatalogRepository
{
    /** @return Collection<int, JobCategory> */
    public function categories(): Collection
    {
        return JobCategory::query()->orderBy('name')->get();
    }

    /** @return Collection<int, JobTechnology> */
    public function technologies(): Collection
    {
        return JobTechnology::query()->orderBy('name')->get();
    }
}
