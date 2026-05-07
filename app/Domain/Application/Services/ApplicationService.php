<?php

namespace App\Domain\Application\Services;

use App\Domain\Application\DTOs\ApplicationDTO;
use App\Domain\Application\Enums\ApplicationStatus;
use App\Domain\Application\Models\Application;
use App\Domain\Application\Repositories\Contracts\ApplicationRepositoryInterface;
use App\Jobs\SendApplicationNotification;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ApplicationService
{
    public function __construct(private readonly ApplicationRepositoryInterface $applications) {}

    /** @return LengthAwarePaginator<Application> */
    public function candidateApplications(int $candidateId, int $perPage = 15): LengthAwarePaginator
    {
        return $this->applications->paginateForCandidate($candidateId, $perPage);
    }

    /** @return LengthAwarePaginator<Application> */
    public function jobApplications(int $jobId, int $perPage = 15): LengthAwarePaginator
    {
        return $this->applications->paginateForJob($jobId, $perPage);
    }

    public function apply(ApplicationDTO $dto): Application
    {
        $application = $this->applications->create($dto->toModelArray());
        SendApplicationNotification::dispatch($application->id, 'received');

        return $application;
    }

    public function withdraw(Application $application): Application
    {
        return $this->applications->update($application, ['status' => ApplicationStatus::Withdrawn]);
    }

    public function updateStatus(Application $application, string $status, ?string $notes = null): Application
    {
        $updated = $this->applications->update($application, [
            'status' => $status,
            'employer_notes' => $notes,
        ]);

        SendApplicationNotification::dispatch($updated->id, 'status_changed');

        return $updated;
    }
}
