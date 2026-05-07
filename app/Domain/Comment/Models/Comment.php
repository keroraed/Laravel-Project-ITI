<?php

namespace App\Domain\Comment\Models;

use App\Domain\Job\Models\Job;
use App\Domain\User\Models\User;
use Database\Factories\CommentFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Comment extends Model
{
    /** @use HasFactory<CommentFactory> */
    use HasFactory;

    use SoftDeletes;

    protected $fillable = ['job_id', 'user_id', 'body', 'is_approved'];

    protected static function newFactory(): CommentFactory
    {
        return CommentFactory::new();
    }

    protected function casts(): array
    {
        return [
            'is_approved' => 'boolean',
        ];
    }

    public function job(): BelongsTo
    {
        return $this->belongsTo(Job::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
