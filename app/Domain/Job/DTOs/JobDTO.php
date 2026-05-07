<?php

namespace App\Domain\Job\DTOs;

use Illuminate\Support\Str;

readonly class JobDTO
{
    public function __construct(
        public int $employerId,
        public int $categoryId,
        public string $title,
        public string $description,
        public ?string $responsibilities,
        public ?string $requirements,
        public ?string $benefits,
        public ?int $salaryMin,
        public ?int $salaryMax,
        public string $salaryCurrency,
        public string $location,
        public string $workType,
        public string $experienceLevel,
        public ?string $applicationDeadline,
        public array $technologyIds = [],
        public ?string $slug = null,
    ) {}

    public static function fromArray(array $data, int $employerId): self
    {
        return new self(
            employerId: $employerId,
            categoryId: (int) $data['category_id'],
            title: $data['title'],
            description: $data['description'],
            responsibilities: $data['responsibilities'] ?? null,
            requirements: $data['requirements'] ?? null,
            benefits: $data['benefits'] ?? null,
            salaryMin: isset($data['salary_min']) ? (int) $data['salary_min'] : null,
            salaryMax: isset($data['salary_max']) ? (int) $data['salary_max'] : null,
            salaryCurrency: $data['salary_currency'] ?? 'USD',
            location: $data['location'],
            workType: $data['work_type'],
            experienceLevel: $data['experience_level'],
            applicationDeadline: $data['application_deadline'] ?? null,
            technologyIds: $data['technology_ids'] ?? [],
            slug: $data['slug'] ?? Str::slug($data['title']).'-'.Str::lower(Str::random(6)),
        );
    }

    public function toModelArray(): array
    {
        return [
            'employer_id' => $this->employerId,
            'category_id' => $this->categoryId,
            'title' => $this->title,
            'slug' => $this->slug,
            'description' => $this->description,
            'responsibilities' => $this->responsibilities,
            'requirements' => $this->requirements,
            'benefits' => $this->benefits,
            'salary_min' => $this->salaryMin,
            'salary_max' => $this->salaryMax,
            'salary_currency' => $this->salaryCurrency,
            'location' => $this->location,
            'work_type' => $this->workType,
            'experience_level' => $this->experienceLevel,
            'application_deadline' => $this->applicationDeadline,
        ];
    }
}
