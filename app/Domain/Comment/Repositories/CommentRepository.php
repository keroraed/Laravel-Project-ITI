<?php

namespace App\Domain\Comment\Repositories;

use App\Domain\Comment\Models\Comment;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class CommentRepository
{
    /** @return LengthAwarePaginator<Comment> */
    public function paginateForJob(int $jobId, int $perPage = 15, bool $approvedOnly = true): LengthAwarePaginator
    {
        return Comment::query()
            ->with('user')
            ->where('job_id', $jobId)
            ->when($approvedOnly, fn ($query) => $query->where('is_approved', true))
            ->latest()
            ->paginate($perPage);
    }

    /** @return LengthAwarePaginator<Comment> */
    public function paginateAll(int $perPage = 15): LengthAwarePaginator
    {
        return Comment::query()->with(['user', 'job'])->latest()->paginate($perPage);
    }

    public function find(int $id): ?Comment
    {
        return Comment::query()->with(['user', 'job'])->find($id);
    }

    public function create(array $data): Comment
    {
        return Comment::query()->create($data)->load(['user', 'job']);
    }

    public function delete(Comment $comment): bool
    {
        return (bool) $comment->delete();
    }
}
