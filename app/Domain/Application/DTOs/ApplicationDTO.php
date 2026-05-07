<?php

namespace App\Domain\Application\DTOs;

readonly class ApplicationDTO
{
    public function __construct(
        public int $jobId,
        public int $candidateId,
        public ?string $resumePath,
        public ?string $coverLetter,
        public string $contactEmail,
        public ?string $contactPhone,
    ) {}

    public static function fromArray(array $data, int $jobId, int $candidateId): self
    {
        return new self(
            jobId: $jobId,
            candidateId: $candidateId,
            resumePath: $data['resume_path'] ?? null,
            coverLetter: $data['cover_letter'] ?? null,
            contactEmail: $data['contact_email'],
            contactPhone: $data['contact_phone'] ?? null,
        );
    }

    public function toModelArray(): array
    {
        return [
            'job_id' => $this->jobId,
            'candidate_id' => $this->candidateId,
            'resume_path' => $this->resumePath,
            'cover_letter' => $this->coverLetter,
            'contact_email' => $this->contactEmail,
            'contact_phone' => $this->contactPhone,
        ];
    }
}
