<?php

namespace App\Domain\Application\Models;

use App\Domain\Application\Enums\ApplicationStatus;
use App\Domain\Job\Models\Job;
use App\Domain\Payment\Models\Payment;
use App\Domain\User\Models\User;
use Database\Factories\ApplicationFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Application extends Model
{
    /** @use HasFactory<ApplicationFactory> */
    use HasFactory;

    protected $fillable = [
        'job_id',
        'candidate_id',
        'resume_path',
        'cover_letter',
        'contact_email',
        'contact_phone',
        'status',
        'employer_notes',
    ];

    protected static function newFactory(): ApplicationFactory
    {
        return ApplicationFactory::new();
    }

    protected function casts(): array
    {
        return [
            'status' => ApplicationStatus::class,
        ];
    }

    public function job(): BelongsTo
    {
        return $this->belongsTo(Job::class);
    }

    public function candidate(): BelongsTo
    {
        return $this->belongsTo(User::class, 'candidate_id');
    }

    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class);
    }
}
