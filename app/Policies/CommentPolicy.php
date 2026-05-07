<?php

namespace App\Policies;

use App\Domain\Comment\Models\Comment;
use App\Domain\User\Models\User;

class CommentPolicy
{
    public function delete(User $user, Comment $comment): bool
    {
        return $user->isAdmin() || $comment->user_id === $user->id;
    }
}
