<?php

namespace App\Domain\User\Models;

use Database\Factories\EmployerProfileFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class EmployerProfile extends Model implements HasMedia
{
    /** @use HasFactory<EmployerProfileFactory> */
    use HasFactory;

    use InteractsWithMedia;

    protected $fillable = [
        'user_id',
        'company_name',
        'company_logo',
        'company_description',
        'website',
        'industry',
        'company_size',
        'location',
    ];

    protected static function newFactory(): EmployerProfileFactory
    {
        return EmployerProfileFactory::new();
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('logo')->singleFile()->useDisk('public');
    }
}
