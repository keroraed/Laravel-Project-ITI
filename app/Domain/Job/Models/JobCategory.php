<?php

namespace App\Domain\Job\Models;

use Database\Factories\JobCategoryFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JobCategory extends Model
{
    /** @use HasFactory<JobCategoryFactory> */
    use HasFactory;

    protected $fillable = ['name', 'slug', 'icon'];

    protected static function newFactory(): JobCategoryFactory
    {
        return JobCategoryFactory::new();
    }

    public function jobs(): HasMany
    {
        return $this->hasMany(Job::class, 'category_id');
    }
}
