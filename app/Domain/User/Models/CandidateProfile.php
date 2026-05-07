<?php

namespace App\Domain\User\Models;

use Database\Factories\CandidateProfileFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class CandidateProfile extends Model implements HasMedia
{
    /** @use HasFactory<CandidateProfileFactory> */
    use HasFactory;

    use InteractsWithMedia;

    protected $fillable = [
        'user_id',
        'headline',
        'bio',
        'resume_path',
        'phone',
        'linkedin_url',
        'portfolio_url',
        'experience_years',
    ];

    protected function casts(): array
    {
        return [
            'experience_years' => 'integer',
        ];
    }

    protected static function newFactory(): CandidateProfileFactory
    {
        return CandidateProfileFactory::new();
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('resume')->singleFile()->useDisk('public');
    }
}
