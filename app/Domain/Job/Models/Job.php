<?php

namespace App\Domain\Job\Models;

use App\Domain\Application\Models\Application;
use App\Domain\Comment\Models\Comment;
use App\Domain\Job\Enums\ExperienceLevel;
use App\Domain\Job\Enums\JobStatus;
use App\Domain\Job\Enums\WorkType;
use App\Domain\User\Models\User;
use Database\Factories\JobFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Laravel\Scout\Searchable;

class Job extends Model
{
    /** @use HasFactory<JobFactory> */
    use HasFactory;

    use Searchable;
    use SoftDeletes;

    protected $fillable = [
        'employer_id',
        'category_id',
        'title',
        'slug',
        'description',
        'responsibilities',
        'requirements',
        'benefits',
        'salary_min',
        'salary_max',
        'salary_currency',
        'location',
        'work_type',
        'experience_level',
        'status',
        'application_deadline',
        'views_count',
    ];

    protected static function newFactory(): JobFactory
    {
        return JobFactory::new();
    }

    protected function casts(): array
    {
        return [
            'work_type' => WorkType::class,
            'experience_level' => ExperienceLevel::class,
            'status' => JobStatus::class,
            'application_deadline' => 'date',
            'salary_min' => 'integer',
            'salary_max' => 'integer',
            'views_count' => 'integer',
        ];
    }

    public function searchableAs(): string
    {
        return 'jobs';
    }

    public function toSearchableArray(): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'category' => $this->category?->name,
            'location' => $this->location,
            'technologies' => $this->technologies->pluck('name')->all(),
            'work_type' => $this->work_type?->value,
            'status' => $this->status?->value,
        ];
    }

    public function shouldBeSearchable(): bool
    {
        return $this->status === JobStatus::Approved;
    }

    public function employer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'employer_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(JobCategory::class, 'category_id');
    }

    public function technologies(): BelongsToMany
    {
        return $this->belongsToMany(JobTechnology::class, 'job_technology', 'job_id', 'technology_id');
    }

    public function applications(): HasMany
    {
        return $this->hasMany(Application::class);
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    public function scopeApproved(Builder $query): Builder
    {
        return $query->where('status', JobStatus::Approved);
    }

    public function scopeByCategory(Builder $query, string|int|null $category): Builder
    {
        return $query->when($category, fn (Builder $builder) => is_numeric($category)
            ? $builder->where('category_id', $category)
            : $builder->whereHas('category', fn (Builder $categoryQuery) => $categoryQuery->where('slug', $category)));
    }

    public function scopeByEmployer(Builder $query, int $employerId): Builder
    {
        return $query->where('employer_id', $employerId);
    }
}
