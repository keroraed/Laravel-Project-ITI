<?php

namespace App\Domain\Comment\Services;

use App\Domain\Comment\Models\Comment;
use App\Domain\Comment\Repositories\CommentRepository;
use App\Domain\User\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class CommentService
{
    public function __construct(private readonly CommentRepository $comments) {}

    /** @return LengthAwarePaginator<Comment> */
    public function forJob(int $jobId, int $perPage = 15, bool $approvedOnly = true): LengthAwarePaginator
    {
        return $this->comments->paginateForJob($jobId, $perPage, $approvedOnly);
    }

    /** @return LengthAwarePaginator<Comment> */
    public function all(int $perPage = 15): LengthAwarePaginator
    {
        return $this->comments->paginateAll($perPage);
    }

    public function create(User $user, int $jobId, string $body): Comment
    {
        return $this->comments->create([
            'job_id' => $jobId,
            'user_id' => $user->id,
            'body' => $body,
            'is_approved' => $user->isAdmin(),
        ]);
    }

    public function delete(Comment $comment): bool
    {
        return $this->comments->delete($comment);
    }
}
