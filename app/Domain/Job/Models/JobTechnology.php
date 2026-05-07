<?php

namespace App\Domain\Job\Models;

use Database\Factories\JobTechnologyFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class JobTechnology extends Model
{
    /** @use HasFactory<JobTechnologyFactory> */
    use HasFactory;

    protected $table = 'technologies';

    protected $fillable = ['name', 'slug'];

    protected static function newFactory(): JobTechnologyFactory
    {
        return JobTechnologyFactory::new();
    }

    public function jobs(): BelongsToMany
    {
        return $this->belongsToMany(Job::class, 'job_technology', 'technology_id', 'job_id');
    }
}
